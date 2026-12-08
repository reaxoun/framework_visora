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

<section id="paket" class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-2xl md:text-3xl font-bold text-center">Paket Layanan</h2>
    <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($paket as $item)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col">
                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 rounded-full px-3 py-1 self-start">{{ $item->nama_kategori ?: 'Layanan' }}</span>
                <h3 class="mt-3 text-lg font-semibold">{{ $item->nama_paket }}</h3>
                @if ($item->deskripsi)
                    <p class="mt-2 text-sm text-slate-600">{{ $item->deskripsi }}</p>
                @endif
                <p class="mt-1 text-sm text-slate-500">Estimasi {{ $item->estimasi_hari }} hari</p>
                <p class="mt-4 text-2xl font-bold">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</p>
                @auth
                    @if (auth()->user()->role === 'user')
                        <form method="POST" action="{{ route('pemesanan.store') }}" class="mt-5 space-y-3">
                            @csrf
                            <input type="hidden" name="paket_layanan_id" value="{{ $item->id }}">
                            <label class="block text-sm font-medium text-slate-700" for="deadline-{{ $item->id }}">Deadline</label>
                            <input id="deadline-{{ $item->id }}" type="date" name="deadline" min="{{ now()->toDateString() }}" value="{{ old('deadline') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <label class="block text-sm font-medium text-slate-700" for="brief-{{ $item->id }}">Brief pesanan</label>
                            <textarea id="brief-{{ $item->id }}" name="brief" rows="3" required maxlength="10000" placeholder="Ceritakan kebutuhan dan detail pesanan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('brief') }}</textarea>
                            @if ($addons->isNotEmpty())
                                <fieldset class="space-y-2">
                                    <legend class="text-sm font-medium text-slate-700">Add-on (opsional)</legend>
                                    @foreach ($addons as $addon)
                                        <label class="flex items-start gap-2 text-sm text-slate-600">
                                            <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}" @checked(in_array($addon->id, old('addon_ids', []))) class="mt-1 rounded border-slate-300">
                                            <span>{{ $addon->nama_addon }} · Rp {{ number_format((float) $addon->harga, 0, ',', '.') }}</span>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @endif
                            <button type="submit" class="w-full rounded-lg bg-indigo-600 text-white text-center font-medium py-2 hover:bg-indigo-700">Buat Pesanan</button>
                        </form>
                    @else
                        <p class="mt-5 rounded-lg bg-slate-100 text-slate-600 text-center text-sm py-2">Login sebagai pelanggan untuk memesan.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="mt-5 block rounded-lg bg-indigo-600 text-white text-center font-medium py-2 hover:bg-indigo-700">Login untuk memesan</a>
                @endauth
            </div>
        @empty
            <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">
                Paket layanan aktif belum tersedia. Silakan hubungi admin untuk informasi layanan.
            </div>
        @endforelse
    </div>
</section>

@endsection
