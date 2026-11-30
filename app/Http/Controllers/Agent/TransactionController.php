<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Commission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Notifications\NewTransferRequest;
use App\Notifications\CashOutApproved;

class TransactionController extends Controller
{
    public function cashIn(Request $request)
    {
        $request->validate([
            'user_email' => 'required|email|exists:users,email',
            'amount' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $agent = Auth::user();
            $user = User::where('email', $request->user_email)->first();
            $amount = $request->amount;

            // 1. Working Hours Check
            $agentProfile = $agent->agentProfile;

            if (!$agentProfile) {
                throw new \Exception('Agent profile not found. Please complete your agent profile.');
            }

            $openingTime = $agentProfile->opening_time;
            $closingTime = $agentProfile->closing_time;

            if ($openingTime && $closingTime) {
                $currentTime = now()->format('H:i:s');

                if ($currentTime < $openingTime || $currentTime > $closingTime) {
                    throw new \Exception(
                        'Agent is currently closed. Operating hours: '
                        . $openingTime . ' - ' . $closingTime
                    );
                }
            }

            // 2. Float Check: Agent must have enough balance (using wallet_balance)
            if ($agent->wallet_balance < $amount) {
                throw new \Exception('Insufficient agent float balance.');
            }

            // 3. Create Transaction Record (Fixed 'cash_in' with underscore)
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'agent_id' => $agent->id,
                'amount' => $amount,
                'type' => 'cash_in', // <-- Fixed from 'cash-in' to 'cash_in'
                'status' => 'completed',
                'reference_code' => Str::upper(Str::random(10)),
                'description' => 'Cash-in via Agent ' . $agent->name,
            ]);

            // 4. Money Movement (Agent decrements, User increments)
            $agent->decrement('wallet_balance', $amount);
            $user->increment('wallet_balance', $amount);

            // 5. Calculate & Store Commission (e.g., 1%)
            $commissionAmount = $amount * 0.01;
            Commission::create([
                'agent_id' => $agent->id,
                'transaction_id' => $transaction->id,
                'amount' => $commissionAmount,
            ]);
        });

        return back()->with('success', 'Cash-in successful!');
    }

    public function cashOut(Request $request)
    {
        $request->validate([
            'user_email' => 'required|email|exists:users,email',
            'amount' => 'required|numeric|min:1',
            'otp_code' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $agent = Auth::user();
            $user = User::where('email', $request->user_email)->first();
            
            // Find pending cash-out transaction for this user
            $transaction = Transaction::where('user_id', $user->id)
                ->where('type', 'cash_out')
                ->where('status', 'pending')
                ->where('otp_code', $request->otp_code)
                ->where('amount', $request->amount)
                ->lockForUpdate() // Prevent race conditions
                ->first();

            if (!$transaction) {
                throw new \Exception('Invalid transaction or OTP.');
            }

            // Check User Balance
            if ($user->wallet_balance < $transaction->amount) {
                 throw new \Exception('User has insufficient funds.');
            }

            $transaction->update([
                'agent_id' => $agent->id,
                'status' => 'completed',
            ]);

            // Money Movement
            $user->decrement('wallet_balance', $transaction->amount);
            $agent->increment('wallet_balance', $transaction->amount);

            // Commission
            $commissionAmount = $transaction->amount * 0.01;
            Commission::create([
                'agent_id' => $agent->id,
                'transaction_id' => $transaction->id,
                'amount' => $commissionAmount,
            ]);
            
            // Notify User
            $user->notify(new CashOutApproved($transaction));
        });

        return back()->with('success', 'Cash-out completed!');
    }

    public function verifyPayout(Request $request)
    {
        $request->validate([
            'reference_code' => 'required|string',
            'otp_code' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $agent = Auth::user();
            $transaction = Transaction::where('reference_code', $request->reference_code)
                ->where('otp_code', $request->otp_code)
                ->where('type', 'payout')
                ->where('status', 'ready_for_payout')
                ->lockForUpdate()
                ->firstOrFail();
            
            $transaction->update([
                'agent_id' => $agent->id,
                'status' => 'completed',
            ]);

            // Credit Agent Wallet
            $agent->increment('wallet_balance', $transaction->amount);

            // Commission
            $commissionAmount = $transaction->amount * 0.01;
            Commission::create([
                'agent_id' => $agent->id,
                'transaction_id' => $transaction->id,
                'amount' => $commissionAmount,
            ]);
        });

        return back()->with('success', 'Payout verified and completed!');
    }

    public function acceptRequest($id)
    {
        $transaction = Transaction::where('id', $id)->where('status', 'pending_agent_action')->firstOrFail();
        
        $transaction->update([
            'agent_id' => Auth::id(),
            'status' => 'pending', 
        ]);

        return back()->with('success', 'Request accepted.');
    }

    public function rejectRequest($id)
    {
        $transaction = Transaction::where('id', $id)->where('status', 'pending_agent_action')->firstOrFail();
        
        $transaction->update([
            'agent_id' => null,
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Request rejected.');
    }
}