<?php

namespace Database\Seeders;

use App\Models\AddonLayanan;
use App\Models\KategoriLayanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AddonLayananSeeder extends Seeder
{
    public function run(): void
    {
        $hasKategoriTable = Schema::hasTable('kategori_layanan');
        $hasKategoriCol = Schema::hasColumn('addon_layanan', 'kategori_layanan_id');

        $video = $hasKategoriTable ? KategoriLayanan::where('nama_kategori', 'Video Editing')->first() : null;
        $desain = $hasKategoriTable ? KategoriLayanan::where('nama_kategori', 'Desain Grafis')->first() : null;

        AddonLayanan::where('nama_addon', 'File Mentahan / Source File (PSD / AI / Premiere)')
            ->whereNotIn('id', function ($q) {
                if (Schema::hasTable('pemesanan_addon')) {
                    $q->select('addon_layanan_id')->from('pemesanan_addon');
                } else {
                    $q->selectRaw('0');
                }
            })
            ->delete();

        $items = [
            // Berlaku untuk semua kategori
            [
                'kategori_layanan_id' => null,
                'nama_addon' => 'Pengerjaan Ekspres 24 Jam',
                'deskripsi' => 'Prioritas pengerjaan ekstra cepat selesai dalam waktu 24 jam.',
                'harga' => 75000,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => null,
                'nama_addon' => 'Tambahan Kuota Revisi (2x)',
                'deskripsi' => 'Tambahan 2 kali kuota revisi di luar jatah revisi paket utama.',
                'harga' => 40000,
                'status' => 'aktif',
            ],

            // Khusus Video Editing
            [
                'kategori_layanan_id' => $video?->id,
                'nama_addon' => 'Tambah Subtitle Bahasa Inggris',
                'deskripsi' => 'Penambahan teks subtitle terjemahan Bahasa Inggris pada hasil video.',
                'harga' => 50000,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $video?->id,
                'nama_addon' => 'Voice Over / Dubbing',
                'deskripsi' => 'Pengisian suara narasi profesional untuk video promosi atau konten.',
                'harga' => 120000,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $video?->id,
                'nama_addon' => 'Source File Project Video (Premiere / After Effects)',
                'deskripsi' => 'Mendapatkan file project timeline video asli beserta asetnya.',
                'harga' => 100000,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $video?->id,
                'nama_addon' => 'Color Grading Cinematic',
                'deskripsi' => 'Penyesuaian tone warna profesional bergaya film/cinematic.',
                'harga' => 85000,
                'status' => 'aktif',
            ],

            // Khusus Desain Grafis
            [
                'kategori_layanan_id' => $desain?->id,
                'nama_addon' => 'Source File Desain (PSD / AI / EPS)',
                'deskripsi' => 'Mendapatkan file mentahan vektor/layer desain yang dapat diedit kembali.',
                'harga' => 100000,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $desain?->id,
                'nama_addon' => 'Mockup 3D Presentasi Brand',
                'deskripsi' => 'Visualisasi desain pada mockup produk/media nyata siap presentasi.',
                'harga' => 60000,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $desain?->id,
                'nama_addon' => 'File Siap Cetak Resolusi Tinggi (CMYK)',
                'deskripsi' => 'Penyesuaian format warna CMYK dan garis potong (bleed) siap naik cetak.',
                'harga' => 45000,
                'status' => 'aktif',
            ],
        ];

        foreach ($items as $item) {
            if (! $hasKategoriCol) {
                unset($item['kategori_layanan_id']);
            }

            AddonLayanan::updateOrCreate(
                ['nama_addon' => $item['nama_addon']],
                $item
            );
        }
    }
}
