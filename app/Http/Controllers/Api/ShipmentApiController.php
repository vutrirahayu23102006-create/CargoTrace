<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::with([
            'customer:id,name,email',
            'carrier:id,name',
            'origin:id,city,country',
            'destination:id,city,country',
        ]);

        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('shipment_number', 'like', '%' . $search . '%');
        }

        $shipments = $query->latest()->paginate(10);

        return response()->json([
            'data' => $shipments->items(),
            'pagination' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        if (! in_array($request->user()->role, ['admin', 'operator'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id', 'different:destination_location_id'],
            'destination_location_id' => ['required', 'exists:locations,id'],
            'cargo_type' => ['required', 'string', 'max:255'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'total_volume_m3' => ['nullable', 'numeric', 'min:0'],
            'expected_departure_at' => ['required', 'date'],
            'expected_arrival_at' => ['required', 'date', 'after:expected_departure_at'],
        ]);

        $validated['shipment_number'] = 'CT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $validated['created_by'] = $request->user()->id;
        $validated['status'] = 'CREATED';
        $validated['estimated_arrival_at'] = $validated['expected_arrival_at'];

        $shipment = Shipment::create($validated);

        return response()->json([
            'message' => 'Shipment created.',
            'data' => $shipment->load(['customer:id,name,email', 'carrier:id,name', 'origin', 'destination']),
        ], 201);
    }

    public function show(Request $request, Shipment $shipment, EtaService $etaService)
    {
        if ($request->user()->role === 'customer' && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $shipment->load(['customer:id,name,email', 'carrier', 'origin', 'destination', 'trackingEvents.location', 'exceptions']);

        return response()->json([
            'data' => $shipment,
            'eta_analysis' => $etaService->analyze($shipment),
        ]);
    }

    public function update(Request $request, Shipment $shipment)
    {
        if (! in_array($request->user()->role, ['admin', 'operator'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($shipment->status === 'DELIVERED') {
            return response()->json(['message' => 'Delivered shipment cannot be updated.'], 422);
        }

        $validated = $request->validate([
            'carrier_id' => ['sometimes', 'exists:carriers,id'],
            'cargo_type' => ['sometimes', 'string', 'max:255'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'total_volume_m3' => ['nullable', 'numeric', 'min:0'],
            'estimated_arrival_at' => ['nullable', 'date'],
        ]);

        $shipment->update($validated);

        return response()->json([
            'message' => 'Shipment updated.',
            'data' => $shipment->fresh(),
        ]);
    }

    public function destroy(Request $request, Shipment $shipment)
    {
        if (! in_array($request->user()->role, ['admin', 'operator'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($shipment->status === 'DELIVERED') {
            return response()->json(['message' => 'Delivered shipment cannot be deleted.'], 422);
        }

        $shipment->delete();

        return response()->json(['message' => 'Shipment deleted.']);
    }

    public function trackingIndex(Request $request, Shipment $shipment)
    {
        if ($request->user()->role === 'customer' && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $events = $shipment->trackingEvents()->with(['location', 'creator:id,name'])->orderBy('event_time')->get();

        return response()->json(['data' => $events]);
    }

    public function trackingStore(Request $request, Shipment $shipment)
    {
        if (! in_array($request->user()->role, ['admin', 'operator'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED'],
            'location_id' => ['required', 'exists:locations,id'],
            'event_time' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = ['CREATED' => 0, 'BOOKED' => 1, 'PICKED_UP' => 2, 'IN_TRANSIT' => 3, 'DELIVERED' => 4];

        if (! isset($order[$shipment->status]) || $order[$validated['status']] !== $order[$shipment->status] + 1) {
            return response()->json(['message' => 'Invalid status transition.'], 422);
        }

        $event = DB::transaction(function () use ($validated, $shipment, $request) {
            $ev = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $validated['location_id'],
                'created_by' => $request->user()->id,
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
                'title' => 'Tracking Update: ' . $validated['status'],
                'message' => "Shipment {$shipment->shipment_number} updated to {$validated['status']}.",
                'type' => 'TRACKING_UPDATE',
            ]);

            return $ev;
        });

        return response()->json(['message' => 'Tracking event recorded.', 'data' => $event], 201);
    }

    public function exceptionsIndex(Request $request, Shipment $shipment)
    {
        if ($request->user()->role === 'customer' && $shipment->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json([
            'data' => $shipment->exceptions()->latest('detected_at')->get(),
        ]);
    }

    public function exceptionsStore(Request $request, Shipment $shipment)
    {
        if (! in_array($request->user()->role, ['admin', 'operator'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'exception_type' => ['required', 'in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE'],
            'severity' => ['required', 'in:LOW,MEDIUM,HIGH'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $exception = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'reported_by' => $request->user()->id,
            'exception_type' => $validated['exception_type'],
            'severity' => $validated['severity'],
            'status' => 'OPEN',
            'description' => $validated['description'],
            'detected_at' => now(),
        ]);

        return response()->json(['message' => 'Exception reported.', 'data' => $exception], 201);
    }
}
