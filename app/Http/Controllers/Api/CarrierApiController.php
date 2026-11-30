<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Carrier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden.'], 403);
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

        return response()->json(['message' => 'Carrier created.', 'data' => $carrier], 201);
    }
}
