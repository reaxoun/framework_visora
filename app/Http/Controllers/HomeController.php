<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $paket = collect();

        if (Schema::hasTable('paket_layanan')) {
            $query = DB::table('paket_layanan')->where('paket_layanan.status', 'aktif');
            if (Schema::hasTable('kategori_layanan')) {
                $query->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'paket_layanan.kategori_layanan_id')
                    ->select('paket_layanan.*', 'kategori_layanan.nama_kategori');
            } else {
                $query->select('paket_layanan.*')->addSelect(DB::raw('NULL as nama_kategori'));
            }

            $paket = $query->orderBy('paket_layanan.nama_paket')->get();
        }

        $addons = Schema::hasTable('addon_layanan')
            && Schema::hasTable('pemesanan')
            && Schema::hasTable('pemesanan_addon')
            ? DB::table('addon_layanan')->where('status', 'aktif')->orderBy('nama_addon')->get()
            : collect();

        return view('home', compact('paket', 'addons'));
    }
}
