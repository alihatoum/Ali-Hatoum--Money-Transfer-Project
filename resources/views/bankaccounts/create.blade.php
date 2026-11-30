@extends('layouts.app')

@section('content')
<h2>Add Bank Account</h2>

<form action="{{ route('bank_accounts.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Bank Name</label>
        <input type="text" name="bank_name" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Account Number</label>
        <input type="text" name="account_number" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Account Type</label>
        <input type="text" name="account_type" class="form-control">
    </div>

    <button class="btn btn-primary mt-3">Save</button>

</form>
@endsection

