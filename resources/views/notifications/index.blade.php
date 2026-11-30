@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Shipment updates, tracking milestones, and exception alerts')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>🔔 All Notifications ({{ $unreadCount }} unread)</h2>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn-orange">Mark All as Read</button>
                </form>
            @endif
        </div>

        @forelse($notifications as $notification)
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 14px; border-radius: 12px; border: 1px solid {{ $notification->read_at ? '#E2E8F0' : '#FED7AA' }}; background: {{ $notification->read_at ? '#FFFFFF' : '#FFF7ED' }}; margin-bottom: 10px; flex-wrap: wrap;">
                <div>
                    <strong style="font-size: 14px; color: #0F172A;">{{ $notification->title }}</strong>
                    <p style="font-size: 13px; color: #475569; margin-top: 4px;">{{ $notification->message }}</p>
                    <small style="font-size: 11.5px; color: #94A3B8;">{{ $notification->created_at?->diffForHumans() }}</small>
                </div>
                <div style="display: flex; gap: 8px; align-items: center;">
                    @if($notification->shipment_id)
                        <a href="{{ route('shipments.show', $notification->shipment_id) }}" class="btn-outline" style="padding: 7px 12px; font-size: 12px;">View Shipment</a>
                    @endif
                    @if(!$notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-orange" style="padding: 7px 12px; font-size: 12px;">Mark Read</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p style="color: #94A3B8; font-size: 14px; text-align: center; padding: 24px;">No notifications yet.</p>
        @endforelse

        <div style="margin-top: 14px;">{{ $notifications->links() }}</div>
    </div>
@endsection
