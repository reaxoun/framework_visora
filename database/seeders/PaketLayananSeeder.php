<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use Illuminate\Database\Seeder;

class PaketLayananSeeder extends Seeder
{
    public function run(): void
    {
        $video = KategoriLayanan::firstOrCreate(
            ['nama_kategori' => 'Video Editing'],
            [
                'deskripsi' => 'Layanan penyuntingan video promosi, konten Reels/TikTok, YouTube, dan dokumentasi cinematic.',
                'status' => 'aktif',
            ]
        );

        $desain = KategoriLayanan::firstOrCreate(
            ['nama_kategori' => 'Desain Grafis'],
            [
                'deskripsi' => 'Layanan pembuatan logo, identitas visual brand, poster/flyer, konten media sosial, dan banner.',
                'status' => 'aktif',
            ]
        );

        $items = [
            [
                'kategori_layanan_id' => $video->id,
                'nama_paket' => 'Video Reels / TikTok',
                'deskripsi' => 'Editing video vertikal pendek untuk konten Instagram Reels dan TikTok.',
                'harga' => 150000,
                'estimasi_hari' => 3,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $video->id,
                'nama_paket' => 'Video Promosi Produk',
                'deskripsi' => 'Editing video promosi produk atau bisnis agar siap tayang di berbagai kanal.',
                'harga' => 350000,
                'estimasi_hari' => 5,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $video->id,
                'nama_paket' => 'Video YouTube (Vlog & Edukasi)',
                'deskripsi' => 'Editing video YouTube lengkap dengan cut rapi, transisi, dan teks pendukung.',
                'harga' => 500000,
                'estimasi_hari' => 7,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $video->id,
                'nama_paket' => 'Video Cinematic Dokumentasi',
                'deskripsi' => 'Editing video cinematic untuk dokumentasi acara atau kebutuhan personal.',
                'harga' => 650000,
                'estimasi_hari' => 7,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $desain->id,
                'nama_paket' => 'Desain Logo & Identitas Brand',
                'deskripsi' => 'Pembuatan desain logo orisinal beserta identitas visual dasar brand.',
                'harga' => 250000,
                'estimasi_hari' => 4,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $desain->id,
                'nama_paket' => 'Poster & Flyer Promosi',
                'deskripsi' => 'Desain poster atau flyer promosi siap cetak maupun publikasi digital.',
                'harga' => 100000,
                'estimasi_hari' => 2,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $desain->id,
                'nama_paket' => 'Konten Instagram Feed & Story',
                'deskripsi' => 'Desain konten media sosial seragam untuk Instagram Feed dan Story.',
                'harga' => 120000,
                'estimasi_hari' => 3,
                'status' => 'aktif',
            ],
            [
                'kategori_layanan_id' => $desain->id,
                'nama_paket' => 'Banner & Brosur Promosi',
                'deskripsi' => 'Desain banner atau brosur promosi informasi produk, layanan, atau acara.',
                'harga' => 150000,
                'estimasi_hari' => 3,
                'status' => 'aktif',
            ],
        ];

        foreach ($items as $item) {
            PaketLayanan::updateOrCreate(
                ['nama_paket' => $item['nama_paket']],
                $item
            );
        }
    }
}
