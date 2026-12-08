@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-indigo-600 to-violet-600 text-white">
    <div class="max-w-6xl mx-auto px-4 py-20 md:py-28 text-center">
        <h1 class="text-4xl md:text-5xl font-bold leading-tight">
            Jasa Video Editing & Desain Grafis<br class="hidden md:block"> yang Praktis dan Terorganisir
        </h1>
        <p class="mt-5 text-indigo-100 max-w-2xl mx-auto">
            VISORA menghubungkan Anda dengan tenaga kreatif profesional untuk kebutuhan video dan desain, dari konten media sosial sampai identitas brand.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="#paket" class="rounded-lg bg-white text-indigo-700 font-semibold px-6 py-3 hover:bg-indigo-50">Lihat Paket</a>
            <a href="{{ route('register') }}" class="rounded-lg border border-white/60 font-semibold px-6 py-3 hover:bg-white/10">Daftar Sekarang</a>
        </div>
    </div>
</section>

{{-- Fokus layanan --}}
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-2xl md:text-3xl font-bold text-center">Fokus Layanan Kami</h2>
    <div class="mt-10 grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="text-xl font-semibold text-indigo-600">Video Editing</h3>
            <ul class="mt-4 space-y-2 text-slate-600 list-disc list-inside">
                <li>Video promosi produk atau bisnis</li>
                <li>Konten media sosial (Reels dan TikTok)</li>
                <li>Video YouTube (vlog dan edukasi)</li>
                <li>Video cinematic untuk dokumentasi acara</li>
            </ul>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="text-xl font-semibold text-indigo-600">Desain Grafis</h3>
            <ul class="mt-4 space-y-2 text-slate-600 list-disc list-inside">
                <li>Logo dan identitas visual brand</li>
                <li>Poster dan flyer promosi</li>
                <li>Konten media sosial (Feed dan Story)</li>
                <li>Banner dan brosur promosi</li>
            </ul>
        </div>
    </div>
</section>

{{-- Alur pemesanan --}}
<section class="bg-white border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="text-2xl md:text-3xl font-bold text-center">Alur Pemesanan</h2>
        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['1', 'Daftar & Login', 'Buat akun atau masuk ke website.'],
                ['2', 'Pilih Paket', 'Pilih paket, isi brief, dan tentukan deadline.'],
                ['3', 'Dikerjakan', 'Admin menugaskan eksekutor untuk mengerjakan pesanan.'],
                ['4', 'Terima Hasil', 'Hasil akhir diunggah dan bisa Anda lihat.'],
            ] as [$no, $judul, $isi])
                <div class="text-center">
                    <div class="mx-auto h-12 w-12 rounded-full bg-indigo-100 text-indigo-600 font-bold flex items-center justify-center">{{ $no }}</div>
                    <h3 class="mt-4 font-semibold">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Paket (DUMMY, nanti diganti query PaketLayanan) --}}
<section id="paket" class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-2xl md:text-3xl font-bold text-center">Paket Layanan</h2>
    <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ([
            ['Video Reels / TikTok', 'Video Editing', 150000, '3 hari'],
            ['Video Promosi Produk', 'Video Editing', 350000, '5 hari'],
            ['Video YouTube', 'Video Editing', 500000, '7 hari'],
            ['Desain Logo', 'Desain Grafis', 250000, '4 hari'],
            ['Poster / Flyer', 'Desain Grafis', 100000, '2 hari'],
            ['Konten Feed & Story', 'Desain Grafis', 120000, '3 hari'],
        ] as [$nama, $kategori, $harga, $durasi])
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col">
                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 rounded-full px-3 py-1 self-start">{{ $kategori }}</span>
                <h3 class="mt-3 text-lg font-semibold">{{ $nama }}</h3>
                <p class="mt-1 text-sm text-slate-500">Estimasi {{ $durasi }}</p>
                <p class="mt-4 text-2xl font-bold">Rp {{ number_format($harga, 0, ',', '.') }}</p>
                <a href="#" class="mt-5 rounded-lg bg-indigo-600 text-white text-center font-medium py-2 hover:bg-indigo-700">Pesan</a>
            </div>
        @endforeach
    </div>
</section>

@endsection
