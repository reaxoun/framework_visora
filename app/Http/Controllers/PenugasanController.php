<?php

namespace App\Http\Controllers;

use App\Models\Penugasan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PenugasanController extends Controller
{
    public function index(): View
    {
        $eksekutors = User::where('role', 'eksekutor')->orderBy('name')->get();

        $pesananSiapTugaskan = collect();
        if (Schema::hasTable('pemesanan')) {
            $activeOrderIds = Schema::hasTable('penugasan')
                ? DB::table('penugasan')
                    ->whereIn('status_penugasan', ['menunggu_respon', 'diterima', 'aktif', 'selesai'])
                    ->pluck('pemesanan_id')
                : collect();

            $ordersQuery = DB::table('pemesanan')
                ->leftJoin('users', 'users.id', '=', 'pemesanan.user_id')
                ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
                ->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'paket_layanan.kategori_layanan_id')
                ->whereNotIn('pemesanan.status', ['selesai', 'dibatalkan'])
                ->select(
                    'pemesanan.*',
                    'users.name as nama_pemesan',
                    'paket_layanan.nama_paket',
                    'kategori_layanan.nama_kategori'
                )
                ->orderBy('pemesanan.deadline');

            if ($activeOrderIds->isNotEmpty()) {
                $ordersQuery->whereNotIn('pemesanan.id', $activeOrderIds);
            }

            $pesananSiapTugaskan = $ordersQuery->get();

            if ($pesananSiapTugaskan->isNotEmpty() && Schema::hasTable('pemesanan_addon') && Schema::hasTable('addon_layanan')) {
                $addonMap = DB::table('pemesanan_addon')
                    ->join('addon_layanan', 'addon_layanan.id', '=', 'pemesanan_addon.addon_layanan_id')
                    ->whereIn('pemesanan_addon.pemesanan_id', $pesananSiapTugaskan->pluck('id'))
                    ->select('pemesanan_addon.pemesanan_id', 'addon_layanan.nama_addon')
                    ->get()
                    ->groupBy('pemesanan_id');

                $pesananSiapTugaskan->each(fn ($o) => $o->addons = $addonMap->get($o->id, collect()));
            }
        }

        $daftarPenugasan = collect();
        if (Schema::hasTable('penugasan')) {
            $daftarPenugasan = DB::table('penugasan')
                ->leftJoin('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
                ->leftJoin('users as pemesan', 'pemesan.id', '=', 'pemesanan.user_id')
                ->leftJoin('users as eksekutor', 'eksekutor.id', '=', 'penugasan.eksekutor_id')
                ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
                ->leftJoin('penerimaan_pesanan', 'penerimaan_pesanan.penugasan_id', '=', 'penugasan.id')
                ->leftJoin('pengerjaan', 'pengerjaan.penugasan_id', '=', 'penugasan.id')
                ->select(
                    'penugasan.*',
                    'pemesanan.deadline',
                    'pemesanan.total_harga',
                    'pemesan.name as nama_pemesan',
                    'eksekutor.name as nama_eksekutor',
                    'paket_layanan.nama_paket',
                    'penerimaan_pesanan.status_penerimaan',
                    'penerimaan_pesanan.alasan as alasan_respon',
                    'pengerjaan.id as pengerjaan_id',
                    'pengerjaan.status_pengerjaan'
                )
                ->orderByDesc('penugasan.id')
                ->get();

            if ($daftarPenugasan->isNotEmpty() && Schema::hasTable('progres_pengerjaan')) {
                $pengerjaanIds = $daftarPenugasan->pluck('pengerjaan_id')->filter()->unique();
                $progresMap = DB::table('progres_pengerjaan')
                    ->whereIn('pengerjaan_id', $pengerjaanIds)
                    ->orderByDesc('id')
                    ->get()
                    ->groupBy('pengerjaan_id')
                    ->map(fn ($rows) => $rows->first()->persentase);

                $hasilCountMap = Schema::hasTable('hasil_pekerjaan')
                    ? DB::table('hasil_pekerjaan')
                        ->whereIn('pengerjaan_id', $pengerjaanIds)
                        ->select('pengerjaan_id', DB::raw('COUNT(*) as total'))
                        ->groupBy('pengerjaan_id')
                        ->pluck('total', 'pengerjaan_id')
                    : collect();

                $daftarPenugasan->each(function ($row) use ($progresMap, $hasilCountMap) {
                    $row->persentase = $row->pengerjaan_id ? ($progresMap->get($row->pengerjaan_id) ?? 0) : 0;
                    $row->jumlah_hasil = $row->pengerjaan_id ? ($hasilCountMap->get($row->pengerjaan_id) ?? 0) : 0;
                });
            }
        }

        return view('penugasan.index', compact('eksekutors', 'pesananSiapTugaskan', 'daftarPenugasan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pemesanan_id' => ['required', 'integer', 'exists:pemesanan,id'],
            'eksekutor_id' => ['required', 'integer', 'exists:users,id'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'pemesanan_id.required' => 'Pesanan wajib dipilih.',
            'eksekutor_id.required' => 'Eksekutor wajib dipilih.',
        ]);

        $eksekutor = User::where('id', $validated['eksekutor_id'])->where('role', 'eksekutor')->first();
        if (! $eksekutor) {
            return back()->with('error', 'Pengguna yang dipilih bukan eksekutor.');
        }

        $sudahAktif = Penugasan::where('pemesanan_id', $validated['pemesanan_id'])
            ->whereIn('status_penugasan', ['menunggu_respon', 'diterima', 'aktif', 'selesai'])
            ->exists();

        if ($sudahAktif) {
            return back()->with('error', 'Pesanan ini sudah memiliki penugasan aktif.');
        }

        DB::transaction(function () use ($validated) {
            Penugasan::create([
                'pemesanan_id' => $validated['pemesanan_id'],
                'admin_id' => auth()->id(),
                'eksekutor_id' => $validated['eksekutor_id'],
                'tanggal_penugasan' => now(),
                'status_penugasan' => 'menunggu_respon',
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);

            DB::table('pemesanan')
                ->where('id', $validated['pemesanan_id'])
                ->update([
                    'status' => 'dalam_penugasan',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('penugasan.index')
            ->with('success', 'Pesanan berhasil ditugaskan kepada eksekutor dan menunggu konfirmasi.');
    }

    public function show(int $penugasanId): View
    {
        $penugasan = DB::table('penugasan')
            ->leftJoin('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
            ->leftJoin('users as pemesan', 'pemesan.id', '=', 'pemesanan.user_id')
            ->leftJoin('users as admin', 'admin.id', '=', 'penugasan.admin_id')
            ->leftJoin('users as eksekutor', 'eksekutor.id', '=', 'penugasan.eksekutor_id')
            ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
            ->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'paket_layanan.kategori_layanan_id')
            ->where('penugasan.id', $penugasanId)
            ->select(
                'penugasan.*',
                'pemesanan.brief',
                'pemesanan.deadline',
                'pemesanan.total_harga',
                'pemesanan.status as status_pemesanan',
                'pemesan.name as nama_pemesan',
                'admin.name as nama_admin',
                'eksekutor.name as nama_eksekutor',
                'paket_layanan.nama_paket',
                'kategori_layanan.nama_kategori'
            )
            ->first();

        abort_if(! $penugasan, 404);

        $addons = Schema::hasTable('pemesanan_addon') && Schema::hasTable('addon_layanan')
            ? DB::table('pemesanan_addon')
                ->join('addon_layanan', 'addon_layanan.id', '=', 'pemesanan_addon.addon_layanan_id')
                ->where('pemesanan_addon.pemesanan_id', $penugasan->pemesanan_id)
                ->select('addon_layanan.nama_addon', 'pemesanan_addon.subtotal')
                ->get()
            : collect();

        $penerimaan = Schema::hasTable('penerimaan_pesanan')
            ? DB::table('penerimaan_pesanan')->where('penugasan_id', $penugasanId)->first()
            : null;

        $pengerjaan = Schema::hasTable('pengerjaan')
            ? DB::table('pengerjaan')->where('penugasan_id', $penugasanId)->first()
            : null;

        $progresList = $pengerjaan && Schema::hasTable('progres_pengerjaan')
            ? DB::table('progres_pengerjaan')->where('pengerjaan_id', $pengerjaan->id)->orderByDesc('id')->get()
            : collect();

        $hasilList = $pengerjaan && Schema::hasTable('hasil_pekerjaan')
            ? DB::table('hasil_pekerjaan')->where('pengerjaan_id', $pengerjaan->id)->orderByDesc('versi')->get()
            : collect();

        return view('penugasan.show', compact('penugasan', 'addons', 'penerimaan', 'pengerjaan', 'progresList', 'hasilList'));
    }
}
