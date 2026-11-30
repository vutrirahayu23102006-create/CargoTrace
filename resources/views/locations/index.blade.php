@extends('layouts.app')

@section('title', 'Locations')
@section('page-title', 'Locations')
@section('page-subtitle', 'Origin, destination, and transit hub coordinates')

@push('styles')
@endpush

@section('content')
    <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <form method="GET" action="{{ route('locations.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search city or country..." style="padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 13px; min-width: 240px;">
            <button type="submit" class="btn-orange">Search</button>
            <a href="{{ route('locations.index') }}" class="btn-outline">Reset</a>
        </form>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('locations.create') }}" class="btn-orange">+ Add Location</a>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h2>🗺️ Hub Locations Map</h2>
        </div>
        <div class="globe3d-stage" style="height: 290px;">
            <div id="locations-map" class="globe3d-canvas"></div>
            <div class="globe3d-controls">
                <button type="button" id="locZoomIn" class="globe3d-btn" title="Zoom In">+</button>
                <button type="button" id="locZoomOut" class="globe3d-btn" title="Zoom Out">&minus;</button>
                <button type="button" id="locReset" class="globe3d-btn globe3d-reset" title="Reset View">Reset</button>
            </div>
        </div>
    </div>

    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>City</th>
                    <th>Country</th>
                    <th>Address</th>
                    <th>Coordinates</th>
                    @if(auth()->user()->role === 'admin')
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($locations as $location)
                    <tr>
                        <td><strong>{{ $location->city }}</strong></td>
                        <td>{{ $location->country }}</td>
                        <td>{{ $location->address ?? '-' }}</td>
                        <td>{{ $location->latitude }}, {{ $location->longitude }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td style="display: flex; gap: 8px;">
                                <a href="{{ route('locations.edit', $location->id) }}" class="btn-outline" style="padding: 6px 10px; font-size: 12px;">Edit</a>
                                <form method="POST" action="{{ route('locations.destroy', $location->id) }}" onsubmit="return confirm('Delete this location?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #FEE2E2; color: #B91C1C; border: none; padding: 6px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; color: #94A3B8;">No locations found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $locations->links() }}</div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
<script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js"></script>
<script src="{{ asset('js/globe3d.js') }}"></script>
<script>
    const locs = @json($locations->items()).map(l => ({
        lat: l.latitude,
        lng: l.longitude,
        label: l.city + ', ' + l.country,
        city: l.city,
        country: l.country,
        type: 'origin'
    }));
    initCargoGlobe3D({
        containerId: 'locations-map',
        points: locs,
        connectSequential: false,
        zoomInId: 'locZoomIn',
        zoomOutId: 'locZoomOut',
        resetId: 'locReset'
    });
</script>
@endpush
