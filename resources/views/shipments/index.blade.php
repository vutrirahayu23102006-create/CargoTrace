@extends('layouts.app')

@section('title', 'Shipments')
@section('page-title', 'Shipments')
@section('page-subtitle', 'Search, filter, and manage all cargo shipments')

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('shipments.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; align-items: end;">
            <div>
                <label style="display:block; font-size:11px; font-weight:700; color:#64748B; margin-bottom:4px;">SEARCH</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="CT-xxxx or cargo..." style="width:100%; padding:9px 11px; border:1.5px solid #E2E8F0; border-radius:9px; font-size:13px;">
            </div>
            <div>
                <label style="display:block; font-size:11px; font-weight:700; color:#64748B; margin-bottom:4px;">STATUS</label>
                <select name="status" style="width:100%; padding:9px 11px; border:1.5px solid #E2E8F0; border-radius:9px; font-size:13px;">
                    <option value="">All Status</option>
                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ str_replace('_', ' ', $st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11px; font-weight:700; color:#64748B; margin-bottom:4px;">CARRIER</label>
                <select name="carrier_id" style="width:100%; padding:9px 11px; border:1.5px solid #E2E8F0; border-radius:9px; font-size:13px;">
                    <option value="">All Carriers</option>
                    @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ request('carrier_id') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11px; font-weight:700; color:#64748B; margin-bottom:4px;">DELAY</label>
                <select name="delayed" style="width:100%; padding:9px 11px; border:1.5px solid #E2E8F0; border-radius:9px; font-size:13px;">
                    <option value="">All</option>
                    <option value="1" {{ request('delayed') === '1' ? 'selected' : '' }}>Delayed Only</option>
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-orange">Filter</button>
                <a href="{{ route('shipments.index') }}" class="btn-outline">Reset</a>
            </div>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <h2>📦 Shipment List ({{ $shipments->total() }})</h2>
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                <a href="{{ route('shipments.export.csv') }}" class="btn-outline" style="text-decoration:none;">📥 Export CSV</a>
                <button type="button" onclick="window.print()" class="btn-outline">🖨️ Export PDF</button>
                @if(in_array(auth()->user()->role, ['admin', 'operator'], true))
                    <a href="{{ route('shipments.create') }}" class="btn-orange">+ Create Shipment</a>
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Shipment #</th>
                    <th>Customer</th>
                    <th>Carrier</th>
                    <th>Origin &rarr; Destination</th>
                    <th>Cargo</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $shipment)
                    <tr>
                        <td>
                            <a href="{{ route('shipments.show', $shipment->id) }}" style="color:#EA580C; font-weight:700; text-decoration:none;">
                                {{ $shipment->shipment_number }}
                            </a>
                        </td>
                        <td>{{ $shipment->customer->name ?? '-' }}</td>
                        <td>{{ $shipment->carrier->name ?? '-' }}</td>
                        <td>{{ $shipment->origin->city ?? '-' }} &rarr; {{ $shipment->destination->city ?? '-' }}</td>
                        <td>{{ $shipment->cargo_type }}</td>
                        <td>
                            <span class="badge badge-{{ $shipment->status }}">{{ str_replace('_', ' ', $shipment->status) }}</span>
                        </td>
                        <td style="display: flex; gap: 6px; flex-wrap: wrap;">
                            <a href="{{ route('shipments.show', $shipment->id) }}" class="btn-outline" style="padding: 5px 10px; font-size: 12px;">View</a>
                            @if(in_array(auth()->user()->role, ['admin', 'operator'], true) && $shipment->status !== 'DELIVERED')
                                <a href="{{ route('shipments.edit', $shipment->id) }}" class="btn-outline" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                <form method="POST" action="{{ route('shipments.destroy', $shipment->id) }}" onsubmit="return confirm('Delete this shipment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#FEE2E2; color:#B91C1C; border:none; padding:5px 10px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer;">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #94A3B8; padding: 24px;">No shipments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $shipments->links() }}</div>
    </div>
@endsection
