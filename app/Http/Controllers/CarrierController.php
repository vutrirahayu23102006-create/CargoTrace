<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function index(Request $request): View
    {
        if (! in_array(auth()->user()->role, ['admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman carriers.');
        }

        $carriers = Carrier::withCount('shipments')
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('carriers.index', compact('carriers'));
    }

    public function create(): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menambah carrier.');
        }

        return view('carriers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menambah carrier.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:carriers,code'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        $carrier = Carrier::create($validated);

        AuditLogService::record('CREATED_CARRIER', 'Carrier', $carrier->id, "Created carrier {$carrier->name}");

        return redirect()->route('carriers.index')->with('success', 'Carrier berhasil ditambahkan.');
    }

    public function edit(Carrier $carrier): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengubah carrier.');
        }

        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengubah carrier.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:carriers,code,' . $carrier->id],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        $carrier->update($validated);

        AuditLogService::record('UPDATED_CARRIER', 'Carrier', $carrier->id, "Updated carrier {$carrier->name}");

        return redirect()->route('carriers.index')->with('success', 'Carrier berhasil diperbarui.');
    }

    public function destroy(Carrier $carrier): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menghapus carrier.');
        }

        if ($carrier->shipments()->exists()) {
            return back()->with('error', 'Carrier tidak dapat dihapus karena masih memiliki shipment.');
        }

        $name = $carrier->name;
        $id = $carrier->id;
        $carrier->delete();

        AuditLogService::record('DELETED_CARRIER', 'Carrier', $id, "Deleted carrier {$name}");

        return redirect()->route('carriers.index')->with('success', 'Carrier berhasil dihapus.');
    }
}
