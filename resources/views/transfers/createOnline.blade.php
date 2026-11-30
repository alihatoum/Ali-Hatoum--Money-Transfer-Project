@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                    <span>Create Online Transfer</span>
                    <span class="badge bg-primary">
                        Balance: ${{ number_format((float) (auth()->user()->balance ?? auth()->user()->wallet_balance ?? 0), 2) }}
                    </span>
                </div>

                <div class="card-body">

                    <form action="{{ route('transfers.storeOnline') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="beneficiary_id" class="form-label">Beneficiary</label>
                            <select name="beneficiary_id" id="beneficiary_id" class="form-select" required>
                                <option value="">-- Select Beneficiary --</option>
                                @foreach($beneficiaries as $beneficiary)
                                    <option value="{{ $beneficiary->id }}" {{ old('beneficiary_id') == $beneficiary->id ? 'selected' : '' }}>
                                        {{ $beneficiary->full_name ?? $beneficiary->name }} ({{ $beneficiary->country ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" step="0.01" min="1" name="amount" id="amount"
                                       value="{{ old('amount') }}" class="form-control" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="from_currency" class="form-label">From Currency</label>
                                <select name="from_currency" id="from_currency" class="form-select" required>
                                    <option value="USD" {{ old('from_currency', 'USD') === 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ old('from_currency') === 'EUR' ? 'selected' : '' }}>EUR</option>
                                    <option value="GBP" {{ old('from_currency') === 'GBP' ? 'selected' : '' }}>GBP</option>
                                    <option value="LBP" {{ old('from_currency') === 'LBP' ? 'selected' : '' }}>LBP</option>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="to_currency" class="form-label">To Currency</label>
                                <select name="to_currency" id="to_currency" class="form-select" required>
                                    <option value="USD" {{ old('to_currency', 'USD') === 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ old('to_currency') === 'EUR' ? 'selected' : '' }}>EUR</option>
                                    <option value="GBP" {{ old('to_currency') === 'GBP' ? 'selected' : '' }}>GBP</option>
                                    <option value="LBP" {{ old('to_currency') === 'LBP' ? 'selected' : '' }}>LBP</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select name="payment_method" id="payment_method" class="form-select" required>
                                    <option value="">-- Select Payment Method --</option>
                                    @foreach($onlinePayments as $payment)
                                        @php
                                            $attrs = $payment->getAttributes();
                                            $label = $payment->name
                                                ?? $payment->method
                                                ?? $payment->title
                                                ?? $payment->payment_method
                                                ?? $payment->label
                                                ?? $payment->provider
                                                ?? (collect($attrs)->except(['id', 'user_id', 'type', 'status', 'is_active', 'created_at', 'updated_at'])->first(fn($v) => is_string($v) && $v !== ''))
                                                ?? ('Method #' . $payment->id);
                                        @endphp
                                        <option value="{{ $label }}" {{ old('payment_method') === $label ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                    @if($onlinePayments->isEmpty())
                                        <option value="Online Wallet" {{ old('payment_method') === 'Online Wallet' ? 'selected' : '' }}>Online Wallet</option>
                                        <option value="Bank Transfer" {{ old('payment_method') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    @endif
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="transfer_speed" class="form-label">Transfer Speed</label>
                                <select name="transfer_speed" id="transfer_speed" class="form-select" required>
                                    <option value="Instant" {{ old('transfer_speed', 'Instant') === 'Instant' ? 'selected' : '' }}>Instant</option>
                                    <option value="Standard" {{ old('transfer_speed') === 'Standard' ? 'selected' : '' }}>Standard</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('transfers.index') }}" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Submit Online Transfer</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection