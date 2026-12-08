<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $kategoris = Schema::hasTable('kategori_layanan')
            ? DB::table('kategori_layanan')
                ->where('status', 'aktif')
                ->orderBy('id')
                ->get()
            : collect();

        $paket = collect();
        if (Schema::hasTable('paket_layanan')) {
            $query = DB::table('paket_layanan')->where('paket_layanan.status', 'aktif');
            if (Schema::hasTable('kategori_layanan')) {
                $query->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'paket_layanan.kategori_layanan_id')
                    ->select('paket_layanan.*', 'kategori_layanan.nama_kategori');
            } else {
                $query->select('paket_layanan.*')->addSelect(DB::raw('NULL as nama_kategori'));
            }

            $paket = $query->orderBy('paket_layanan.id')->get();
        }

        $addons = collect();
        if (Schema::hasTable('addon_layanan')) {
            $addonQuery = DB::table('addon_layanan')->where('addon_layanan.status', 'aktif');
            if (Schema::hasTable('kategori_layanan') && Schema::hasColumn('addon_layanan', 'kategori_layanan_id')) {
                $addonQuery->leftJoin('kategori_layanan', 'kategori_layanan.id', '=', 'addon_layanan.kategori_layanan_id')
                    ->select('addon_layanan.*', 'kategori_layanan.nama_kategori');
            } else {
                $addonQuery->select('addon_layanan.*')->addSelect(DB::raw('NULL as kategori_layanan_id, NULL as nama_kategori'));
            }

            $addons = $addonQuery->orderByRaw('addon_layanan.kategori_layanan_id IS NULL DESC')->orderBy('addon_layanan.nama_addon')->get();
        }

        return view('home', compact('kategoris', 'paket', 'addons'));
    }
}
