<?php

namespace App\Http\Controllers;

use App\Models\Pengerjaan;
use App\Models\ProgresPengerjaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PengerjaanPesananController extends Controller
{
    public function index(): View
    {
        $daftarTugas = collect();

        if (Schema::hasTable('penugasan')) {
            $daftarTugas = DB::table('penugasan')
                ->leftJoin('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
                ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
                ->leftJoin('pengerjaan', 'pengerjaan.penugasan_id', '=', 'penugasan.id')
                ->where('penugasan.eksekutor_id', auth()->id())
                ->whereIn('penugasan.status_penugasan', ['diterima', 'aktif', 'selesai'])
                ->select(
                    'penugasan.*',
                    'pemesanan.deadline',
                    'paket_layanan.nama_paket',
                    'pengerjaan.id as pengerjaan_id',
                    'pengerjaan.status_pengerjaan',
                    'pengerjaan.tanggal_mulai',
                    'pengerjaan.tanggal_selesai'
                )
                ->orderByDesc('penugasan.id')
                ->get();

            if ($daftarTugas->isNotEmpty() && Schema::hasTable('progres_pengerjaan')) {
                $pengerjaanIds = $daftarTugas->pluck('pengerjaan_id')->filter()->unique();
                $progresMap = DB::table('progres_pengerjaan')
                    ->whereIn('pengerjaan_id', $pengerjaanIds)
                    ->orderByDesc('id')
                    ->get()
                    ->groupBy('pengerjaan_id')
                    ->map(fn ($rows) => $rows->first()->persentase);

                $daftarTugas->each(function ($t) use ($progresMap) {
                    $t->persentase = $t->pengerjaan_id ? ($progresMap->get($t->pengerjaan_id) ?? 0) : 0;
                });
            }
        }

        return view('pengerjaan.index', compact('daftarTugas'));
    }

    public function show(int $penugasanId): View
    {
        $penugasan = $this->findAuthorizedPenugasan($penugasanId);

        $addons = Schema::hasTable('pemesanan_addon') && Schema::hasTable('addon_layanan')
            ? DB::table('pemesanan_addon')
                ->join('addon_layanan', 'addon_layanan.id', '=', 'pemesanan_addon.addon_layanan_id')
                ->where('pemesanan_addon.pemesanan_id', $penugasan->pemesanan_id)
                ->select('addon_layanan.nama_addon')
                ->get()
            : collect();

        $pengerjaan = Pengerjaan::where('penugasan_id', $penugasanId)->first();
        $progresList = $pengerjaan
            ? ProgresPengerjaan::where('pengerjaan_id', $pengerjaan->id)->orderByDesc('id')->get()
            : collect();

        $persentaseTerakhir = $progresList->first()->persentase ?? 0;

        return view('pengerjaan.show', compact('penugasan', 'addons', 'pengerjaan', 'progresList', 'persentaseTerakhir'));
    }

    public function start(int $penugasanId): RedirectResponse
    {
        $penugasan = $this->findAuthorizedPenugasan($penugasanId);

        if (Pengerjaan::where('penugasan_id', $penugasanId)->exists()) {
            return redirect()
                ->route('pengerjaan-pesanan.show', $penugasanId)
                ->with('error', 'Pengerjaan untuk penugasan ini sudah dimulai.');
        }

        DB::transaction(function () use ($penugasan, $penugasanId) {
            $pengerjaan = Pengerjaan::create([
                'penugasan_id' => $penugasanId,
                'tanggal_mulai' => now(),
                'status_pengerjaan' => 'dikerjakan',
            ]);

            ProgresPengerjaan::create([
                'pengerjaan_id' => $pengerjaan->id,
                'persentase' => 0,
                'keterangan' => 'Pengerjaan pesanan dimulai oleh eksekutor.',
                'tanggal_progres' => now(),
            ]);

            DB::table('penugasan')
                ->where('id', $penugasanId)
                ->update([
                    'status_penugasan' => 'aktif',
                    'updated_at' => now(),
                ]);

            if (Schema::hasTable('pemesanan')) {
                DB::table('pemesanan')
                    ->where('id', $penugasan->pemesanan_id)
                    ->update([
                        'status' => 'dikerjakan',
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('pengerjaan-pesanan.show', $penugasanId)
            ->with('success', 'Pengerjaan pesanan dimulai. Silakan perbarui progres secara berkala.');
    }

    public function storeProgres(Request $request, int $penugasanId): RedirectResponse
    {
        $penugasan = $this->findAuthorizedPenugasan($penugasanId);
        $pengerjaan = Pengerjaan::where('penugasan_id', $penugasanId)->first();

        if (! $pengerjaan) {
            return back()->with('error', 'Silakan mulai pengerjaan terlebih dahulu.');
        }

        $validated = $request->validate([
            'persentase' => ['required', 'integer', 'min:0', 'max:100'],
            'status_pengerjaan' => ['required', 'in:dikerjakan,menunggu_revisi,selesai'],
            'keterangan' => ['required', 'string', 'max:1000'],
        ], [
            'persentase.required' => 'Persentase progres wajib diisi.',
            'persentase.min' => 'Persentase minimal 0%.',
            'persentase.max' => 'Persentase maksimal 100%.',
            'keterangan.required' => 'Keterangan progres wajib diisi.',
        ]);

        $statusBaru = (int) $validated['persentase'] === 100 ? 'selesai' : $validated['status_pengerjaan'];
        $persentaseBaru = $statusBaru === 'selesai' ? 100 : (int) $validated['persentase'];

        DB::transaction(function () use ($pengerjaan, $persentaseBaru, $statusBaru, $validated) {
            ProgresPengerjaan::create([
                'pengerjaan_id' => $pengerjaan->id,
                'persentase' => $persentaseBaru,
                'keterangan' => $validated['keterangan'],
                'tanggal_progres' => now(),
            ]);

            $pengerjaan->update([
                'status_pengerjaan' => $statusBaru,
                'tanggal_selesai' => $statusBaru === 'selesai' ? ($pengerjaan->tanggal_selesai ?? now()) : null,
            ]);
        });

        return redirect()
            ->route('pengerjaan-pesanan.show', $penugasan->id)
            ->with('success', 'Progres pengerjaan berhasil diperbarui.');
    }

    private function findAuthorizedPenugasan(int $penugasanId): object
    {
        abort_unless(Schema::hasTable('penugasan'), 404);

        $penugasan = DB::table('penugasan')
            ->leftJoin('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
            ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
            ->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'paket_layanan.kategori_layanan_id')
            ->where('penugasan.id', $penugasanId)
            ->select(
                'penugasan.*',
                'pemesanan.brief',
                'pemesanan.deadline',
                'paket_layanan.nama_paket',
                'kategori_layanan.nama_kategori'
            )
            ->first();

        abort_if(! $penugasan, 404);

        if ((int) $penugasan->eksekutor_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pengerjaan ini.');
        }

        if (! in_array($penugasan->status_penugasan, ['diterima', 'aktif', 'selesai'], true)) {
            abort(422, 'Penugasan harus diterima terlebih dahulu pada menu Penerimaan Pesanan (T3).');
        }

        return $penugasan;
    }
}
