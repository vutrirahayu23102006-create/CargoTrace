<?php

namespace App\Http\Controllers;

use App\Models\DelayRule;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DelayRuleController extends Controller
{
    public function index(): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke pengaturan ini.');
        }

        $delayRule = DelayRule::firstOrCreate(
            [],
            [
                'low_max_hours' => 6,
                'medium_max_hours' => 24,
                'updated_by' => auth()->id(),
            ]
        );

        return view('settings.delay-rules', compact('delayRule'));
    }

    public function update(Request $request): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengubah pengaturan ini.');
        }

        $validated = $request->validate([
            'low_max_hours' => ['required', 'numeric', 'min:0'],
            'medium_max_hours' => ['required', 'numeric', 'gt:low_max_hours'],
        ], [
            'low_max_hours.required' => 'Batas LOW wajib diisi.',
            'low_max_hours.numeric' => 'Batas LOW harus berupa angka.',
            'low_max_hours.min' => 'Batas LOW tidak boleh kurang dari 0.',
            'medium_max_hours.required' => 'Batas MEDIUM wajib diisi.',
            'medium_max_hours.numeric' => 'Batas MEDIUM harus berupa angka.',
            'medium_max_hours.gt' => 'Batas MEDIUM harus lebih besar dari batas LOW.',
        ]);

        $delayRule = DelayRule::first() ?? new DelayRule();
        $old = $delayRule->exists ? $delayRule->toArray() : null;

        $delayRule->low_max_hours = $validated['low_max_hours'];
        $delayRule->medium_max_hours = $validated['medium_max_hours'];
        $delayRule->updated_by = auth()->id();
        $delayRule->save();

        AuditLogService::record(
            'UPDATED_DELAY_RULE',
            'DelayRule',
            $delayRule->id,
            "Updated delay rule thresholds (LOW <= {$delayRule->low_max_hours}h, MEDIUM <= {$delayRule->medium_max_hours}h)",
            $old,
            $delayRule->toArray()
        );

        return redirect()
            ->route('settings.delay-rules')
            ->with('success', 'Pengaturan delay rules berhasil diperbarui.');
    }
}
