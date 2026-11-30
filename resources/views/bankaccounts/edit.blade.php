@extends('layouts.app')

@section('content')

<h2>Edit Account</h2>

<form action="{{ route('bank_accounts.update', $bankAccount) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Bank Name</label>
        <input type="text" name="bank_name" value="{{ $bankAccount->bank_name }}" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Account Number</label>
        <input type="text" name="account_number" value="{{ $bankAccount->account_number }}" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Account Type</label>
        <input type="text" name="account_type" value="{{ $bankAccount->account_type }}" class="form-control">
    </div>

    <button class="btn btn-primary mt-3">Update</button>

</form>

@endsection
