<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\EtaService;
use App\Services\WeatherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ]);

        if (auth()->user()->role === 'customer') {
            $query->where('customer_id', auth()->id());
        }

        $shipments = $query
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('shipment_number', 'like', "%{$search}%")
                        ->orWhere('cargo_type', 'like', "%{$search}%");
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->carrier_id, fn ($q, $carrierId) => $q->where('carrier_id', $carrierId))
            ->when($request->origin_location_id, fn ($q, $originId) => $q->where('origin_location_id', $originId))
            ->when($request->destination_location_id, fn ($q, $destId) => $q->where('destination_location_id', $destId))
            ->when($request->date_from, fn ($q, $from) => $q->whereDate('expected_departure_at', '>=', $from))
            ->when($request->date_to, fn ($q, $to) => $q->whereDate('expected_departure_at', '<=', $to))
            ->when($request->delayed === '1', function ($q) {
                $q->whereNotNull('estimated_arrival_at')
                    ->whereColumn('estimated_arrival_at', '>', 'expected_arrival_at');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('city')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    public function create(): View
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk membuat shipment.');
        }

        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('country')->orderBy('city')->get();

        return view('shipments.create', compact('customers', 'carriers', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk membuat shipment.');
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
        $validated['created_by'] = auth()->id();
        $validated['status'] = 'CREATED';
        $validated['estimated_arrival_at'] = $validated['expected_arrival_at'];

        $shipment = Shipment::create($validated);

        Notification::create([
            'user_id' => $shipment->customer_id,
            'shipment_id' => $shipment->id,
            'title' => 'New Shipment Created',
            'message' => "Shipment {$shipment->shipment_number} has been created and scheduled.",
            'type' => 'SHIPMENT_CREATED',
        ]);

        AuditLogService::record(
            'CREATED_SHIPMENT',
            'Shipment',
            $shipment->id,
            "Created shipment {$shipment->shipment_number}",
            null,
            $shipment->toArray()
        );

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Shipment berhasil ditambahkan.');
    }

    public function show(
        Shipment $shipment,
        EtaService $etaService,
        WeatherService $weatherService
    ): View {
        if (auth()->user()->role === 'customer' && $shipment->customer_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke shipment ini.');
        }

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions',
            'exceptions.resolver',
        ]);

        $locations = Location::orderBy('country')->orderBy('city')->get();
        $etaAnalysis = $etaService->analyze($shipment);

        $destinationWeather = $weatherService->getCurrentWeather(
            $shipment->destination?->latitude ? (float) $shipment->destination->latitude : null,
            $shipment->destination?->longitude ? (float) $shipment->destination->longitude : null
        );

        $mapPoints = collect();

        $addMapPoint = function ($location, string $label, string $type) use (&$mapPoints) {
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

        $addMapPoint($shipment->origin, 'Origin', 'origin');

        foreach ($shipment->trackingEvents->sortBy('event_time') as $event) {
            $addMapPoint(
                $event->location,
                'Tracking: ' . str_replace('_', ' ', $event->status),
                'tracking'
            );
        }

        $addMapPoint($shipment->destination, 'Destination', 'destination');

        return view('shipments.show', compact(
            'shipment',
            'locations',
            'etaAnalysis',
            'mapPoints',
            'destinationWeather'
        ));
    }

    public function edit(Shipment $shipment): View
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah shipment.');
        }

        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('country')->orderBy('city')->get();

        return view('shipments.edit', compact('shipment', 'customers', 'carriers', 'locations'));
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah shipment.');
        }

        if ($shipment->status === 'DELIVERED') {
            return back()->with('error', 'Shipment yang sudah DELIVERED tidak dapat diubah.');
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

        $old = $shipment->toArray();
        $shipment->update($validated);

        AuditLogService::record(
            'UPDATED_SHIPMENT',
            'Shipment',
            $shipment->id,
            "Updated shipment {$shipment->shipment_number}",
            $old,
            $shipment->fresh()->toArray()
        );

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Shipment berhasil diperbarui.');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus shipment.');
        }

        if ($shipment->status === 'DELIVERED') {
            return back()->with('error', 'Shipment yang sudah DELIVERED tidak dapat dihapus.');
        }

        $number = $shipment->shipment_number;
        $id = $shipment->id;
        $shipment->delete();

        AuditLogService::record(
            'DELETED_SHIPMENT',
            'Shipment',
            $id,
            "Deleted shipment {$number}"
        );

        return redirect()
            ->route('shipments.index')
            ->with('success', "Shipment {$number} berhasil dihapus.");
    }

    public function updateEta(Request $request, Shipment $shipment): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui ETA.');
        }

        if ($shipment->status === 'DELIVERED') {
            return back()->with('error', 'ETA tidak dapat diubah karena shipment sudah DELIVERED.');
        }

        $validated = $request->validate([
            'estimated_arrival_at' => ['required', 'date', 'after:now'],
        ]);

        $oldEta = $shipment->estimated_arrival_at?->toIso8601String();
        $shipment->estimated_arrival_at = $validated['estimated_arrival_at'];
        $shipment->save();

        AuditLogService::record(
            'UPDATED_ETA',
            'Shipment',
            $shipment->id,
            "Updated ETA for {$shipment->shipment_number}",
            ['estimated_arrival_at' => $oldEta],
            ['estimated_arrival_at' => $shipment->estimated_arrival_at?->toIso8601String()]
        );

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Estimated arrival time berhasil diperbarui.');
    }

    public function exportCsv(): StreamedResponse
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination'])->latest();
        if (auth()->user()->role === 'customer') {
            $query->where('customer_id', auth()->id());
        }
        $shipments = $query->get();

        return response()->streamDownload(function () use ($shipments) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Shipment Number',
                'Customer',
                'Carrier',
                'Origin',
                'Destination',
                'Cargo Type',
                'Weight (kg)',
                'Volume (m3)',
                'Status',
                'Expected Departure',
                'Expected Arrival',
                'Actual Delivered',
            ]);
            foreach ($shipments as $s) {
                fputcsv($out, [
                    $s->shipment_number,
                    $s->customer->name ?? '-',
                    $s->carrier->name ?? '-',
                    ($s->origin->city ?? '-') . ', ' . ($s->origin->country ?? '-'),
                    ($s->destination->city ?? '-') . ', ' . ($s->destination->country ?? '-'),
                    $s->cargo_type,
                    $s->total_weight_kg,
                    $s->total_volume_m3,
                    $s->status,
                    optional($s->expected_departure_at)->format('Y-m-d H:i'),
                    optional($s->expected_arrival_at)->format('Y-m-d H:i'),
                    optional($s->actual_delivered_at)->format('Y-m-d H:i') ?: '-',
                ]);
            }
            fclose($out);
        }, 'cargotrace-shipments-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
