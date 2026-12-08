<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'eksekutor' => redirect()->route('dashboard.eksekutor'),
            default => redirect()->route('dashboard.user'),
        };
    }

    public function admin(): View
    {
        $databaseReady = Schema::hasTable('pemesanan');
        $recentOrders = collect();
        $totalPesanan = $menungguPenugasan = $pesananSelesai = 0;

        if ($databaseReady) {
            $totalPesanan = DB::table('pemesanan')->count();
            $menungguPenugasan = DB::table('pemesanan')->where('status', 'menunggu_penugasan')->count();
            $pesananSelesai = DB::table('pemesanan')->where('status', 'selesai')->count();

            $recentOrders = DB::table('pemesanan')
                ->leftJoin('users', 'users.id', '=', 'pemesanan.user_id')
                ->select('pemesanan.*', 'users.name as nama_pemesan')
                ->orderByDesc('pemesanan.created_at')
                ->limit(10)
                ->get();

            $recentOrders = $this->attachPaketAndAddons($recentOrders);
        }

        return view('dashboard.admin', [
            'totalPesanan' => $totalPesanan,
            'menungguPenugasan' => $menungguPenugasan,
            'pesananSelesai' => $pesananSelesai,
            'jumlahAddon' => Schema::hasTable('addon_layanan') ? DB::table('addon_layanan')->count() : 0,
            'recentOrders' => $recentOrders,
            'databaseReady' => $databaseReady,
        ]);
    }

    public function user(): View
    {
        $orders = collect();
        $total = $diproses = $selesai = 0;
        $databaseReady = Schema::hasTable('pemesanan');

        if ($databaseReady) {
            $query = DB::table('pemesanan')->where('user_id', auth()->id());
            $total = (clone $query)->count();
            $diproses = (clone $query)->whereNotIn('status', ['selesai', 'dibatalkan'])->count();
            $selesai = (clone $query)->where('status', 'selesai')->count();
            $orders = (clone $query)->orderByDesc('created_at')->limit(10)->get();

            $orders = $this->attachPaketAndAddons($orders);
        }

        return view('dashboard.user', compact('orders', 'total', 'diproses', 'selesai', 'databaseReady'));
    }

    public function eksekutor(): View
    {
        $tugas = collect();
        $baru = $aktif = $selesai = 0;
        $ready = Schema::hasTable('penugasan');

        if ($ready) {
            $query = DB::table('penugasan')->where('eksekutor_id', auth()->id());
            $baru = (clone $query)->where('status_penugasan', 'menunggu_respon')->count();
            $aktif = (clone $query)->whereIn('status_penugasan', ['diterima', 'aktif'])->count();
            $selesai = (clone $query)->where('status_penugasan', 'selesai')->count();
            $tugas = (clone $query)->orderByDesc('tanggal_penugasan')->limit(10)->get();

            if (Schema::hasTable('pemesanan')) {
                $orders = DB::table('pemesanan')->whereIn('id', $tugas->pluck('pemesanan_id')->unique())->get()->keyBy('id');
                $packages = collect();
                if (Schema::hasTable('paket_layanan')) {
                    $packages = DB::table('paket_layanan')->whereIn('id', $orders->pluck('paket_layanan_id')->unique())->pluck('nama_paket', 'id');
                }
                $tugas->each(function ($task) use ($orders, $packages) {
                    $order = $orders->get($task->pemesanan_id);
                    $task->nama_paket = $order ? ($packages[$order->paket_layanan_id] ?? 'Paket layanan') : 'Pesanan tidak ditemukan';
                    $task->deadline = $order->deadline ?? null;
                });
            }
        }

        return view('dashboard.eksekutor', compact('tugas', 'baru', 'aktif', 'selesai', 'ready'));
    }

    private function attachPaketAndAddons($orders)
    {
        if ($orders->isEmpty()) {
            return $orders;
        }

        $packages = collect();
        if (Schema::hasTable('paket_layanan')) {
            $packageIds = $orders->pluck('paket_layanan_id')->unique();
            $packages = DB::table('paket_layanan')
                ->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'paket_layanan.kategori_layanan_id')
                ->whereIn('paket_layanan.id', $packageIds)
                ->select('paket_layanan.id', 'paket_layanan.nama_paket', 'kategori_layanan.nama_kategori')
                ->get()
                ->keyBy('id');
        }

        $addonsByOrder = collect();
        if (Schema::hasTable('pemesanan_addon') && Schema::hasTable('addon_layanan')) {
            $addonsByOrder = DB::table('pemesanan_addon')
                ->join('addon_layanan', 'addon_layanan.id', '=', 'pemesanan_addon.addon_layanan_id')
                ->whereIn('pemesanan_addon.pemesanan_id', $orders->pluck('id')->unique())
                ->select('pemesanan_addon.pemesanan_id', 'addon_layanan.nama_addon', 'pemesanan_addon.subtotal')
                ->get()
                ->groupBy('pemesanan_id');
        }

        return $orders->map(function ($order) use ($packages, $addonsByOrder) {
            $pkg = $packages->get($order->paket_layanan_id);
            $order->nama_paket = $pkg->nama_paket ?? null;
            $order->nama_kategori = $pkg->nama_kategori ?? null;
            $order->addons = $addonsByOrder->get($order->id, collect());
            $order->status_pengerjaan = null;
            $order->persentase = 0;
            $order->catatan_progres = null;
            $order->hasil_files = collect();

            if (Schema::hasTable('penugasan') && Schema::hasTable('pengerjaan')) {
                $pengerjaan = DB::table('pengerjaan')
                    ->join('penugasan', 'penugasan.id', '=', 'pengerjaan.penugasan_id')
                    ->where('penugasan.pemesanan_id', $order->id)
                    ->orderByDesc('pengerjaan.id')
                    ->select('pengerjaan.*')
                    ->first();

                if ($pengerjaan) {
                    $order->status_pengerjaan = $pengerjaan->status_pengerjaan;

                    if (Schema::hasTable('progres_pengerjaan')) {
                        $lastProg = DB::table('progres_pengerjaan')
                            ->where('pengerjaan_id', $pengerjaan->id)
                            ->orderByDesc('id')
                            ->first();
                        $order->persentase = $lastProg->persentase ?? 0;
                        $order->catatan_progres = $lastProg->keterangan ?? null;
                    }

                    if (Schema::hasTable('hasil_pekerjaan')) {
                        $order->hasil_files = DB::table('hasil_pekerjaan')
                            ->where('pengerjaan_id', $pengerjaan->id)
                            ->orderByDesc('versi')
                            ->get();
                    }
                }
            }

            return $order;
        });
    }
}
