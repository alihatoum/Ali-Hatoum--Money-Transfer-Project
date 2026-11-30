@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Your Beneficiaries</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('beneficiaries.create') }}" class="btn btn-primary mb-3">Add Beneficiary</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Country</th>
                <th>Payout Method</th>
                <th>Bank Account</th>
                <th>Mobile Wallet</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($beneficiaries as $b)
            <tr>
                <td>{{ $b->full_name }}</td>
                <td>{{ $b->country }}</td>
                <td>{{ $b->payout_method }}</td>
                <td>{{ $b->bank_account ?? '-' }}</td>
                <td>{{ $b->mobile_wallet_number ?? '-' }}</td>

                <td>
                    <a href="{{ route('beneficiaries.edit', $b) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('beneficiaries.destroy', $b) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No beneficiaries found. Click "Add Beneficiary" to create one.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection