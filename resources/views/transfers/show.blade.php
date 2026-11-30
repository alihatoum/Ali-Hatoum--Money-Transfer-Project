@extends('layouts.app')

@section('content')

<h2 class="mb-4">Transfer Details</h2>

<div class="card shadow-sm border-0">

    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Tracking Code: {{ $transfer->tracking_code }}</h5>
    </div>

    <div class="card-body">

        {{-- STATUS BADGE --}}
        @php
            $colors = [
                'pending'      => 'warning',
                'in_progress'  => 'primary',
                'completed'    => 'success',
                'failed'       => 'danger',
                'refunded'     => 'info text-dark',
                'cancelled'    => 'secondary',
            ];
        @endphp

        <p>
            <strong>Status:</strong>
            <span class="badge bg-{{ $colors[$transfer->status] ?? 'secondary' }}">
                {{ ucwords(str_replace('_', ' ', $transfer->status)) }}
            </span>
        </p>

        <hr>

        {{-- SENDER --}}
        <h4 class="text-primary mb-2">👤 Sender</h4>
        <p class="mb-4">
            <strong>{{ $transfer->sender->name }}</strong> <br>
            <small class="text-muted">{{ $transfer->sender->email }}</small>
        </p>

        {{-- BENEFICIARY --}}
        <h4 class="text-primary mb-2">🏦 Beneficiary</h4>
        <p class="mb-4">
            <strong>{{ $transfer->beneficiary->full_name }}</strong> <br>
            <small class="text-muted">{{ $transfer->beneficiary->country }}</small>
        </p>

        {{-- AGENT --}}
        <h4 class="text-primary mb-2">🧑‍💼 Agent</h4>
        <p class="mb-4">
            {{ $transfer->agent->name ?? 'N/A' }}
        </p>

        <hr>

        {{-- TRANSFER INFO --}}
        <h4 class="text-primary mb-3">💸 Transfer Information</h4>

        <div class="row mb-2">
            <div class="col-md-6">
                <p><strong>Original Amount:</strong><br>
                    {{ number_format($transfer->amount, 2) }} {{ $transfer->from_currency }}
                </p>
            </div>

            <div class="col-md-6">
                <p><strong>Converted Amount:</strong><br>
                    {{ number_format($transfer->converted_amount, 2) }}
                    {{ $transfer->to_currency }}
                </p>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4">
                <p><strong>Fee (2%):</strong><br>
                    {{ number_format($transfer->fee, 2) }}
                </p>
            </div>

            <div class="col-md-4">
                <p><strong>Total amount:</strong><br>
                    {{ number_format($transfer->total_amount, 2) }}
                    {{ $transfer->to_currency }}
                </p>
            </div>

            <div class="col-md-4">
                <p><strong>Speed:</strong><br>
                    {{ ucwords(str_replace('_', ' ', $transfer->transfer_speed)) }}
                </p>
            </div>
        </div>

    </div>

    <div class="card-footer text-end bg-light">
        <a href="{{ route('transfers.index') }}" class="btn btn-secondary">
            Back to Transfers
        </a>

        @if(in_array($transfer->status, ['pending', 'in_progress']))
            <form action="{{ route('transfers.accept', $transfer->id) }}"
                  method="POST" style="display:inline-block;">
                @csrf
                <button type="submit" class="btn btn-success"
                    onclick="return confirm('Accept this transfer?');">
                    Accept Transfer
                </button>
            </form>
        @endif

        @if(in_array($transfer->status, ['pending', 'in_progress']) 
            && $transfer->sender_id == auth()->id())
            <form action="{{ route('transfers.cancel', $transfer) }}" 
                  method="POST" style="display:inline-block;">
                @csrf
                <button class="btn btn-danger"
                    onclick="return confirm('Cancel this transfer?');">
                    Cancel Transfer
                </button>
            </form>
        @endif

    </div>

</div>

@endsection
```[cite: 1, 2]