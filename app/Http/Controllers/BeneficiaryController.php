<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\PaymentMethod;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    public function index()
    {
        $beneficiaries = Beneficiary::where('user_id', auth()->id())->get();

        return view('beneficiaries.index', compact('beneficiaries'));
    }

    public function create()
    {
        $bankAccounts = BankAccount::where('user_id', auth()->id())->get();
        $paymentMethods = PaymentMethod::where('active', 1)->get();

        return view('beneficiaries.create', compact('bankAccounts', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'             => 'required|string|max:255',
            'country'               => 'required|string',
            'payout_method'         => 'required|string',
            'bank_account'          => 'nullable|string',
            'mobile_wallet_number'  => 'nullable|string',
        ]);

        Beneficiary::create([
            'user_id'               => auth()->id(),
            'full_name'             => $request->full_name,
            'country'               => $request->country,
            'payout_method'         => $request->payout_method,
            'bank_account'          => str_contains(strtolower($request->payout_method), 'bank') 
                                        ? $request->bank_account : null,
            'mobile_wallet_number'  => str_contains(strtolower($request->payout_method), 'wallet') 
                                        ? $request->mobile_wallet_number : null,
        ]);

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary added successfully.');
    }

    public function edit(Beneficiary $beneficiary)
    {
        $bankAccounts = BankAccount::where('user_id', auth()->id())->get();
        $paymentMethods = PaymentMethod::where('active', 1)->get();

        return view('beneficiaries.edit', compact('beneficiary', 'bankAccounts', 'paymentMethods'));
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        $request->validate([
            'full_name'             => 'required|string|max:255',
            'country'               => 'required|string',
            'payout_method'         => 'required|string',
            'bank_account'          => 'nullable|string',
            'mobile_wallet_number'  => 'nullable|string',
        ]);

        $beneficiary->update([
            'full_name'             => $request->full_name,
            'country'               => $request->country,
            'payout_method'         => $request->payout_method,
            'bank_account'          => str_contains(strtolower($request->payout_method), 'bank') 
                                        ? $request->bank_account : null,
            'mobile_wallet_number'  => str_contains(strtolower($request->payout_method), 'wallet') 
                                        ? $request->mobile_wallet_number : null,
        ]);

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary updated successfully.');
    }

    public function destroy(Beneficiary $beneficiary)
    {
        $beneficiary->delete();

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary removed.');
    }
}
