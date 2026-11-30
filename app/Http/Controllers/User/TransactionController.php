<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Notifications\NewTransferRequest;

class TransactionController extends Controller
{
    public function requestCashOut(Request $request, $agentId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = Auth::user();
        $agent = User::where('id', $agentId)->where('role', 'agent')->firstOrFail();

        // Check Balance
        if ($user->wallet_balance < $request->amount) {
            return back()->withErrors(['amount' => 'Insufficient wallet balance.']);
        }

        // Create Transaction
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'agent_id' => $agent->id,
            'amount' => $request->amount,
            'type' => 'cash_out',
            'status' => 'pending_agent_action',
            'reference_code' => Str::upper(Str::random(10)),
            'description' => 'Cash-out request to ' . $agent->name,
        ]);

        // Notify Agent
        $agent->notify(new NewTransferRequest($transaction));

        return back()->with('success', 'Cash-out request sent to agent.');
    }
}
