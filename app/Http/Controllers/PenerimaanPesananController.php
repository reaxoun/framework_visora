<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanPesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PenerimaanPesananController extends Controller
{
    public function index(Request $request): View
    {
        $hasPenugasanTable = Schema::hasTable('penugasan');
        $penugasanMenunggu = collect();
        $riwayatPenerimaan = collect();

        if ($hasPenugasanTable) {
            $eksekutorId = auth()->id();

            $menungguQuery = DB::table('penugasan')
                ->where('status_penugasan', 'menunggu_respon')
                ->orderByDesc('tanggal_penugasan');

            if ($eksekutorId) {
                $menungguQuery->where('eksekutor_id', $eksekutorId);
            }

            $penugasanMenunggu = $this->enrichPenugasanCollection($menungguQuery->get());

            $riwayatQuery = DB::table('penerimaan_pesanan')
                ->join('penugasan', 'penugasan.id', '=', 'penerimaan_pesanan.penugasan_id')
                ->select(
                    'penerimaan_pesanan.*',
                    'penugasan.pemesanan_id',
                    'penugasan.eksekutor_id',
                    'penugasan.tanggal_penugasan',
                    'penugasan.catatan_admin',
                    'penugasan.status_penugasan'
                )
                ->orderByDesc('penerimaan_pesanan.tanggal_respon');

            if ($eksekutorId) {
                $riwayatQuery->where('penugasan.eksekutor_id', $eksekutorId);
            }

            $riwayatPenerimaan = $this->enrichPenugasanCollection($riwayatQuery->get());
        }

        return view('penerimaan_pesanan.index', [
            'hasPenugasanTable' => $hasPenugasanTable,
            'penugasanMenunggu' => $penugasanMenunggu,
            'riwayatPenerimaan' => $riwayatPenerimaan,
            'role' => 'eksekutor',
        ]);
    }

    public function show(int $penugasanId): View
    {
        abort_unless(Schema::hasTable('penugasan'), 404, 'Tabel penugasan belum tersedia.');

        $penugasan = DB::table('penugasan')->where('id', $penugasanId)->first();
        abort_if(! $penugasan, 404);

        if (auth()->check() && (int) $penugasan->eksekutor_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke penugasan ini.');
        }

        $penugasan = $this->enrichPenugasanCollection(collect([$penugasan]))->first();
        $penerimaan = PenerimaanPesanan::where('penugasan_id', $penugasanId)->first();

        return view('penerimaan_pesanan.show', [
            'penugasan' => $penugasan,
            'penerimaan' => $penerimaan,
            'role' => 'eksekutor',
        ]);
    }

    public function store(Request $request, int $penugasanId): RedirectResponse
    {
        abort_unless(Schema::hasTable('penugasan'), 404, 'Tabel penugasan belum tersedia.');

        $validated = $request->validate([
            'status_penerimaan' => ['required', 'in:diterima,ditolak'],
            'alasan' => ['required_if:status_penerimaan,ditolak', 'nullable', 'string', 'max:1000'],
        ], [
            'status_penerimaan.required' => 'Keputusan penerimaan wajib dipilih.',
            'status_penerimaan.in' => 'Status penerimaan harus diterima atau ditolak.',
            'alasan.required_if' => 'Alasan penolakan wajib diisi jika menolak pesanan.',
            'alasan.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $penugasan = DB::table('penugasan')->where('id', $penugasanId)->first();
        abort_if(! $penugasan, 404);

        if (auth()->check() && (int) $penugasan->eksekutor_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke penugasan ini.');
        }

        $sudahDirespon = PenerimaanPesanan::where('penugasan_id', $penugasanId)->exists();
        if ($sudahDirespon || $penugasan->status_penugasan !== 'menunggu_respon') {
            return redirect()
                ->route('penerimaan-pesanan.index')
                ->with('error', 'Penugasan ini sudah pernah direspon sebelumnya.');
        }

        DB::transaction(function () use ($penugasan, $penugasanId, $validated) {
            PenerimaanPesanan::create([
                'penugasan_id' => $penugasanId,
                'status_penerimaan' => $validated['status_penerimaan'],
                'alasan' => $validated['alasan'] ?? null,
                'tanggal_respon' => now(),
            ]);

            DB::table('penugasan')
                ->where('id', $penugasanId)
                ->update([
                    'status_penugasan' => $validated['status_penerimaan'],
                    'updated_at' => now(),
                ]);

            if ($validated['status_penerimaan'] === 'ditolak' && Schema::hasTable('pemesanan')) {
                DB::table('pemesanan')
                    ->where('id', $penugasan->pemesanan_id)
                    ->update([
                        'status' => 'menunggu_penugasan',
                        'updated_at' => now(),
                    ]);
            }
        });

        $pesan = $validated['status_penerimaan'] === 'diterima'
            ? 'Pesanan berhasil diterima.'
            : 'Pesanan berhasil ditolak.';

        return redirect()
            ->route('penerimaan-pesanan.index')
            ->with('success', $pesan);
    }

    private function enrichPenugasanCollection($items)
    {
        if ($items->isEmpty() || ! Schema::hasTable('pemesanan')) {
            return $items;
        }

        $pemesananIds = $items->pluck('pemesanan_id')->unique()->filter();
        $pemesananMap = DB::table('pemesanan')
            ->whereIn('id', $pemesananIds)
            ->get()
            ->keyBy('id');

        $paketMap = collect();
        if (Schema::hasTable('paket_layanan')) {
            $paketIds = $pemesananMap->pluck('paket_layanan_id')->unique()->filter();
            $paketMap = DB::table('paket_layanan')
                ->whereIn('id', $paketIds)
                ->get()
                ->keyBy('id');
        }

        $addonsByOrder = collect();
        if (Schema::hasTable('pemesanan_addon') && Schema::hasTable('addon_layanan')) {
            $addonsByOrder = DB::table('pemesanan_addon')
                ->join('addon_layanan', 'addon_layanan.id', '=', 'pemesanan_addon.addon_layanan_id')
                ->whereIn('pemesanan_addon.pemesanan_id', $pemesananIds)
                ->select('pemesanan_addon.pemesanan_id', 'addon_layanan.nama_addon')
                ->get()
                ->groupBy('pemesanan_id');
        }

        return $items->map(function ($item) use ($pemesananMap, $paketMap, $addonsByOrder) {
            $pemesanan = $pemesananMap->get($item->pemesanan_id);
            $item->brief = $pemesanan->brief ?? null;
            $item->deadline = $pemesanan->deadline ?? null;
            $item->nama_paket = $pemesanan && isset($pemesanan->paket_layanan_id)
                ? ($paketMap->get($pemesanan->paket_layanan_id)->nama_paket ?? null)
                : null;
            $item->addons = $addonsByOrder->get($item->pemesanan_id, collect());

            return $item;
        });
    }
}
