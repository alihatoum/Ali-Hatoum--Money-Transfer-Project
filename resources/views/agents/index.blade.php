@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Find an Agent</h2>

    {{-- Map showing all agents --}}
    <div id="map" style="height: 400px;" class="mb-4"></div>

    <div class="row">
        @foreach($agents as $agent)
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $agent->agentProfile->business_name ?? $agent->name }}</h5>
                    <p class="card-text">
                        <strong>Location:</strong>
                        {{ optional($agent->agentProfile)->latitude ?? 'N/A' }},
                        {{ optional($agent->agentProfile)->longitude ?? 'N/A' }}
                    </p>
                    <a href="{{ route('agents.show', $agent->id) }}" class="btn btn-primary">View Profile</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div id="map" style="height: 400px;" class="mb-4"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const agents = @json($agents);

    const map = L.map('map').setView([33.8938, 35.5018], 10); // Beirut

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    agents.forEach(agent => {
        if (agent.agent_profile && agent.agent_profile.latitude && agent.agent_profile.longitude) {
            L.marker([agent.agent_profile.latitude, agent.agent_profile.longitude])
                .addTo(map)
                .bindPopup(agent.agent_profile.business_name || agent.name);
        }
    });
</script>
