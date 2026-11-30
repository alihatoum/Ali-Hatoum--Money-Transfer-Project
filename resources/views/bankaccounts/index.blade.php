@extends('layouts.app')

@section('content')

<h2>Your Bank Accounts</h2>

<a href="{{ route('bank_accounts.create') }}" class="btn btn-primary">Add Bank Account</a>

<table class="table mt-3">
    <thead>
        <tr>
            <th>Bank</th>
            <th>Account Number</th>
            <th>Type</th>
            <th>Verified</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($accounts as $account)
        <tr>
            <td>{{ $account->bank_name }}</td>
            <td>{{ $account->account_number }}</td>
            <td>{{ $account->account_type ?? '-' }}</td>
            <td>
                @if($account->verified)
                    <span class="text-success">✔ Verified</span>
                @else
                    <span class="text-danger">✘ Not Verified</span>
                @endif
            </td>
            <td>
                <a href="{{ route('bank_accounts.edit', $account) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('bank_accounts.destroy', $account) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Remove</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
