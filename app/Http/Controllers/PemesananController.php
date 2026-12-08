<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PemesananController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            Schema::hasTable('pemesanan') && Schema::hasTable('paket_layanan'),
            503,
            'Fitur pemesanan belum siap. Import visora.sql atau jalankan php artisan migrate.'
        );

        if ($request->filled('addon_ids')) {
            abort_unless(
                Schema::hasTable('addon_layanan') && Schema::hasTable('pemesanan_addon'),
                422,
                'Add-on belum tersedia untuk pemesanan.'
            );
        }

        $validated = $request->validate([
            'paket_layanan_id' => ['required', 'integer', 'exists:paket_layanan,id'],
            'brief' => ['required', 'string', 'max:10000'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'addon_ids' => ['nullable', 'array'],
            'addon_ids.*' => ['integer', 'distinct', 'exists:addon_layanan,id'],
        ], [
            'paket_layanan_id.required' => 'Silakan pilih paket layanan terlebih dahulu.',
            'brief.required' => 'Brief pesanan wajib diisi.',
            'deadline.required' => 'Deadline pesanan wajib diisi.',
            'deadline.after_or_equal' => 'Deadline tidak boleh sebelum hari ini.',
        ]);

        $paket = DB::table('paket_layanan')
            ->where('id', $validated['paket_layanan_id'])
            ->where('status', 'aktif')
            ->first();

        abort_if(! $paket, 422, 'Paket layanan tidak tersedia.');

        $addons = collect();
        if (! empty($validated['addon_ids'])) {
            $addonQuery = DB::table('addon_layanan')
                ->whereIn('id', $validated['addon_ids'])
                ->where('status', 'aktif');

            if (Schema::hasColumn('addon_layanan', 'kategori_layanan_id')) {
                $addonQuery->where(function ($q) use ($paket) {
                    $q->whereNull('kategori_layanan_id')
                        ->orWhere('kategori_layanan_id', $paket->kategori_layanan_id);
                });
            }

            $addons = $addonQuery->get();

            if ($addons->count() !== count($validated['addon_ids'])) {
                return back()
                    ->withInput()
                    ->with('error', 'Salah satu add-on tidak sesuai dengan kategori paket yang dipilih.');
            }
        }

        DB::transaction(function () use ($validated, $paket, $addons) {
            $hargaPaket = (float) $paket->harga;
            $totalAddon = $addons->sum(fn ($addon) => (float) $addon->harga);
            $now = now();

            $pemesananId = DB::table('pemesanan')->insertGetId([
                'user_id' => auth()->id(),
                'paket_layanan_id' => $paket->id,
                'brief' => $validated['brief'],
                'deadline' => $validated['deadline'],
                'harga_paket' => $hargaPaket,
                'total_harga' => $hargaPaket + $totalAddon,
                'status' => 'menunggu_penugasan',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($addons as $addon) {
                DB::table('pemesanan_addon')->insert([
                    'pemesanan_id' => $pemesananId,
                    'addon_layanan_id' => $addon->id,
                    'jumlah' => 1,
                    'harga_satuan' => $addon->harga,
                    'subtotal' => $addon->harga,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return redirect()
            ->route('dashboard.user')
            ->with('success', 'Pesanan berhasil dibuat dan menunggu penugasan admin.');
    }
}
