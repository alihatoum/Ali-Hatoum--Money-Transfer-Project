@extends('layouts.app')

@section('content')

<h2>Edit Payment Method</h2>

<form action="{{ route('payment_methods.update', $paymentMethod) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Method Name</label>
        <input type="text" name="method_name" value="{{ $paymentMethod->method_name }}" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Provider</label>
        <input type="text" name="provider" value="{{ $paymentMethod->provider }}" class="form-control">
    </div>

    <div class="form-group mt-2">
        <label>Active</label>
        <select name="active" class="form-control">
            <option value="1" {{ $paymentMethod->active ? 'selected' : '' }}>Active</option>
            <option value="0" {{ !$paymentMethod->active ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <button class="btn btn-primary mt-3">Update</button>

</form>

@endsection
