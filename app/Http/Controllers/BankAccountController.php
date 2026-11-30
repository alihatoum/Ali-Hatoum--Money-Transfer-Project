<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::where('user_id', Auth::id())->get();
        return view('bankaccounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('bankaccounts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name'      => 'required|string',
            'account_number' => 'required|string|max:30|unique:bank_accounts',
            'account_type'   => 'nullable|string',
        ]);

        BankAccount::create([
            'user_id'        => Auth::id(),
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_type'   => $request->account_type,
            'verified'       => false,
        ]);

        return redirect()->route('bank_accounts.index')
            ->with('success', 'Bank account added successfully.');
    }

    public function edit(BankAccount $bankAccount)
    {
        //$this->authorize('update', $bankAccount); // optional
        return view('bankaccounts.edit', compact('bankAccount'));
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $request->validate([
            'bank_name'      => 'required|string',
            'account_number' => 'required|string|max:30',
            'account_type'   => 'nullable|string',
        ]);

        $bankAccount->update($request->only('bank_name', 'account_number', 'account_type'));

        return redirect()->route('bank_accounts.index')
            ->with('success', 'Bank account updated.');
    }

    public function destroy(BankAccount $bankAccount)
    {
        //$this->authorize('delete', $bankAccount);
        $bankAccount->delete();

        return redirect()->route('bank_accounts.index')
            ->with('success', 'Bank account removed.');
    }
}
