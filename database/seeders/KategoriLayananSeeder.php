<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use Illuminate\Database\Seeder;

class KategoriLayananSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_kategori' => 'Video Editing',
                'deskripsi' => 'Layanan penyuntingan video promosi, konten Reels/TikTok, YouTube, dan dokumentasi cinematic.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori' => 'Desain Grafis',
                'deskripsi' => 'Layanan pembuatan logo, identitas visual brand, poster/flyer, konten media sosial, dan banner.',
                'status' => 'aktif',
            ],
        ];

        foreach ($items as $item) {
            KategoriLayanan::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
