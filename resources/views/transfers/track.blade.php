@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Track Transfers</h2>

    <div class="mb-3">
        <label class="form-label">Tracking Code</label>
        <input type="text" id="tracking_code" class="form-control"
               placeholder="Enter tracking code">
    </div>

    <button class="btn btn-primary mb-3" id="startTracking">
        Start Tracking
    </button>

    <div id="statusBox" class="alert d-none"></div>

    <hr class="my-4">

    <h3 class="mb-3">Search Transfers by Sender or Receiver</h3>

    <form method="GET" action="{{ route('agent.transfers.track.form') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label">Search By</label>
            <select name="search_type" class="form-control" required>
                <option value="sender"   {{ request('search_type') === 'sender'   ? 'selected' : '' }}>Sender</option>
                <option value="receiver" {{ request('search_type') === 'receiver' ? 'selected' : '' }}>Receiver</option>
            </select>
        </div>

        <div class="col-md-5">
            <label class="form-label">Search Value</label>
            <input
                type="text"
                name="search_query"
                value="{{ request('search_query') }}"
                class="form-control"
                placeholder="Name, email or country"
                required
            >
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-secondary w-100">Search</button>
        </div>
    </form>

    @if(isset($transfers) && $transfers->isNotEmpty())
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
                                <td><strong>{{ $t->tracking_code }}</strong></td>

                                <td>
                                    <strong>{{ $t->sender?->name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $t->sender?->email }}</small>
                                </td>

                                <td>{{ $t->agent?->name ?? 'N/A' }}</td>

                                <td>
                                    <strong>{{ $t->beneficiary?->full_name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $t->beneficiary?->country }}</small>
                                </td>

                                <td>
                                    <span class="text-dark">
                                        {{ number_format($t->amount, 2) }} {{ $t->from_currency }}
                                    </span><br>
                                    <span class="text-success fw-bold">
                                        → {{ number_format($t->converted_amount, 2) }} {{ $t->to_currency }}
                                    </span>
                                </td>

                                <td>
                                    <strong class="text-primary">
                                        {{ number_format($t->total_amount, 2) }} {{ $t->to_currency }}
                                    </strong><br>
                                    <small class="text-muted">
                                        (includes {{ number_format($t->fee, 2) }} fee)
                                    </small>
                                </td>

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

                                <td class="text-end">
                                    <a href="{{ route('transfers.show', $t) }}" class="btn btn-info btn-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @elseif(request()->has('search_query'))
        <p>No transfers found for this search.</p>
    @endif
</div>

<script>
let intervalId = null;

function updateStatusBox(type, text) {
    const box = document.getElementById('statusBox');
    box.className = 'alert alert-' + type;
    box.textContent = text;
    box.classList.remove('d-none');
}

async function fetchStatus() {
    const code = document.getElementById('tracking_code').value.trim();
    if (!code) return;

    try {
        const url = "{{ route('agent.transfers.track.status') }}?tracking_code=" + encodeURIComponent(code);
        const res = await fetch(url);

        if (!res.ok) {
            updateStatusBox('danger', 'Transfer not found');
            return;
        }

        const data = await res.json();
        if (data.found) {
            updateStatusBox('info', `Current status: ${data.status} (updated ${data.updated})`);
        }
    } catch (e) {
        updateStatusBox('danger', 'Error while checking status');
    }
}

document.getElementById('startTracking').addEventListener('click', function () {
    if (intervalId) {
        clearInterval(intervalId);
    }
    fetchStatus();
    intervalId = setInterval(fetchStatus, 5000);
});
</script>
@endsection
