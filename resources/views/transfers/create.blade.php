@extends('layouts.app')

@section('content')
<h2>Create Money Transfer</h2>

@if(session('error'))
    <div class="alert alert-danger mt-2">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mt-2">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('transfers.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Sender</label>

        {{-- Visible (for display) --}}
        <input type="text" class="form-control" 
            value="{{ auth()->user()->name }}" disabled>

        {{-- Hidden (actually sent in the form) --}}
        <input type="hidden" name="sender_id" value="{{ auth()->user()->id }}">
    </div>

    {{-- Agent --}}
    <div class="form-group mt-2">
        <label>Agent</label>
        <select name="agent_id" class="form-control">
            <option value="">No Agent</option>
            @foreach($agents as $agent)
                <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                    {{ $agent->name }} ({{ $agent->email }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- Beneficiary --}}
    <div class="form-group mt-2">
        <label>Beneficiary</label>
        <select name="beneficiary_id" class="form-control">
            @foreach($beneficiaries as $b)
                <option value="{{ $b->id }}" {{ old('beneficiary_id') == $b->id ? 'selected' : '' }}>
                    {{ $b->full_name }} ({{ $b->country }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- Amount --}}
    <div class="form-group mt-2">
        <label>Amount</label>
        <input type="number" name="amount" class="form-control" step="0.01" value="{{ old('amount') }}" required>
    </div>

    {{-- From Currency --}}
    <div class="form-group mt-2">
        <label>From Currency</label>
        <select name="from_currency" class="form-control" disabled>
            <option value="USD" selected>USD - US Dollar</option>
        </select>

        <!-- Hidden input so form sends the value -->
        <input type="hidden" name="from_currency" value="USD">
    </div>

    {{-- To Currency --}}
    <div class="form-group mt-2">
        <label>To Currency</label>
        <select name="to_currency" class="form-control">
            <option value="USD" {{ old('to_currency') === 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
            <option value="EUR" {{ old('to_currency') === 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
            <option value="LBP" {{ old('to_currency') === 'LBP' ? 'selected' : '' }}>LBP - Lebanese Pound</option>
        </select>
    </div>

    {{-- Speed --}}
    <div class="form-group mt-2">
        <label>Transfer Speed</label>
        <select name="transfer_speed" class="form-control">
            <option value="instant" {{ old('transfer_speed') === 'instant' ? 'selected' : '' }}>Instant</option>
            <option value="same_day" {{ old('transfer_speed') === 'same_day' ? 'selected' : '' }}>Same Day</option>
            <option value="standard" {{ old('transfer_speed') === 'standard' ? 'selected' : '' }}>Standard</option>
        </select>
    </div>

    <button class="btn btn-primary mt-3">Submit Transfer</button>
</form>
@endsection