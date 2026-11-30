<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\WeatherService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $shipmentQuery = Shipment::query();

        if ($user->role === 'customer') {
            $shipmentQuery->where('customer_id', $user->id);
        }

        $totalShipments = (clone $shipmentQuery)->count();

        $inTransit = (clone $shipmentQuery)
            ->where('status', 'IN_TRANSIT')
            ->count();

        $delivered = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->count();

        $pendingCount = (clone $shipmentQuery)
            ->whereIn('status', ['CREATED', 'BOOKED', 'PICKED_UP'])
            ->count();

        $openExceptions = ShipmentException::where('status', 'OPEN')
            ->whereHas('shipment', function ($query) use ($user) {
                if ($user->role === 'customer') {
                    $query->where('customer_id', $user->id);
                }
            })
            ->count();

        $recentShipments = (clone $shipmentQuery)
            ->with([
                'customer',
                'carrier',
                'origin',
                'destination',
            ])
            ->latest()
            ->take(5)
            ->get();

        // Statistik shipment selama 7 hari terakhir (kompatibilitas).
        $shipmentTrend = [];
        $today = Carbon::today();

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);

            $shipmentTrend[] = [
                'label' => $date->format('M d'),
                'date' => $date->toDateString(),
                'count' => (clone $shipmentQuery)
                    ->whereDate('created_at', $date->toDateString())
                    ->count(),
            ];
        }

        // Data Line Chart aktual dari database untuk filter 7D, 30D, dan 90D.
        $buildPerformanceSeries = function (int $days) use ($shipmentQuery, $today): array {
            $step = $days === 7 ? 1 : ($days === 30 ? 5 : 15);
            $series = [];

            for ($offset = $days - 1; $offset >= 0; $offset -= $step) {
                $end = $today->copy()->subDays($offset)->endOfDay();
                $start = $today->copy()->subDays(min($days - 1, $offset + $step - 1))->startOfDay();

                $totalBucket = (clone $shipmentQuery)
                    ->whereBetween('created_at', [$start, $end])
                    ->count();

                $deliveredBucket = (clone $shipmentQuery)
                    ->where('status', 'DELIVERED')
                    ->whereBetween('created_at', [$start, $end])
                    ->count();

                $pendingBucket = (clone $shipmentQuery)
                    ->whereIn('status', ['CREATED', 'BOOKED', 'PICKED_UP'])
                    ->whereBetween('created_at', [$start, $end])
                    ->count();

                $series[] = [
                    'label' => $end->format('M d'),
                    'total' => $totalBucket,
                    'delivered' => $deliveredBucket,
                    'pending' => $pendingBucket,
                ];
            }

            return $series;
        };

        $performanceSeries = [
            '7' => $buildPerformanceSeries(7),
            '30' => $buildPerformanceSeries(30),
            '90' => $buildPerformanceSeries(90),
        ];

        // Statistik shipment 6 bulan terakhir.
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $monthlyStats[] = [
                'label' => $month->format('M'),
                'count' => (clone $shipmentQuery)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }

        // Jumlah shipment berdasarkan status.
        $statusBreakdown = [
            'CREATED' => (clone $shipmentQuery)->where('status', 'CREATED')->count(),
            'BOOKED' => (clone $shipmentQuery)->where('status', 'BOOKED')->count(),
            'PICKED_UP' => (clone $shipmentQuery)->where('status', 'PICKED_UP')->count(),
            'IN_TRANSIT' => $inTransit,
            'DELIVERED' => $delivered,
        ];

        // Data lokasi aktual dari database untuk 3D Globe & Peta.
        $allShipments = (clone $shipmentQuery)
            ->with([
                'customer',
                'carrier',
                'origin',
                'destination',
                'trackingEvents.location',
            ])
            ->get();

        $mapPoints = [];
        $globeRoutes = [];

        foreach ($allShipments as $shipment) {
            $addMapPoint = function ($location, string $label, string $type) use (&$mapPoints, $shipment) {
                if ($location && $location->latitude !== null && $location->longitude !== null) {
                    $mapPoints[] = [
                        'id' => $shipment->id,
                        'label' => $label,
                        'shipment' => $shipment->shipment_number,
                        'status' => $shipment->status,
                        'carrier' => $shipment->carrier->name ?? '-',
                        'type' => $type,
                        'city' => $location->city,
                        'country' => $location->country,
                        'lat' => (float) $location->latitude,
                        'lng' => (float) $location->longitude,
                    ];
                }
            };

            $addMapPoint($shipment->origin, 'Origin', 'origin');

            $checkpoints = [];
            foreach ($shipment->trackingEvents->sortBy('event_time') as $event) {
                $addMapPoint(
                    $event->location,
                    'Tracking: ' . str_replace('_', ' ', $event->status),
                    'tracking'
                );

                if ($event->location && $event->location->latitude !== null && $event->location->longitude !== null) {
                    $checkpoints[] = [
                        'city' => $event->location->city,
                        'country' => $event->location->country,
                        'lat' => (float) $event->location->latitude,
                        'lng' => (float) $event->location->longitude,
                        'status' => $event->status,
                        'time' => optional($event->event_time)->format('d M Y H:i'),
                    ];
                }
            }

            $addMapPoint($shipment->destination, 'Destination', 'destination');

            if (
                $shipment->origin && $shipment->origin->latitude !== null && $shipment->origin->longitude !== null &&
                $shipment->destination && $shipment->destination->latitude !== null && $shipment->destination->longitude !== null
            ) {
                $carrierName = strtolower($shipment->carrier->name ?? '');
                $transportMode = str_contains($carrierName, 'maersk') || str_contains($carrierName, 'sea')
                    ? 'ship'
                    : (str_contains($carrierName, 'jne') || str_contains($carrierName, 'truck') || str_contains($carrierName, 'land')
                        ? 'truck'
                        : 'plane');

                $globeRoutes[] = [
                    'id' => $shipment->id,
                    'shipment_number' => $shipment->shipment_number,
                    'status' => $shipment->status,
                    'carrier' => $shipment->carrier->name ?? '-',
                    'transport_mode' => $transportMode,
                    'cargo_type' => $shipment->cargo_type,
                    'customer' => $shipment->customer->name ?? '-',
                    'origin' => [
                        'city' => $shipment->origin->city,
                        'country' => $shipment->origin->country,
                        'lat' => (float) $shipment->origin->latitude,
                        'lng' => (float) $shipment->origin->longitude,
                    ],
                    'destination' => [
                        'city' => $shipment->destination->city,
                        'country' => $shipment->destination->country,
                        'lat' => (float) $shipment->destination->latitude,
                        'lng' => (float) $shipment->destination->longitude,
                    ],
                    'checkpoints' => $checkpoints,
                ];
            }
        }

        $unreadNotificationsCount = Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        // Prediksi cuaca tujuan pengiriman terbaru menggunakan WeatherService (Open-Meteo).
        $weatherTarget = $recentShipments->first()?->destination
            ?? $allShipments->first()?->destination;
        $destinationWeather = null;

        if ($weatherTarget && $weatherTarget->latitude !== null && $weatherTarget->longitude !== null) {
            $weatherData = app(WeatherService::class)->getCurrentWeather(
                (float) $weatherTarget->latitude,
                (float) $weatherTarget->longitude
            );

            if ($weatherData) {
                $destinationWeather = array_merge($weatherData, [
                    'city' => $weatherTarget->city,
                    'country' => $weatherTarget->country,
                ]);
            }
        }

        // Route Group A, B, C KPI & Configuration
        $deliveredCount = $allShipments->where('status', 'DELIVERED')->count();
        $onTimeCount = $allShipments->where('status', 'DELIVERED')->filter(function ($s) {
            return !$s->actual_delivered_at || !$s->expected_arrival_at || $s->actual_delivered_at->lte($s->expected_arrival_at);
        })->count();
        $onTimeRate = $deliveredCount > 0 ? round(($onTimeCount / $deliveredCount) * 100, 1) : 100.0;

        $delayedHoursList = $allShipments->map(function ($s) {
            if ($s->estimated_arrival_at && $s->expected_arrival_at && $s->estimated_arrival_at->gt($s->expected_arrival_at)) {
                return $s->expected_arrival_at->diffInHours($s->estimated_arrival_at);
            }
            return null;
        })->filter()->values();
        $avgDelayHours = $delayedHoursList->count() > 0 ? round($delayedHoursList->avg(), 1) : 0;

        $resolvedExceptions = ShipmentException::where('status', 'RESOLVED')
            ->whereNotNull('detected_at')
            ->whereNotNull('resolved_at')
            ->get();
        $avgResolutionHours = $resolvedExceptions->count() > 0
            ? round($resolvedExceptions->avg(fn ($ex) => $ex->detected_at->diffInHours($ex->resolved_at)), 1)
            : 8.0;

        $routeGroups = [
            [
                'code' => 'Group A',
                'color' => '#1E3A8A',
                'route' => 'Southeast Asia → Europe',
                'threshold' => '12h',
                'exception' => 'Customs Hold',
                'kpi_label' => 'On-Time Delivery Rate',
                'kpi_value' => $onTimeRate . '%',
            ],
            [
                'code' => 'Group B',
                'color' => '#0D9488',
                'route' => 'Asia → North America',
                'threshold' => '18h',
                'exception' => 'Weather Delay',
                'kpi_label' => 'Average Delay Duration',
                'kpi_value' => $avgDelayHours . 'h',
            ],
            [
                'code' => 'Group C',
                'color' => '#EA580C',
                'route' => 'Southeast Asia → Australia',
                'threshold' => '24h',
                'exception' => 'Documentation Issue',
                'kpi_label' => 'Exception Resolution Time',
                'kpi_value' => $avgResolutionHours . 'h',
            ],
        ];

        return view('dashboard', compact(
            'totalShipments',
            'inTransit',
            'delivered',
            'pendingCount',
            'openExceptions',
            'recentShipments',
            'mapPoints',
            'globeRoutes',
            'shipmentTrend',
            'performanceSeries',
            'monthlyStats',
            'statusBreakdown',
            'unreadNotificationsCount',
            'destinationWeather',
            'routeGroups'
        ));
    }
}
