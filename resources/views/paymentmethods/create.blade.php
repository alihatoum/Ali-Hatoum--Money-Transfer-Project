@extends('layouts.app')

@section('content')
<h2>Add Payment Method</h2>

<form action="{{ route('payment_methods.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Method Name</label>
        <input type="text" name="method_name" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Provider</label>
        <input type="text" name="provider" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Active</label>
        <select name="active" class="form-control">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    <button class="btn btn-primary mt-3">Save</button>
</form>
@endsection
