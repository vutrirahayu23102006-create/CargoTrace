<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED'
            ],
            'location_id' => [
                'required',
                'exists:locations,id'
            ],
            'event_time' => [
                'required',
                'date'
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        // Urutan status pengiriman
        $statusOrder = [
            'CREATED' => 0,
            'BOOKED' => 1,
            'PICKED_UP' => 2,
            'IN_TRANSIT' => 3,
            'DELIVERED' => 4,
        ];

        $currentStatus = $shipment->status;
        $newStatus = $validated['status'];

        // Memastikan status bergerak sesuai urutan
        if (
            !isset($statusOrder[$currentStatus]) ||
            $statusOrder[$newStatus] !== $statusOrder[$currentStatus] + 1
        ) {
            return back()->withErrors([
                'status' => 'Status pengiriman tidak sesuai urutan perjalanan.'
            ])->withInput();
        }

        // Simpan tracking dan perbarui shipment
        DB::transaction(function () use ($validated, $shipment) {

            TrackingEvent::create([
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
        });

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Tracking berhasil ditambahkan.');
    }
}
