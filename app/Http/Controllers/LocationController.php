<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman locations.');
        }

        $locations = Location::when($request->search, function ($q, $search) {
            $q->where('city', 'like', "%{$search}%")
                ->orWhere('country', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
        })
            ->orderBy('country')
            ->orderBy('city')
            ->paginate(12)
            ->withQueryString();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menambah location.');
        }

        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menambah location.');
        }

        $validated = $request->validate([
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $location = Location::create($validated);

        AuditLogService::record('CREATED_LOCATION', 'Location', $location->id, "Created location {$location->city}, {$location->country}");

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengubah location.');
        }

        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengubah location.');
        }

        $validated = $request->validate([
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $location->update($validated);

        AuditLogService::record('UPDATED_LOCATION', 'Location', $location->id, "Updated location {$location->city}, {$location->country}");

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menghapus location.');
        }

        if ($location->originShipments()->exists() || $location->destinationShipments()->exists() || $location->trackingEvents()->exists()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena sedang digunakan.');
        }

        $name = "{$location->city}, {$location->country}";
        $id = $location->id;
        $location->delete();

        AuditLogService::record('DELETED_LOCATION', 'Location', $id, "Deleted location {$name}");

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}
