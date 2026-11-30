@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-title', 'Audit Logs')
@section('page-subtitle', 'System activity trail for shipments, tracking, exceptions, and rules')

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('audit-logs.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action, entity, or description..." style="padding: 10px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px; font-size: 13px; min-width: 260px;">
            <button type="submit" class="btn-orange">Search</button>
            <a href="{{ route('audit-logs.index') }}" class="btn-outline">Reset</a>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Actor</th>
                    <th>Action</th>
                    <th>Entity</th>
                    <th>Description</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('d M Y, H:i:s') }}</td>
                        <td><strong>{{ $log->user->name ?? 'System' }}</strong></td>
                        <td><span class="badge badge-IN_TRANSIT">{{ $log->action }}</span></td>
                        <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                        <td>{{ $log->description }}</td>
                        <td style="color: #64748B;">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #94A3B8; padding: 24px;">No audit logs recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $logs->links() }}</div>
    </div>
@endsection
