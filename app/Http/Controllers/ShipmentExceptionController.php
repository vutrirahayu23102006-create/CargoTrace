<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShipmentExceptionController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = ShipmentException::with(['shipment.customer', 'reporter', 'resolver']);

        if ($user->role === 'customer') {
            $query->whereHas('shipment', fn ($q) => $q->where('customer_id', $user->id));
        }

        $exceptions = $query
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->severity, fn ($q, $severity) => $q->where('severity', $severity))
            ->latest('detected_at')
            ->paginate(12)
            ->withQueryString();

        return view('exceptions.index', compact('exceptions'));
    }

    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki izin.');
        }

        $validated = $request->validate([
            'exception_type' => ['required', 'in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE'],
            'severity' => ['required', 'in:LOW,MEDIUM,HIGH'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $exception = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'reported_by' => auth()->id(),
            'exception_type' => $validated['exception_type'],
            'severity' => $validated['severity'],
            'status' => 'OPEN',
            'description' => $validated['description'],
            'detected_at' => now(),
        ]);

        Notification::create([
            'user_id' => $shipment->customer_id,
            'shipment_id' => $shipment->id,
            'title' => 'Shipment Exception: ' . str_replace('_', ' ', $validated['exception_type']),
            'message' => "An exception ({$validated['severity']}) was reported on {$shipment->shipment_number}.",
            'type' => 'EXCEPTION_REPORTED',
        ]);

        AuditLogService::record(
            'REPORTED_EXCEPTION',
            'ShipmentException',
            $exception->id,
            "Reported {$validated['exception_type']} on {$shipment->shipment_number}"
        );

        return back()->with('success', 'Shipment exception berhasil dilaporkan.');
    }

    public function update(Request $request, ShipmentException $exception): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki izin.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:OPEN,INVESTIGATING,RESOLVED'],
        ]);

        $oldStatus = $exception->status;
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

        AuditLogService::record(
            'UPDATED_EXCEPTION',
            'ShipmentException',
            $exception->id,
            "Changed exception #{$exception->id} status from {$oldStatus} to {$validated['status']}"
        );

        return back()->with('success', 'Status shipment exception berhasil diperbarui.');
    }
}
