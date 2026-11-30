@extends('layouts.app')

@section('title', 'Carriers')
@section('page-title', 'Carriers')
@section('page-subtitle', 'Manage logistics carriers and shipping partners')

@section('content')
    <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <form method="GET" action="{{ route('carriers.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search carrier name, code, or country..." style="padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 13px; min-width: 240px;">
            <button type="submit" class="btn-orange">Search</button>
            <a href="{{ route('carriers.index') }}" class="btn-outline">Reset</a>
        </form>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('carriers.create') }}" class="btn-orange">+ Add Carrier</a>
        @endif
    </div>

    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Country</th>
                    <th>Email / Phone</th>
                    <th>Shipments</th>
                    @if(auth()->user()->role === 'admin')
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($carriers as $carrier)
                    <tr>
                        <td><strong>{{ $carrier->code }}</strong></td>
                        <td>{{ $carrier->name }}</td>
                        <td>{{ $carrier->country }}</td>
                        <td>{{ $carrier->contact_email ?? $carrier->phone ?? '-' }}</td>
                        <td>{{ $carrier->shipments_count }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td style="display: flex; gap: 8px;">
                                <a href="{{ route('carriers.edit', $carrier->id) }}" class="btn-outline" style="padding: 6px 10px; font-size: 12px;">Edit</a>
                                <form method="POST" action="{{ route('carriers.destroy', $carrier->id) }}" onsubmit="return confirm('Delete this carrier?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #FEE2E2; color: #B91C1C; border: none; padding: 6px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align: center; color: #94A3B8;">No carriers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $carriers->links() }}</div>
    </div>
@endsection
