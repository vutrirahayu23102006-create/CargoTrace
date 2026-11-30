@extends('layouts.app')

@section('title', 'Edit Shipment')
@section('page-title', 'Edit Shipment')
@section('page-subtitle', $shipment->shipment_number)

@section('content')
    <div class="card" style="max-width: 780px;">
        <form method="POST" action="{{ route('shipments.update', $shipment->id) }}">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Customer *</label>
                    <select name="customer_id" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id', $shipment->customer_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Carrier *</label>
                    <select name="carrier_id" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                        @foreach($carriers as $car)
                            <option value="{{ $car->id }}" {{ old('carrier_id', $shipment->carrier_id) == $car->id ? 'selected' : '' }}>{{ $car->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Origin *</label>
                    <select name="origin_location_id" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_location_id', $shipment->origin_location_id) == $loc->id ? 'selected' : '' }}>{{ $loc->city }}, {{ $loc->country }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Destination *</label>
                    <select name="destination_location_id" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_location_id', $shipment->destination_location_id) == $loc->id ? 'selected' : '' }}>{{ $loc->city }}, {{ $loc->country }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Cargo Type *</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Weight (kg)</label>
                    <input type="number" step="0.01" name="total_weight_kg" value="{{ old('total_weight_kg', $shipment->total_weight_kg) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Volume (m³)</label>
                    <input type="number" step="0.001" name="total_volume_m3" value="{{ old('total_volume_m3', $shipment->total_volume_m3) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Expected Departure *</label>
                    <input type="datetime-local" name="expected_departure_at" value="{{ old('expected_departure_at', $shipment->expected_departure_at?->format('Y-m-d\TH:i')) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Expected Arrival *</label>
                    <input type="datetime-local" name="expected_arrival_at" value="{{ old('expected_arrival_at', $shipment->expected_arrival_at?->format('Y-m-d\TH:i')) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
            </div>
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn-orange">Save Changes</button>
                <a href="{{ route('shipments.show', $shipment->id) }}" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
