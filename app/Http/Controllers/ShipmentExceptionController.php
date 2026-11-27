<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ShipmentExceptionController extends Controller
{
    // Membuat laporan masalah pengiriman
    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        if (!in_array(auth()->user()->role, ['admin', 'operator'])) {
            abort(403, 'Anda tidak memiliki izin.');
        }

        $validated = $request->validate([
            'exception_type' => [
                'required',
                'in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE'
            ],
            'severity' => [
                'required',
                'in:LOW,MEDIUM,HIGH'
            ],
            'description' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);

        ShipmentException::create([
            'shipment_id' => $shipment->id,
            'reported_by' => auth()->id(),
            'exception_type' => $validated['exception_type'],
            'severity' => $validated['severity'],
            'status' => 'OPEN',
            'description' => $validated['description'],
            'detected_at' => now(),
        ]);

        return back()->with(
            'success',
            'Shipment exception berhasil dilaporkan.'
        );
    }

    // Memperbarui status masalah pengiriman
    public function update(Request $request, ShipmentException $exception): RedirectResponse
    {
        if (!in_array(auth()->user()->role, ['admin', 'operator'])) {
            abort(403, 'Anda tidak memiliki izin.');
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'in:OPEN,INVESTIGATING,RESOLVED'
            ],
        ]);

        $exception->status = $validated['status'];

        if ($validated['status'] === 'RESOLVED') {
            DB::transaction(function () use ($exception) {
                $exception->resolved_by = auth()->id();
                $exception->resolved_at = now();
                $exception->save();
            });
        } else {
            $exception->resolved_by = null;
            $exception->resolved_at = null;
            $exception->save();
        }

        return back()->with(
            'success',
            'Status shipment exception berhasil diperbarui.'
        );
    }
}
