@extends('layouts.app')

@section('title', 'Exceptions')
@section('page-title', 'Shipment Exceptions')
@section('page-subtitle', 'Monitor and resolve operational shipment delays and incidents')

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('exceptions.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <select name="status" style="padding: 10px 12px; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 13px;">
                <option value="">All Status</option>
                @foreach(['OPEN', 'INVESTIGATING', 'RESOLVED'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <select name="severity" style="padding: 10px 12px; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 13px;">
                <option value="">All Severity</option>
                @foreach(['LOW', 'MEDIUM', 'HIGH'] as $sev)
                    <option value="{{ $sev }}" {{ request('severity') === $sev ? 'selected' : '' }}>{{ $sev }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-orange">Filter</button>
            <a href="{{ route('exceptions.index') }}" class="btn-outline">Reset</a>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Shipment</th>
                    <th>Type</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Detected At</th>
                    @if(in_array(auth()->user()->role, ['admin', 'operator'], true))
                        <th>Update Status</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($exceptions as $exception)
                    <tr>
                        <td>
                            <a href="{{ route('shipments.show', $exception->shipment_id) }}" style="color: #EA580C; font-weight: 700; text-decoration: none;">
                                {{ $exception->shipment->shipment_number ?? '-' }}
                            </a>
                        </td>
                        <td><strong>{{ str_replace('_', ' ', $exception->exception_type) }}</strong></td>
                        <td>{{ $exception->severity }}</td>
                        <td><span class="badge badge-{{ $exception->status }}">{{ $exception->status }}</span></td>
                        <td style="max-width: 260px;">{{ $exception->description }}</td>
                        <td>{{ $exception->detected_at?->format('d M Y, H:i') }}</td>
                        @if(in_array(auth()->user()->role, ['admin', 'operator'], true))
                            <td>
                                <form method="POST" action="{{ route('shipments.exceptions.update', $exception->id) }}" style="display: flex; gap: 6px;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="padding: 6px 8px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12px;">
                                        @foreach(['OPEN', 'INVESTIGATING', 'RESOLVED'] as $st)
                                            <option value="{{ $st }}" {{ $exception->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-orange" style="padding: 6px 10px; font-size: 12px;">Save</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #94A3B8; padding: 24px;">No shipment exceptions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $exceptions->links() }}</div>
    </div>
@endsection
