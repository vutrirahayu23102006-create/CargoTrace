@extends('layouts.app')

@section('title', 'Add Location')
@section('page-title', 'Add New Location')
@section('page-subtitle', 'Click on the map or enter coordinates manually')

@push('styles')
@endpush

@section('content')
    <div class="card" style="max-width: 760px;">
        <form method="POST" action="{{ route('locations.store') }}">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">City *</label>
                    <input type="text" name="city" value="{{ old('city') }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Country *</label>
                    <input type="text" name="country" value="{{ old('country') }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Postal Code</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Latitude *</label>
                    <input type="number" step="0.0000001" id="lat" name="latitude" value="{{ old('latitude', '-6.2088000') }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Longitude *</label>
                    <input type="number" step="0.0000001" id="lng" name="longitude" value="{{ old('longitude', '106.8456000') }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
            </div>

            <div class="globe3d-stage" style="height: 270px; margin-bottom: 18px;">
                <div id="pick-map" class="globe3d-canvas"></div>
                <div class="globe3d-controls">
                    <button type="button" id="pickZoomIn" class="globe3d-btn" title="Zoom In">+</button>
                    <button type="button" id="pickZoomOut" class="globe3d-btn" title="Zoom Out">&minus;</button>
                    <button type="button" id="pickReset" class="globe3d-btn globe3d-reset" title="Reset View">Reset</button>
                </div>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-orange">Save Location</button>
                <a href="{{ route('locations.index') }}" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
<script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js"></script>
<script src="{{ asset('js/globe3d.js') }}"></script>
<script>
    const latIn = document.getElementById('lat');
    const lngIn = document.getElementById('lng');
    const pickWorld = initCargoGlobe3D({
        containerId: 'pick-map',
        points: [{ lat: latIn.value, lng: lngIn.value, label: 'Selected Location', type: 'origin' }],
        autoRotate: false,
        zoomInId: 'pickZoomIn',
        zoomOutId: 'pickZoomOut',
        resetId: 'pickReset',
        onGlobeClick: (lat, lng, world) => {
            latIn.value = lat.toFixed(7);
            lngIn.value = lng.toFixed(7);
            world.pointsData([{ lat, lng, label: 'Selected Location', color: '#EF4444', size: 0.48 }]);
        }
    });
</script>
@endpush
