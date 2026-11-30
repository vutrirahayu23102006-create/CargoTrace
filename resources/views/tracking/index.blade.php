@extends('layouts.app')

@section('title', 'Tracking')
@section('page-title', 'Shipment Tracking')
@section('page-subtitle', 'Search by shipment number and inspect live route & timeline')

@push('styles')
<style>
    .track-layout {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 20px;
    }
    .track-globe-stage { height: 360px; }
    .timeline {
        border-left: 3px solid #FDBA74;
        margin-left: 10px;
        padding-left: 22px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item::before {
        content: "";
        position: absolute;
        left: -30px;
        top: 3px;
        width: 13px;
        height: 13px;
        background: #F97316;
        border: 3px solid #FFFFFF;
        border-radius: 50%;
        box-shadow: 0 0 0 2px #FDBA74;
    }
    .search-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .search-bar input, .search-bar select {
        padding: 11px 14px;
        border: 1.5px solid #E2E8F0;
        border-radius: 10px;
        font-size: 13.5px;
        min-width: 240px;
        outline: none;
    }
    .search-bar input:focus, .search-bar select:focus {
        border-color: #F97316;
    }
    @media (max-width: 960px) {
        .track-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('tracking.index') }}" class="search-bar">
            <input type="text"
                   name="shipment_number"
                   value="{{ request('shipment_number', $selectedShipment?->shipment_number) }}"
                   placeholder="Enter Shipment Number (e.g. CT-2026-001)">
            <select onchange="if(this.value) window.location='{{ route('tracking.index') }}?shipment_number=' + encodeURIComponent(this.value)">
                <option value="">-- Quick Select Recent Shipment --</option>
                @foreach($shipmentsList as $item)
                    <option value="{{ $item->shipment_number }}" {{ $selectedShipment?->id === $item->id ? 'selected' : '' }}>
                        {{ $item->shipment_number }} ({{ $item->origin->city ?? '-' }} &rarr; {{ $item->destination->city ?? '-' }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn-orange">🔍 Track</button>
        </form>
    </div>

    @if($selectedShipment)
        <div class="track-layout">
            <div class="card">
                <div class="card-header">
                    <h2>🗺️ Route Map — {{ $selectedShipment->shipment_number }}</h2>
                    <span class="badge badge-{{ $selectedShipment->status }}">
                        {{ str_replace('_', ' ', $selectedShipment->status) }}
                    </span>
                </div>
                <p style="font-size: 13px; color: #64748B; margin-bottom: 14px;">
                    <strong>{{ $selectedShipment->origin->city ?? '-' }}, {{ $selectedShipment->origin->country ?? '-' }}</strong>
                    &rarr;
                    <strong>{{ $selectedShipment->destination->city ?? '-' }}, {{ $selectedShipment->destination->country ?? '-' }}</strong>
                    ({{ $selectedShipment->carrier->name ?? '-' }})
                </p>
                <div class="globe3d-stage track-globe-stage">
                    <div id="tracking-map" class="globe3d-canvas"></div>
                    <div class="globe3d-controls">
                        <button type="button" id="trackZoomIn" class="globe3d-btn" title="Zoom In">+</button>
                        <button type="button" id="trackZoomOut" class="globe3d-btn" title="Zoom Out">&minus;</button>
                        <button type="button" id="trackReset" class="globe3d-btn globe3d-reset" title="Reset View">Reset</button>
                    </div>
                </div>
                <div style="margin-top: 14px;">
                    <a href="{{ route('shipments.show', $selectedShipment->id) }}" class="btn-outline">
                        Open Full Shipment Details &rarr;
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>⏱️ Tracking Timeline</h2>
                </div>
                @if($selectedShipment->trackingEvents->count() > 0)
                    <div class="timeline">
                        @foreach($selectedShipment->trackingEvents->sortBy('event_time') as $event)
                            <div class="timeline-item">
                                <strong style="color: #EA580C; font-size: 14px;">
                                    {{ str_replace('_', ' ', $event->status) }}
                                </strong>
                                <p style="font-size: 12.5px; color: #475569; margin-top: 4px;">
                                    📍 {{ $event->location->city ?? '-' }}, {{ $event->location->country ?? '-' }}
                                </p>
                                <p style="font-size: 12px; color: #64748B; margin-top: 2px;">
                                    🕒 {{ $event->event_time?->format('d M Y, H:i') }}
                                </p>
                                @if($event->description)
                                    <p style="font-size: 12.5px; color: #334155; margin-top: 4px;">{{ $event->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color: #94A3B8; font-size: 13.5px;">No tracking events recorded yet for this shipment.</p>
                @endif
            </div>
        </div>
    @else
        <div class="card">
            <p style="color: #64748B; font-size: 14px;">Shipment not found. Please check the shipment number and try again.</p>
        </div>
    @endif
@endsection

@push('scripts')
<script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
<script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js"></script>
<script src="{{ asset('js/globe3d.js') }}"></script>
<script>
    initCargoGlobe3D({
        containerId: 'tracking-map',
        points: @json($mapPoints ?? []),
        connectSequential: true,
        zoomInId: 'trackZoomIn',
        zoomOutId: 'trackZoomOut',
        resetId: 'trackReset'
    });
</script>
@endpush
