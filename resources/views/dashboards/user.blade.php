@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card mb-4">
                <div class="card-header fw-bold">User Dashboard</div>
                <div class="card-body">

                    {{-- ====== STATS ====== --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md">
                            <div class="card bg-dark text-white h-100">
                                <div class="card-body text-center">
                                    <h6>Current Balance</h6>
                                    <h3>${{ number_format((float) (auth()->user()->balance ?? auth()->user()->wallet_balance ?? 0), 2) }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md">
                            <div class="card bg-primary text-white h-100">
                                <div class="card-body text-center">
                                    <h6>Total Sent</h6>
                                    <h3>${{ number_format($totalSent ?? 0, 2) }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md">
                            <div class="card bg-warning text-white h-100">
                                <div class="card-body text-center">
                                    <h6>Pending Transfers</h6>
                                    <h3>{{ $pendingTransfers ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md">
                            <div class="card bg-success text-white h-100">
                                <div class="card-body text-center">
                                    <h6>Completed Transfers</h6>
                                    <h3>{{ $completedTransfers ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md">
                            <div class="card bg-info text-white h-100">
                                <div class="card-body text-center">
                                    <h6>My Beneficiaries</h6>
                                    <h3>{{ $beneficiariesCount ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ====== RECENT TRANSFERS ====== --}}
                    <h5 class="fw-bold mb-3">My Recent Transfers</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Reference</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransfers as $transfer)
                                    <tr>
                                        <td>{{ $transfer->id }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $transfer->type ?? $transfer->payment_method ?? $transfer->transfer_speed ?? 'Transfer')) }}</td>
                                        <td>${{ number_format($transfer->amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $transfer->status === 'completed' ? 'success' : ($transfer->status === 'pending' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($transfer->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $transfer->reference_code ?? $transfer->tracking_code ?? '-' }}</td>
                                        <td>{{ $transfer->created_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-muted">No transfers yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection