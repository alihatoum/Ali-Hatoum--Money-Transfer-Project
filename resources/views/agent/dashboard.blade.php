@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Agent Dashboard') }}</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Commission</h5>
                    <p class="card-text display-6">${{ number_format($totalCommission, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Wallet Balance</h5>
                    <p class="card-text display-6">${{ number_format($walletBalance, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Daily Earnings</h5>
                    <p class="card-text display-6">${{ number_format($dailyCommission, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Monthly Earnings</h5>
                    <p class="card-text display-6">${{ number_format($monthlyCommission, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($incomingRequests->isNotEmpty())
    <div class="card mb-4 border-danger">
        <div class="card-header bg-danger text-white">Incoming Requests (Action Required)</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>User</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($incomingRequests as $request)
                    <tr>
                        <td>{{ ucfirst(str_replace('_', ' ', $request->type)) }}</td>
                        <td>${{ number_format($request->amount, 2) }}</td>
                        <td>{{ $request->user->name }}</td>
                        <td>{{ $request->created_at->diffForHumans() }}</td>
                        <td>
                            <form action="{{ route('agent.request.accept', $request->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success">Accept</button>
                            </form>
                            <form action="{{ route('agent.request.reject', $request->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header">Quick Actions</div>
                <div class="card-body">
                    <a href="{{ route('agent.cash-in.form') }}" class="btn btn-primary me-2">Cash In</a>
                    <a href="{{ route('agent.payout.verify.form') }}" class="btn btn-warning">Verify Payout</a>
                </div>
            </div>
        </div>
    </div>

                    <h4>Recent Transactions</h4>
                    <table class="table table-bordered">
                        <thead>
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
                            @foreach($recentTransactions as $transaction)
                            <tr>
                                <td>{{ $transaction->id }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</td>
                                <td>${{ number_format($transaction->amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $transaction->status == 'completed' ? 'success' : ($transaction->status == 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->status)) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->reference_code }}</td>
                                <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">Update Profile</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('agent.profile.update') }}">
                        @csrf
                        
                        <!-- Leaflet CSS & JS -->
                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                        <style>#map { height: 300px; width: 100%; margin-bottom: 15px; }</style>

                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">Location</label>
                            <div class="col-md-6">
                                <div id="map"></div>
                                <small class="text-muted">Click on the map to set your location.</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="latitude" class="col-md-4 col-form-label text-md-end">Latitude</label>
                            <div class="col-md-6">
                                <input id="latitude" type="text" class="form-control" name="latitude" value="{{ Auth::user()->agentProfile->latitude ?? '' }}" required readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="longitude" class="col-md-4 col-form-label text-md-end">Longitude</label>
                            <div class="col-md-6">
                                <input id="longitude" type="text" class="form-control" name="longitude" value="{{ Auth::user()->agentProfile->longitude ?? '' }}" required readonly>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var lat = {{ Auth::user()->agentProfile->latitude ?? 51.505 }};
                                var lng = {{ Auth::user()->agentProfile->longitude ?? -0.09 }};
                                var map = L.map('map').setView([lat, lng], 13);

                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '© OpenStreetMap contributors'
                                }).addTo(map);

                                var marker = L.marker([lat, lng], {draggable: true}).addTo(map);

                                function updateInput(lat, lng) {
                                    document.getElementById('latitude').value = lat.toFixed(8);
                                    document.getElementById('longitude').value = lng.toFixed(8);
                                }

                                marker.on('dragend', function(e) {
                                    var position = marker.getLatLng();
                                    updateInput(position.lat, position.lng);
                                });

                                map.on('click', function(e) {
                                    marker.setLatLng(e.latlng);
                                    updateInput(e.latlng.lat, e.latlng.lng);
                                });
                            });
                        </script>

                        <div class="row mb-3">
                            <label for="opening_time" class="col-md-4 col-form-label text-md-end">Opening Time</label>
                            <div class="col-md-6">
                                <input id="opening_time" type="time" class="form-control" name="opening_time" value="{{ Auth::user()->agentProfile->opening_time ?? '' }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="closing_time" class="col-md-4 col-form-label text-md-end">Closing Time</label>
                            <div class="col-md-6">
                                <input id="closing_time" type="time" class="form-control" name="closing_time" value="{{ Auth::user()->agentProfile->closing_time ?? '' }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="working_hours" class="col-md-4 col-form-label text-md-end">Working Hours (JSON)</label>
                            <div class="col-md-6">
                                <textarea id="working_hours" class="form-control" name="working_hours" required>{{ json_encode(Auth::user()->agentProfile->working_hours ?? []) }}</textarea>
                            </div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
