@extends('layouts.app')

@section('content')

<h2 class="mb-4">Money Transfers</h2>

@if(session('error'))
    <div class="fw-bold mb-3 px-3 py-2 rounded" style="background-color: #dc3545; color: #ffffff;">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<a href="{{ route('transfers.create') }}" class="btn btn-primary mb-3">
    + Local Transfer
</a>
<a href="{{ route('transfers.createOnline') }}" class="btn btn-primary mb-3">
    + Online Transfer
</a>
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label">Destination Country</label>
        <select name="country" class="form-control">
            <option value="">All</option>
            @isset($countries)
                @foreach($countries as $country)
                    <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                        {{ $country }}
                    </option>
                @endforeach
            @endisset
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Payout Method</label>
        <select name="payout_method" class="form-control">
            <option value="">All</option>
            @isset($payoutMethods)
                @foreach($payoutMethods as $method)
                    <option value="{{ $method }}" {{ request('payout_method') == $method ? 'selected' : '' }}>
                        {{ $method }}
                    </option>
                @endforeach
            @endisset
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Transfer Speed</label>
        <select name="transfer_speed" class="form-control">
            <option value="">All</option>
            <option value="instant" {{ request('transfer_speed') == 'instant' ? 'selected' : '' }}>Instant</option>
            <option value="same_day" {{ request('transfer_speed') == 'same_day' ? 'selected' : '' }}>Same Day</option>
            <option value="next_day" {{ request('transfer_speed') == 'next_day' ? 'selected' : '' }}>Next Day</option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Max Fee</label>
        <input
            type="number"
            step="0.01"
            name="max_fee"
            class="form-control"
            value="{{ request('max_fee') }}"
        >
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">
            Filter
        </button>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tracking</th>
                    <th>Sender</th>
                    <th>Agent</th>
                    <th>Beneficiary</th>
                    <th>Amount</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($transfers as $t)
                <tr>
                    {{-- Tracking --}}
                    <td>
                        <strong>{{ $t->tracking_code }}</strong>
                    </td>

                    {{-- Sender --}}
                    <td>
                        <strong>{{ $t->sender?->name ?? 'N/A' }}</strong><br>
                        <small class="text-muted">{{ $t->sender?->email }}</small>
                    </td>

                    {{-- Agent --}}
                    <td>
                        {{ $t->agent?->name ?? 'N/A' }}
                    </td>

                    {{-- Beneficiary --}}
                    <td>
                        <strong>{{ $t->beneficiary?->full_name ?? 'N/A' }}</strong><br>
                        <small class="text-muted">{{ $t->beneficiary?->country }}</small>
                    </td>

                    {{-- Amount --}}
                    <td>
                        {{-- Original --}}
                        <span class="text-dark">
                            {{ number_format($t->amount, 2) }} {{ $t->from_currency }}
                        </span>
                        <br>

                        {{-- Converted --}}
                        <span class="text-success fw-bold">
                            → {{ number_format($t->converted_amount, 2) }}
                            {{ $t->to_currency }}
                        </span>
                    </td>
                    
                    {{-- Total (converted + fee) --}}
                    <td>
                        <strong class="text-primary">
                            {{ number_format($t->total_amount, 2) }}
                            {{ $t->to_currency }}
                        </strong>
                        <br>
                        <small class="text-muted">
                            (includes {{ number_format($t->fee, 2) }} fee)
                        </small>
                    </td>

                    {{-- Status --}}
                    <td>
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

                        <span class="badge bg-{{ $colors[$t->status] ?? 'secondary' }}">
                            {{ ucwords(str_replace('_',' ', $t->status)) }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td class="text-end">
                        @php
                            $currentUser = auth()->user();
                            $isAgent = $currentUser && ($currentUser->role === 'agent' || $t->agent_id == $currentUser->id);
                            $isSender = $currentUser && ($t->sender_id == $currentUser->id);
                            $isReceiver = $currentUser && $t->beneficiary && (
                                (!empty($t->beneficiary->recipient_user_id) && $t->beneficiary->recipient_user_id == $currentUser->id) ||
                                (!empty($t->beneficiary->email) && strcasecmp($t->beneficiary->email, $currentUser->email) === 0) ||
                                (!empty($t->beneficiary->full_name) && strcasecmp($t->beneficiary->full_name, $currentUser->name) === 0)
                            );
                        @endphp

                        {{-- View --}}
                        <a href="{{ route('transfers.show', $t) }}"
                           class="btn btn-info btn-sm">
                            View
                        </a>

                        {{-- Accept Button (Only Receiver or Agent) --}}
                        @if(in_array($t->status, ['pending', 'in_progress']) && ($isAgent || $isReceiver))
                            <form action="{{ route('transfers.accept', $t->id) }}"
                                  method="POST"
                                  style="display:inline-block;">
                                @csrf
                                <button type="submit"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('Accept this transfer?');">
                                    Accept
                                </button>
                            </form>
                        @endif

                        {{-- Cancel Button (Only Sender or Agent) --}}
                        @if(in_array($t->status, ['pending', 'in_progress']) && ($isAgent || $isSender))
                            <form action="{{ route('transfers.cancel', $t) }}"
                                  method="POST"
                                  style="display:inline-block;">
                                @csrf
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Cancel this transfer?');">
                                    Cancel
                                </button>
                            </form>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection