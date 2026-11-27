<?php

namespace App\Http\Controllers;

use App\Models\DelayRule;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DelayRuleController extends Controller
{
    // Menampilkan halaman pengaturan delay rules
    public function index(): View
    {
        // Hanya Admin yang boleh mengakses
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke pengaturan ini.');
        }

        // Mengambil aturan keterlambatan
        // Jika belum tersedia, sistem membuat aturan default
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

    // Menyimpan perubahan delay rules
    public function update(Request $request): RedirectResponse
    {
        // Hanya Admin yang boleh mengubah aturan
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengubah pengaturan ini.');
        }

        // Validasi data
        $validated = $request->validate([
            'low_max_hours' => [
                'required',
                'numeric',
                'min:0',
            ],

            'medium_max_hours' => [
                'required',
                'numeric',
                'gt:low_max_hours',
            ],
        ], [
            'low_max_hours.required' => 'Batas LOW wajib diisi.',
            'low_max_hours.numeric' => 'Batas LOW harus berupa angka.',
            'low_max_hours.min' => 'Batas LOW tidak boleh kurang dari 0.',
            'medium_max_hours.required' => 'Batas MEDIUM wajib diisi.',
            'medium_max_hours.numeric' => 'Batas MEDIUM harus berupa angka.',
            'medium_max_hours.gt' => 'Batas MEDIUM harus lebih besar dari batas LOW.',
        ]);

        // Mengambil aturan yang sudah ada
        $delayRule = DelayRule::first();

        // Membuat aturan jika belum tersedia
        if (!$delayRule) {
            $delayRule = new DelayRule();
        }

        // Menyimpan perubahan
        $delayRule->low_max_hours = $validated['low_max_hours'];
        $delayRule->medium_max_hours = $validated['medium_max_hours'];
        $delayRule->updated_by = auth()->id();

        $delayRule->save();

        return redirect()
            ->route('settings.delay-rules')
            ->with('success', 'Pengaturan delay rules berhasil diperbarui.');
    }
}