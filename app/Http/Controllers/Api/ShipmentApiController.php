<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::with([
            'customer:id,name,email',
            'carrier:id,name',
            'origin:id,city,country',
            'destination:id,city,country',
        ]);

        // Customer hanya dapat melihat shipment miliknya.
        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where('shipment_number', 'like', '%' . $search . '%');
        }

        $shipments = $query
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $shipments->items(),
            'pagination' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ]);
    }
}
