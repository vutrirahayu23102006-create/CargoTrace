<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingPageController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'trackingEvents.location',
            'trackingEvents.creator',
        ]);

        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        $selectedShipment = null;

        if ($request->filled('shipment_number')) {
            $selectedShipment = (clone $query)
                ->where('shipment_number', $request->input('shipment_number'))
                ->first();
        }

        if (! $selectedShipment) {
            $selectedShipment = (clone $query)->latest()->first();
        }

        $shipmentsList = (clone $query)->latest()->take(15)->get();

        $mapPoints = collect();
        if ($selectedShipment) {
            $addPoint = function ($location, string $label, string $type) use (&$mapPoints) {
                if ($location && $location->latitude !== null && $location->longitude !== null) {
                    $mapPoints->push([
                        'label' => $label,
                        'type' => $type,
                        'city' => $location->city,
                        'country' => $location->country,
                        'lat' => (float) $location->latitude,
                        'lng' => (float) $location->longitude,
                    ]);
                }
            };

            $addPoint($selectedShipment->origin, 'Origin', 'origin');
            foreach ($selectedShipment->trackingEvents->sortBy('event_time') as $event) {
                $addPoint($event->location, 'Tracking: ' . str_replace('_', ' ', $event->status), 'tracking');
            }
            $addPoint($selectedShipment->destination, 'Destination', 'destination');
        }

        return view('tracking.index', compact('selectedShipment', 'shipmentsList', 'mapPoints'));
    }
}
