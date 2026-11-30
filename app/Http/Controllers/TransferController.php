<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\PaymentMethod;
use App\Models\Transfers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = Transfers::with(['sender', 'beneficiary', 'agent']);

        if ($request->filled('country')) {
            $transfers = $transfers->whereHas('beneficiary', function ($q) use ($request) {
                $q->where('country', $request->country);
            });
        }

        if ($request->filled('payout_method')) {
            $transfers = $transfers->whereHas('beneficiary', function ($q) use ($request) {
                $q->where('payout_method', $request->payout_method);
            });
        }

        if ($request->filled('transfer_speed')) {
            $transfers = $transfers->where('transfer_speed', $request->transfer_speed);
        }

        if ($request->filled('max_fee')) {
            $transfers = $transfers->where('fee', '<=', $request->max_fee);
        }

        $transfers = $transfers->get();

        $countries = Beneficiary::select('country')->distinct()->pluck('country');
        $payoutMethods = Beneficiary::select('payout_method')->distinct()->pluck('payout_method');

        return view('transfers.index', compact('transfers', 'countries', 'payoutMethods'));
    }

    public function show($id)
    {
        $transfer = Transfers::with(['sender', 'beneficiary', 'agent'])->findOrFail($id);

        return view('transfers.show', compact('transfer'));
    }

    public function trackForm(Request $request)
    {
        $transfers = collect();

        if ($request->filled('search_type') && $request->filled('search_query')) {
            $query = Transfers::with(['sender', 'beneficiary', 'agent']);

            if ($request->search_type === 'sender') {
                $query->whereHas('sender', function ($q) use ($request) {
                    $q->where('email', $request->search_query)
                        ->orWhere('name', 'like', '%' . $request->search_query . '%');
                });
            } elseif ($request->search_type === 'receiver') {
                $query->whereHas('beneficiary', function ($q) use ($request) {
                    $q->where('full_name', 'like', '%' . $request->search_query . '%')
                        ->orWhere('country', 'like', '%' . $request->search_query . '%');
                });
            }

            $transfers = $query->orderByDesc('created_at')->get();
        }

        return view('transfers.track', compact('transfers'));
    }

    public function trackStatus(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string',
        ]);

        $transfer = Transfers::where('tracking_code', $request->tracking_code)->first();

        if (! $transfer) {
            return response()->json([
                'found'   => false,
                'message' => 'Transfer not found',
            ], 404);
        }

        return response()->json([
            'found'   => true,
            'status'  => $transfer->status,
            'updated' => $transfer->updated_at->diffForHumans(),
        ]);
    }

    public function create()
    {
        $users = User::all();
        $beneficiaries = Beneficiary::all();
        $agents = User::where('role', 'agent')->get();

        return view('transfers.create', compact('users', 'beneficiaries', 'agents'));
    }

    /**
     * Currency Converter API
     */
    private function getExchangeRate(string $from, string $to): float
    {
        $from = strtoupper($from);
        $to   = strtoupper($to);

        if ($from === $to) {
            return 1.0;
        }

        $response = Http::get("https://open.er-api.com/v6/latest/{$from}");

        if (! $response->successful()) {
            return 1.0;
        }

        return (float) ($response->json()['rates'][$to] ?? 1.0);
    }

    /**
     * Check if the authenticated user is the receiver/beneficiary of a transfer
     */
    private function isReceiver(Transfers $transfer, User $user): bool
    {
        if (! $transfer->beneficiary) {
            return false;
        }

        if (! empty($transfer->beneficiary->recipient_user_id) && (int) $transfer->beneficiary->recipient_user_id === (int) $user->id) {
            return true;
        }

        if (! empty($transfer->beneficiary->email) && strcasecmp($transfer->beneficiary->email, $user->email) === 0) {
            return true;
        }

        if (! empty($transfer->beneficiary->full_name) && strcasecmp($transfer->beneficiary->full_name, $user->name) === 0) {
            return true;
        }

        return false;
    }

    /**
     * Store Transfer (Normal + Agents)
     */
    public function store(Request $request)
    {
        $request->validate([
            'sender_id'      => 'required|exists:users,id',
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'agent_id'       => 'nullable|exists:users,id',
            'amount'         => 'required|numeric|min:1',
            'from_currency'  => 'required|string|max:10',
            'to_currency'    => 'required|string|max:10',
            'transfer_speed' => 'required',
        ]);

        return DB::transaction(function () use ($request) {
            $sender = User::lockForUpdate()->findOrFail($request->sender_id);
            $currentBalance = (float) ($sender->balance ?? 0);

            if ((float) $request->amount > $currentBalance) {
                return redirect()
                    ->route('transfers.index')
                    ->withInput()
                    ->with('error', 'Insufficient Balance');
            }

            $from = strtoupper($request->from_currency);
            $to   = strtoupper($request->to_currency);

            $rate            = $this->getExchangeRate($from, $to);
            $convertedAmount = $request->amount * $rate;
            $fee             = $convertedAmount * 0.02;
            $totalReceiver   = $convertedAmount + $fee;

            $rateUsdToReceiver = $this->getExchangeRate('USD', $to);
            $usdCost           = round($totalReceiver / $rateUsdToReceiver, 2);

            if ($usdCost > $currentBalance) {
                return redirect()
                    ->route('transfers.index')
                    ->withInput()
                    ->with('error', 'Insufficient Balance');
            }

            $sender->decrement('balance', $usdCost);

            Transfers::create([
                'sender_id'        => $sender->id,
                'beneficiary_id'   => $request->beneficiary_id,
                'agent_id'         => $request->agent_id ?? auth()->id(),
                'amount'           => $request->amount,
                'from_currency'    => $from,
                'to_currency'      => $to,
                'converted_amount' => round($convertedAmount, 2),
                'fee'              => round($fee, 2),
                'total_amount'     => round($totalReceiver, 2),
                'transfer_speed'   => $request->transfer_speed,
                'status'           => 'pending',
                'tracking_code'    => strtoupper(Str::random(10)),
                'usd_cost'         => $usdCost,
            ]);

            return redirect()->route('transfers.index')->with('success', 'Transfer created successfully.');
        });
    }

    /**
     * Accept / complete transfer and credit the receiver's balance
     */
    public function accept($id)
    {
        return DB::transaction(function () use ($id) {
            $transfer = Transfers::with(['sender', 'beneficiary'])
                ->lockForUpdate()
                ->find($id);

            if (! $transfer) {
                return back()->with('error', 'Transfer not found.');
            }

            $user = auth()->user();
            $isAgent = $user->role === 'agent' || (int) $transfer->agent_id === (int) $user->id;
            $isReceiver = $this->isReceiver($transfer, $user);

            if (! $isAgent && ! $isReceiver) {
                return back()->with('error', 'Only the receiver or an agent can accept this transfer.');
            }

            if ($transfer->status === 'completed') {
                return back()->with('error', 'Transfer is already completed.');
            }

            if ($transfer->status === 'cancelled') {
                return back()->with('error', 'Cancelled transfers cannot be accepted.');
            }

            $receiverUser = null;
            if ($isReceiver) {
                $receiverUser = User::lockForUpdate()->find($user->id);
            } elseif ($transfer->beneficiary) {
                if (! empty($transfer->beneficiary->recipient_user_id)) {
                    $receiverUser = User::lockForUpdate()->find($transfer->beneficiary->recipient_user_id);
                } elseif (! empty($transfer->beneficiary->email)) {
                    $receiverUser = User::lockForUpdate()
                        ->where('email', $transfer->beneficiary->email)
                        ->first();
                } elseif (! empty($transfer->beneficiary->full_name)) {
                    $receiverUser = User::lockForUpdate()
                        ->where('name', $transfer->beneficiary->full_name)
                        ->first();
                }
            }

            if ($receiverUser) {
                $creditAmount = round((float) ($transfer->usd_cost ?? $transfer->amount), 2);
                $receiverUser->increment('balance', $creditAmount);
            }

            $transfer->status = 'completed';
            $transfer->save();

            return back()->with('success', 'Transfer accepted and completed.');
        });
    }

    /**
     * Cancel transfer + refund USD back to sender's account (only Sender or Agent)
     */
    public function cancel($id)
    {
        $transfer = Transfers::find($id);

        if (! $transfer) {
            return back()->with('error', 'Transfer not found');
        }

        $user = auth()->user();
        $isAgent = $user->role === 'agent' || (int) $transfer->agent_id === (int) $user->id;
        $isSender = (int) $transfer->sender_id === (int) $user->id;

        if (! $isAgent && ! $isSender) {
            return back()->with('error', 'Only the sender or an agent can cancel this transfer.');
        }

        if ($transfer->status === 'completed') {
            return back()->with('error', 'Completed transfers cannot be cancelled.');
        }

        if ($transfer->status === 'cancelled') {
            return back()->with('error', 'Transfer is already cancelled.');
        }

        $rateUsdToReceiver = $this->getExchangeRate('USD', $transfer->to_currency);
        $usdRefund         = round($transfer->total_amount / $rateUsdToReceiver, 2);

        return DB::transaction(function () use ($transfer, $usdRefund) {
            $lockedTransfer = Transfers::lockForUpdate()->find($transfer->id);

            if (! $lockedTransfer || $lockedTransfer->status === 'completed' || $lockedTransfer->status === 'cancelled') {
                return back()->with('error', 'Transfer cannot be cancelled.');
            }

            $sender = User::lockForUpdate()->find($lockedTransfer->sender_id);
            if ($sender) {
                $sender->increment('balance', $usdRefund);
            }

            $lockedTransfer->status = 'cancelled';
            $lockedTransfer->save();

            return back()->with('success', 'Transfer cancelled and USD refunded.');
        });
    }

    /**
     * Create Online Transfer Page
     */
    public function createOnline()
    {
        $beneficiaries = Beneficiary::where('user_id', auth()->id())->get();
        $onlinePayments = PaymentMethod::whereRaw('LOWER(type) = ?', ['online'])->get();

        if ($onlinePayments->isEmpty()) {
            $onlinePayments = PaymentMethod::all();
        }

        return view('transfers.createOnline', compact('beneficiaries', 'onlinePayments'));
    }

    /**
     * Store Online Transfer (Web)
     */
    public function storeOnline(Request $request)
    {
        $request->validate([
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'amount'         => 'required|numeric|min:1',
            'from_currency'  => 'required|string|max:10',
            'to_currency'    => 'required|string|max:10',
            'payment_method' => 'required|string',
            'transfer_speed' => 'required|string',
        ]);

        return DB::transaction(function () use ($request) {
            $sender = User::lockForUpdate()->findOrFail(auth()->id());
            $currentBalance = (float) ($sender->balance ?? 0);

            if ((float) $request->amount > $currentBalance) {
                return redirect()
                    ->route('transfers.index')
                    ->withInput()
                    ->with('error', 'Insufficient Balance');
            }

            $from = strtoupper($request->from_currency);
            $to   = strtoupper($request->to_currency);

            $rate            = $this->getExchangeRate($from, $to);
            $convertedAmount = $request->amount * $rate;
            $fee             = $convertedAmount * 0.02;
            $totalReceiver   = $convertedAmount + $fee;

            $rateUsdToReceiver = $this->getExchangeRate('USD', $to);
            $usdCost           = round($totalReceiver / $rateUsdToReceiver, 2);

            if ($usdCost > $currentBalance) {
                return redirect()
                    ->route('transfers.index')
                    ->withInput()
                    ->with('error', 'Insufficient Balance');
            }

            $sender->decrement('balance', $usdCost);

            Transfers::create([
                'sender_id'        => $sender->id,
                'beneficiary_id'   => $request->beneficiary_id,
                'agent_id'         => null,
                'amount'           => $request->amount,
                'from_currency'    => $from,
                'to_currency'      => $to,
                'converted_amount' => round($convertedAmount, 2),
                'fee'              => round($fee, 2),
                'total_amount'     => round($totalReceiver, 2),
                'transfer_speed'   => $request->transfer_speed,
                'payment_method'   => $request->payment_method,
                'tracking_code'    => strtoupper(Str::random(10)),
                'status'           => 'pending',
                'usd_cost'         => $usdCost,
            ]);

            return redirect()->route('transfers.index')->with('success', 'Online transfer created successfully!');
        });
    }
}