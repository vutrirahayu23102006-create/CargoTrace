<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalShipments = Shipment::count();

        $inTransit = Shipment::where(
            'status',
            'IN_TRANSIT'
        )->count();

        $delivered = Shipment::where(
            'status',
            'DELIVERED'
        )->count();

        $openExceptions = ShipmentException::where(
            'status',
            'OPEN'
        )->count();

        $recentShipments = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ])->latest()->take(5)->get();

        // Mengambil lokasi semua shipment untuk peta Dashboard
        $allShipments = Shipment::with([
            'origin',
            'destination',
            'trackingEvents.location',
        ])->get();

        $mapPoints = [];

        foreach ($allShipments as $shipment) {
            $addMapPoint = function ($location, string $label, string $type) use (&$mapPoints, $shipment) {
                if (
                    $location &&
                    $location->latitude !== null &&
                    $location->longitude !== null
                ) {
                    $mapPoints[] = [
                        'label' => $label,
                        'shipment' => $shipment->shipment_number,
                        'type' => $type,
                        'city' => $location->city,
                        'country' => $location->country,
                        'lat' => (float) $location->latitude,
                        'lng' => (float) $location->longitude,
                    ];
                }
            };

            $addMapPoint(
                $shipment->origin,
                'Origin',
                'origin'
            );

            foreach ($shipment->trackingEvents->sortBy('event_time') as $event) {
                $addMapPoint(
                    $event->location,
                    'Tracking: ' . str_replace('_', ' ', $event->status),
                    'tracking'
                );
            }

            $addMapPoint(
                $shipment->destination,
                'Destination',
                'destination'
            );
        }

        return view('dashboard', compact(
            'totalShipments',
            'inTransit',
            'delivered',
            'openExceptions',
            'recentShipments',
            'mapPoints'
        ));
    }
}
