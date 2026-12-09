<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class KategoriLayananSeeder extends Seeder
{
    public function run(): void
    {
        $hasFoto = Schema::hasColumn('kategori_layanan', 'foto');

        $items = [
            [
                'nama_kategori' => 'Video Editing',
                'deskripsi' => 'Layanan penyuntingan video promosi, konten Reels/TikTok, YouTube, dan dokumentasi cinematic.',
                'foto' => 'images/poster-visora-video-editing.png',
                'status' => 'aktif',
            ],
            [
                'nama_kategori' => 'Desain Grafis',
                'deskripsi' => 'Layanan pembuatan logo, identitas visual brand, poster/flyer, konten media sosial, dan banner.',
                'foto' => 'images/poster-visora-desain-grafis.png',
                'status' => 'aktif',
            ],
        ];

        foreach ($items as $item) {
            $existing = KategoriLayanan::where('nama_kategori', $item['nama_kategori'])->first();
            if (! $hasFoto) {
                unset($item['foto']);
            } elseif ($existing && ! empty($existing->foto)) {
                unset($item['foto']);
            }

            KategoriLayanan::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
