<?php

namespace App\Services;

use App\Models\DelayRule;
use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Menganalisis estimasi waktu kedatangan shipment.
     */
    public function analyze(Shipment $shipment): array
    {
        $expectedArrival = $shipment->expected_arrival_at;
        $estimatedArrival = $shipment->estimated_arrival_at;

        if (!$expectedArrival || !$estimatedArrival) {
            return [
                'status' => 'UNKNOWN',
                'is_delayed' => false,
                'delay_hours' => 0,
                'severity' => 'NONE',
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
            ];
        }

        $expected = Carbon::parse($expectedArrival);
        $estimated = Carbon::parse($estimatedArrival);

        $differenceInMinutes = $expected->diffInMinutes($estimated, false);
        $delayHours = max(0, $differenceInMinutes / 60);

        $delayRule = DelayRule::first();

        $lowMaxHours = $delayRule
            ? (float) $delayRule->low_max_hours
            : 6.0;

        $mediumMaxHours = $delayRule
            ? (float) $delayRule->medium_max_hours
            : 24.0;

        if ($differenceInMinutes < 0) {
            $status = 'EARLY';
            $severity = 'NONE';
        } elseif (abs($differenceInMinutes) < 0.00001) {
            $status = 'ON_TIME';
            $severity = 'NONE';
        } else {
            $status = 'DELAYED';

            if ($delayHours <= $lowMaxHours) {
                $severity = 'LOW';
            } elseif ($delayHours <= $mediumMaxHours) {
                $severity = 'MEDIUM';
            } else {
                $severity = 'HIGH';
            }
        }

        return [
            'status' => $status,
            'is_delayed' => $differenceInMinutes > 0,
            'delay_hours' => round($delayHours, 2),
            'severity' => $severity,
            'expected_arrival' => $expectedArrival,
            'estimated_arrival' => $estimatedArrival,
        ];
    }
}
