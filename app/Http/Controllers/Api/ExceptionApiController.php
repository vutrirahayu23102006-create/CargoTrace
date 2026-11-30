<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShipmentException;
use Illuminate\Http\Request;

class ExceptionApiController extends Controller
{
    public function update(Request $request, ShipmentException $exception)
    {
        if (! in_array($request->user()->role, ['admin', 'operator'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:OPEN,INVESTIGATING,RESOLVED'],
        ]);

        $exception->status = $validated['status'];

        if ($validated['status'] === 'RESOLVED') {
            $exception->resolved_by = $request->user()->id;
            $exception->resolved_at = now();
        } else {
            $exception->resolved_by = null;
            $exception->resolved_at = null;
        }

        $exception->save();

        return response()->json([
            'message' => 'Exception updated.',
            'data' => $exception->fresh(),
        ]);
    }
}
