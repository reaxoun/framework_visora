<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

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
        $orders = Schema::hasTable('pemesanan') ? DB::table('pemesanan') : null;

        return view('dashboard.admin', [
            'totalPesanan' => $orders?->count() ?? 0,
            'menungguPenugasan' => $orders?->where('status', 'menunggu_penugasan')->count() ?? 0,
            'pesananSelesai' => $orders?->where('status', 'selesai')->count() ?? 0,
            'jumlahAddon' => Schema::hasTable('addon_layanan') ? DB::table('addon_layanan')->count() : 0,
            'databaseReady' => Schema::hasTable('pemesanan'),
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

            if (Schema::hasTable('paket_layanan')) {
                $packageIds = $orders->pluck('paket_layanan_id')->unique();
                $packages = DB::table('paket_layanan')->whereIn('id', $packageIds)->pluck('nama_paket', 'id');
                $orders->each(fn ($order) => $order->nama_paket = $packages[$order->paket_layanan_id] ?? null);
            }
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
}
