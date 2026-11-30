@extends('layouts.app')

@section('content')
<h2>Edit Beneficiary</h2>

<form action="{{ route('beneficiaries.update', $beneficiary) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" value="{{ $beneficiary->full_name }}">
    </div>

    <div class="form-group mt-2">
        <label>Country</label>
        <input type="text" name="country" class="form-control" value="{{ $beneficiary->country }}">
    </div>

    <div class="form-group mt-2">
        <label>Payout Method</label>
        <select name="payout_method" class="form-control">
            <option value="bank" {{ $beneficiary->payout_method == 'bank' ? 'selected' : '' }}>Bank</option>
            <option value="cash" {{ $beneficiary->payout_method == 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="mobile_wallet" {{ $beneficiary->payout_method == 'mobile_wallet' ? 'selected' : '' }}>Mobile Wallet</option>
        </select>
    </div>

    <div class="form-group mt-2">
        <label>Bank Account</label>
        <input type="text" name="bank_account" class="form-control" value="{{ $beneficiary->bank_account }}">
    </div>

    <div class="form-group mt-2">
        <label>Mobile Wallet Number</label>
        <input type="text" name="mobile_wallet_number" class="form-control" value="{{ $beneficiary->mobile_wallet_number }}">
    </div>

    <button class="btn btn-primary mt-3">Update</button>
</form>
@endsection
