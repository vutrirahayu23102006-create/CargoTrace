<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk menambahkan tracking.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED'],
            'location_id' => ['required', 'exists:locations,id'],
            'event_time' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $statusOrder = [
            'CREATED' => 0,
            'BOOKED' => 1,
            'PICKED_UP' => 2,
            'IN_TRANSIT' => 3,
            'DELIVERED' => 4,
        ];

        $currentStatus = $shipment->status;
        $newStatus = $validated['status'];

        if (
            ! isset($statusOrder[$currentStatus]) ||
            $statusOrder[$newStatus] !== $statusOrder[$currentStatus] + 1
        ) {
            return back()->withErrors([
                'status' => 'Status pengiriman tidak sesuai urutan perjalanan.',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $shipment) {
            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $validated['location_id'],
                'created_by' => auth()->id(),
                'status' => $validated['status'],
                'event_time' => $validated['event_time'],
                'description' => $validated['description'] ?? null,
            ]);

            $shipment->status = $validated['status'];

            if ($validated['status'] === 'DELIVERED') {
                $shipment->actual_delivered_at = $validated['event_time'];
            }

            $shipment->save();

            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Tracking Update: ' . str_replace('_', ' ', $validated['status']),
                'message' => "Shipment {$shipment->shipment_number} status updated to {$validated['status']}.",
                'type' => 'TRACKING_UPDATE',
            ]);

            AuditLogService::record(
                'ADDED_TRACKING',
                'TrackingEvent',
                $event->id,
                "Added {$validated['status']} tracking event for {$shipment->shipment_number}"
            );
        });

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Tracking berhasil ditambahkan.');
    }
}
