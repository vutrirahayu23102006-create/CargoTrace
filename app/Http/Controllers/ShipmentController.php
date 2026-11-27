<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    // Menampilkan daftar shipment
    public function index(Request $request): View
    {
        $shipments = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination'
        ])
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        })
        ->when($request->status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('shipments.index', compact('shipments'));
    }

    // Menampilkan formulir tambah shipment
    public function create(): View
    {
        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $carriers = Carrier::orderBy('name')->get();

        $locations = Location::orderBy('country')
            ->orderBy('city')
            ->get();

        return view('shipments.create', compact(
            'customers',
            'carriers',
            'locations'
        ));
    }

    // Menyimpan shipment baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_location_id' => [
                'required',
                'exists:locations,id',
                'different:destination_location_id'
            ],
            'destination_location_id' => [
                'required',
                'exists:locations,id'
            ],
            'cargo_type' => ['required', 'string', 'max:255'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'total_volume_m3' => ['nullable', 'numeric', 'min:0'],
            'expected_departure_at' => ['required', 'date'],
            'expected_arrival_at' => [
                'required',
                'date',
                'after:expected_departure_at'
            ],
        ]);

        $validated['shipment_number'] = 'CT-'
            . now()->format('Ymd')
            . '-'
            . strtoupper(Str::random(5));

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'CREATED';

        Shipment::create($validated);

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Shipment berhasil ditambahkan.');
    }

    // Menampilkan detail shipment dan analisis ETA
    public function show(
        Shipment $shipment,
        EtaService $etaService
    ): View {
        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions',
            'exceptions.resolver'
        ]);

        $locations = Location::orderBy('country')
            ->orderBy('city')
            ->get();

        $etaAnalysis = $etaService->analyze($shipment);

        // Menyiapkan titik rute untuk peta shipment
        $mapPoints = collect();

        $addMapPoint = function ($location, string $label, string $type) use (&$mapPoints) {
            if (
                $location &&
                $location->latitude !== null &&
                $location->longitude !== null
            ) {
                $mapPoints->push([
                    'label' => $label,
                    'type' => $type,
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
            'mapPoints'
        ));
    }

    // Memperbarui Estimated Arrival Time (ETA)
    public function updateEta(
        Request $request,
        Shipment $shipment
    ): RedirectResponse {
        // Hanya Admin dan Logistics Operator yang boleh memperbarui ETA
        if (!in_array(auth()->user()->role, ['admin', 'operator'])) {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui ETA.');
        }

        // ETA tidak boleh diubah jika shipment sudah selesai
        if ($shipment->status === 'DELIVERED') {
            return back()->with(
                'error',
                'ETA tidak dapat diubah karena shipment sudah DELIVERED.'
            );
        }

        // Validasi tanggal dan waktu ETA
        $validated = $request->validate([
            'estimated_arrival_at' => [
                'required',
                'date',
                'after:now'
            ],
        ]);

        // Simpan ETA terbaru
        $shipment->estimated_arrival_at = $validated['estimated_arrival_at'];
        $shipment->save();

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Estimated arrival time berhasil diperbarui.');
    }
}
