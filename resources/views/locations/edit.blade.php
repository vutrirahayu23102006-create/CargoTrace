@extends('layouts.app')

@section('title', 'Edit Location')
@section('page-title', 'Edit Location')
@section('page-subtitle', 'Update hub city, country, and coordinates')

@section('content')
    <div class="card" style="max-width: 720px;">
        <form method="POST" action="{{ route('locations.update', $location->id) }}">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">City *</label>
                    <input type="text" name="city" value="{{ old('city', $location->city) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Country *</label>
                    <input type="text" name="country" value="{{ old('country', $location->country) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Address</label>
                    <input type="text" name="address" value="{{ old('address', $location->address) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Postal Code</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $location->postal_code) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Latitude *</label>
                    <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $location->latitude) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Longitude *</label>
                    <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $location->longitude) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
            </div>
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn-orange">Update Location</button>
                <a href="{{ route('locations.index') }}" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
