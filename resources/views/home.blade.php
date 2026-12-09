@extends('layouts.app')

@section('title', $catalogOnly ? 'Katalog Layanan' : 'Beranda')

@section('content')

@unless ($catalogOnly)
<style>
    @keyframes visora-text-shine {
        from { background-position: 100% 0; }
        to { background-position: 0 0; }
    }

    .visora-title-light {
        display: inline-block;
        line-height: 1.32;
        padding-top: 0.08em;
        padding-bottom: 0.18em;
        color: #fff;
        background-image: linear-gradient(
            105deg,
            #fff 0%,
            #fff 34%,
            #f9a8d4 43%,
            #ff4fa3 48%,
            #fff 52%,
            #ff4fa3 56%,
            #f9a8d4 62%,
            #fff 72%,
            #fff 100%
        );
        background-size: 250% 100%;
        background-position: 100% 0;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: visora-text-shine 2.4s ease-in-out infinite alternate;
        filter: drop-shadow(0 0 12px rgba(249, 168, 212, .42));
    }

    @media (prefers-reduced-motion: reduce) {
        .visora-title-light { animation: none; }
    }
</style>
{{-- Hero --}}
<section class="bg-[#172554] text-white" style="min-height: calc(100vh - 4rem); width: 100%; display: flex; align-items: center; justify-content: center; background-image: linear-gradient(rgba(23, 37, 84, .68), rgba(23, 37, 84, .74)), url('{{ asset('images/bg-camera.jpg') }}'); background-position: center; background-size: cover;">
    <div class="w-full max-w-6xl mx-auto px-4 py-20 md:py-28 text-center">
        <h1 class="visora-title-light text-4xl md:text-5xl font-bold">
            Jasa Video Editing & Desain Grafis<br class="hidden md:block"> yang Praktis dan Terorganisir
        </h1>
        <p class="mt-5 text-pink-100 max-w-2xl mx-auto">
            VISORA menghubungkan Anda dengan tenaga kreatif profesional untuk kebutuhan video dan desain, dari konten media sosial sampai identitas brand.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('katalog-layanan') }}" class="rounded-lg bg-white text-[#172554] font-semibold px-6 py-3 hover:bg-pink-50">Mulai Pilih Layanan</a>
            @guest
                <a href="{{ route('register') }}" class="rounded-lg border border-white/60 font-semibold px-6 py-3 hover:bg-white/10">Daftar Sekarang</a>
            @endguest
        </div>
    </div>
</section>
@endunless

{{-- Fokus layanan --}}
@unless ($catalogOnly)
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="text-2xl md:text-3xl font-bold text-center">Fokus Layanan Kami</h2>
    <div class="mt-10 grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="text-xl font-semibold text-[#172554]">Video Editing</h3>
            <ul class="mt-4 space-y-2 text-slate-600 list-disc list-inside">
                <li>Video promosi produk atau bisnis</li>
                <li>Konten media sosial (Reels dan TikTok)</li>
                <li>Video YouTube (vlog dan edukasi)</li>
                <li>Video cinematic untuk dokumentasi acara</li>
            </ul>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="text-xl font-semibold text-[#172554]">Desain Grafis</h3>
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
                ['1', 'Pilih Kategori', 'Pilih kategori Video Editing atau Desain Grafis.'],
                ['2', 'Pilih Paket', 'Pilih paket layanan yang sesuai dengan kategori pilihan.'],
                ['3', 'Pilih Add-on', 'Tambahkan layanan ekstra opsional sesuai kategori.'],
                ['4', 'Kirim Brief', 'Isi brief & deadline, lalu pantau hasil pengerjaan.'],
            ] as [$no, $judul, $isi])
                <div class="text-center">
                    <div class="mx-auto h-12 w-12 rounded-full bg-pink-100 text-pink-600 font-bold flex items-center justify-center">{{ $no }}</div>
                    <h3 class="mt-4 font-semibold">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endunless

{{-- Pemesanan Bertahap (khusus halaman /katalog-layanan) --}}
@if ($catalogOnly)

<div class="dashboard-shell">
    <div>
        @include('partials.dashboard-sidebar')
    </div>

    <section class="dashboard-main">

    <section id="paket" class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center max-w-2xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-[#172554] bg-pink-50 px-3 py-1 rounded-full">Pemesanan Layanan</span>
        <h2 class="mt-3 text-2xl md:text-3xl font-bold">Pilih Layanan Sesuai Kebutuhan Anda</h2>
        <p class="mt-2 text-slate-600 text-sm md:text-base">
            Ikuti langkah berurutan di bawah ini: pilih kategori terlebih dahulu, lalu pilih paket dan add-on yang sesuai.
        </p>
    </div>

    @if ($kategoris->isEmpty() || $paket->isEmpty())
        <div class="mt-10 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">
            Kategori atau paket layanan aktif belum tersedia. Silakan hubungi admin untuk informasi layanan.
        </div>
    @else
        <form id="visora-order-form" method="POST" action="{{ route('pemesanan.store') }}" class="mt-10 space-y-12">
            @csrf
            <input type="hidden" name="paket_layanan_id" id="selected-paket-input" value="{{ old('paket_layanan_id') }}">

            {{-- LANGKAH 1: PILIH KATEGORI --}}
            <div id="step-kategori" class="space-y-5">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-8 rounded-full bg-[#172554] text-white text-sm font-bold flex items-center justify-center">1</span>
                    <div>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900">Pilih Kategori Layanan</h3>
                        <p class="text-sm text-slate-500">Pilih jenis jasa kreatif yang Anda butuhkan.</p>
                    </div>
                </div>

                <div class="mx-auto grid max-w-5xl gap-4 md:grid-cols-2">
                    @foreach ($kategoris as $kat)
                        @php
                            $katPosterUrl = null;
                            if (!empty($kat->foto)) {
                                $katPosterUrl = str_starts_with($kat->foto, 'images/')
                                    ? asset($kat->foto)
                                    : route('kategori-layanan.photo', $kat->id);
                            } elseif (mb_strtolower(trim($kat->nama_kategori)) === 'video editing') {
                                $katPosterUrl = asset('images/poster-visora-video-editing.png');
                            } elseif (mb_strtolower(trim($kat->nama_kategori)) === 'desain grafis') {
                                $katPosterUrl = asset('images/poster-visora-desain-grafis.png');
                            }
                        @endphp
                        <button type="button"
                                data-kategori-card="{{ $kat->id }}"
                                data-kategori-nama="{{ $kat->nama_kategori }}"
                                class="kategori-btn text-left bg-white rounded-2xl border-2 border-slate-200 p-5 transition hover:border-pink-300 focus:outline-none">
                            @if ($katPosterUrl)
                                <img src="{{ $katPosterUrl }}"
                                     alt="Poster layanan {{ $kat->nama_kategori }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="mx-auto mb-5 block h-auto w-full max-w-56 rounded-xl border border-slate-200 object-contain">
                            @endif
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-semibold text-[#172554] bg-pink-50 rounded-full px-3 py-1">Kategori #{{ $loop->iteration }}</span>
                                <span class="kategori-check hidden text-xs font-semibold text-white bg-pink-600 rounded-full px-3 py-1">Dipilih</span>
                            </div>
                            <h4 class="mt-3 text-xl font-bold text-slate-900">{{ $kat->nama_kategori }}</h4>
                            @if ($kat->deskripsi)
                                <p class="mt-2 text-sm text-slate-600">{{ $kat->deskripsi }}</p>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- LANGKAH 2: PILIH PAKET LAYANAN --}}
            <div id="step-paket" class="space-y-5 hidden">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-8 rounded-full bg-[#172554] text-white text-sm font-bold flex items-center justify-center">2</span>
                    <div>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900">
                            Pilih Paket <span id="label-kategori-paket" class="text-pink-600"></span>
                        </h3>
                        <p class="text-sm text-slate-500">Paket di bawah ini menyesuaikan dengan kategori yang Anda pilih.</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-2 gap-5" id="paket-grid">
                    @foreach ($paket as $item)
                        <button type="button"
                                data-paket-card="{{ $item->id }}"
                                data-paket-kategori="{{ $item->kategori_layanan_id }}"
                                data-paket-nama="{{ $item->nama_paket }}"
                                data-paket-harga="{{ (float) $item->harga }}"
                                data-paket-estimasi="{{ $item->estimasi_hari }}"
                                class="paket-btn hidden text-left bg-white rounded-2xl border-2 border-slate-200 p-6 flex flex-col justify-between transition hover:border-pink-300 focus:outline-none">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-[#172554] bg-pink-50 rounded-full px-3 py-1">{{ $item->nama_kategori ?: 'Layanan' }}</span>
                                    <span class="paket-check hidden text-xs font-semibold text-white bg-pink-600 rounded-full px-3 py-1">Paket Dipilih</span>
                                </div>
                                <h4 class="mt-3 text-lg font-bold text-slate-900">{{ $item->nama_paket }}</h4>
                                @if ($item->deskripsi)
                                    <p class="mt-2 text-sm text-slate-600">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs text-slate-500">Estimasi {{ $item->estimasi_hari }} hari</span>
                                <span class="text-xl font-bold text-slate-900">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
                <div id="paket-empty-msg" class="hidden rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">
                    Belum ada paket layanan aktif pada kategori ini.
                </div>
            </div>

            {{-- LANGKAH 3: PILIH ADD-ON (OPSIONAL) --}}
            <div id="step-addon" class="space-y-5 hidden">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-8 rounded-full bg-[#172554] text-white text-sm font-bold flex items-center justify-center">3</span>
                    <div>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900">
                            Pilih Add-on Tambahan <span class="text-sm font-normal text-slate-500">(Opsional)</span>
                        </h3>
                        <p class="text-sm text-slate-500">Centang layanan tambahan yang sesuai dengan kebutuhan paket <span id="label-kategori-addon" class="font-medium text-pink-600"></span> Anda.</p>
                    </div>
                </div>

                @if ($addons->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">
                        Belum ada add-on layanan aktif saat ini.
                    </div>
                @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4" id="addon-grid">
                    @foreach ($addons as $addon)
                        <label data-addon-card="{{ $addon->id }}"
                               data-addon-kategori="{{ $addon->kategori_layanan_id ?? '' }}"
                               data-addon-harga="{{ (float) $addon->harga }}"
                               data-addon-nama="{{ $addon->nama_addon }}"
                               class="addon-item hidden cursor-pointer bg-white rounded-2xl border-2 border-slate-200 p-5 flex flex-col justify-between transition hover:border-pink-300">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <span class="text-xs font-semibold rounded-full px-2.5 py-0.5 {{ $addon->kategori_layanan_id ? 'bg-pink-50 text-pink-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $addon->nama_kategori ? 'Khusus ' . $addon->nama_kategori : 'Semua Kategori' }}
                                    </span>
                                    <input type="checkbox"
                                           name="addon_ids[]"
                                           value="{{ $addon->id }}"
                                           @checked(in_array($addon->id, old('addon_ids', [])))
                                           class="addon-checkbox h-5 w-5 rounded border-slate-300 text-pink-600 focus:ring-pink-500">
                                </div>
                                <h4 class="mt-3 font-semibold text-slate-900">{{ $addon->nama_addon }}</h4>
                                @if ($addon->deskripsi)
                                    <p class="mt-1.5 text-xs text-slate-600">{{ $addon->deskripsi }}</p>
                                @endif
                            </div>
                            <p class="mt-4 text-base font-bold text-pink-600">
                                + Rp {{ number_format((float) $addon->harga, 0, ',', '.') }}
                            </p>
                        </label>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- LANGKAH 4: RINGKASAN & FORM BRIEF / DEADLINE --}}
            <div id="step-checkout" class="space-y-5 hidden">
                <div class="flex items-center gap-3">
                    <span class="h-8 w-8 rounded-full bg-[#172554] text-white text-sm font-bold flex items-center justify-center">4</span>
                    <div>
                        <h3 class="text-lg md:text-xl font-bold text-slate-900">Ringkasan & Detail Pesanan</h3>
                        <p class="text-sm text-slate-500">Periksa total biaya lalu lengkapi brief dan target selesai.</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-5 gap-6">
                    {{-- Ringkasan Biaya --}}
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 space-y-4 h-fit">
                        <h4 class="font-bold text-slate-900">Ringkasan Pilihan</h4>
                        <div class="space-y-2 text-sm divide-y divide-slate-100">
                            <div class="pt-2 flex justify-between gap-2">
                                <span class="text-slate-500">Kategori</span>
                                <span id="summary-kategori" class="font-medium text-slate-900 text-right">-</span>
                            </div>
                            <div class="pt-2 flex justify-between gap-2">
                                <span class="text-slate-500">Paket</span>
                                <span id="summary-paket" class="font-medium text-slate-900 text-right">-</span>
                            </div>
                            <div class="pt-2 flex justify-between gap-2">
                                <span class="text-slate-500">Harga Paket</span>
                                <span id="summary-harga-paket" class="font-medium text-slate-900">Rp 0</span>
                            </div>
                            <div class="pt-2">
                                <div class="flex justify-between gap-2">
                                    <span class="text-slate-500">Add-on (<span id="summary-addon-count">0</span>)</span>
                                    <span id="summary-harga-addon" class="font-medium text-pink-600">+ Rp 0</span>
                                </div>
                                <ul id="summary-addon-list" class="mt-1.5 text-xs text-slate-500 space-y-1"></ul>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                            <span class="font-semibold text-slate-900">Total Estimasi</span>
                            <span id="summary-total" class="text-2xl font-extrabold text-pink-600">Rp 0</span>
                        </div>
                    </div>

                    {{-- Form Brief & Deadline / Status Role --}}
                    <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-6">
                        @auth
                            @if (auth()->user()->role === 'user')
                                <div class="space-y-4">
                                    <div>
                                        <label for="deadline" class="block text-sm font-medium text-slate-700">Target Selesai (Deadline) <span class="text-red-500">*</span></label>
                                        <input id="deadline" type="date" name="deadline"
                                               min="{{ now()->toDateString() }}"
                                               value="{{ old('deadline') }}"
                                               required
                                               class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                    </div>
                                    <div>
                                        <label for="brief" class="block text-sm font-medium text-slate-700">Brief / Instruksi Pesanan <span class="text-red-500">*</span></label>
                                        <textarea id="brief" name="brief" rows="4" required maxlength="10000"
                                                  placeholder="Jelaskan konsep, referensi gaya visual, ukuran, teks, atau link materi mentah..."
                                                  class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">{{ old('brief') }}</textarea>
                                    </div>
                                    <button type="submit"
                                            class="w-full rounded-lg bg-[#172554] text-white font-semibold py-3 hover:bg-[#26376c] transition">
                                        Buat Pesanan Sekarang
                                    </button>
                                </div>
                            @else
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center space-y-2">
                                    <p class="font-semibold text-slate-800">Mode Katalog Layanan ({{ ucfirst(auth()->user()->role) }})</p>
                                    <p class="text-sm text-slate-600">
                                        Anda sedang masuk sebagai <strong>{{ ucfirst(auth()->user()->role) }}</strong>. Untuk membuat pesanan baru, silakan masuk menggunakan akun Pelanggan (<strong>User</strong>).
                                    </p>
                                </div>
                            @endif
                        @else
                            <div class="rounded-xl bg-pink-50/60 border border-pink-100 p-6 text-center space-y-4">
                                <div>
                                    <h4 class="font-bold text-slate-900 text-lg">Siap Memesan Paket Ini?</h4>
                                    <p class="mt-1 text-sm text-slate-600">Silakan masuk atau buat akun pelanggan terlebih dahulu untuk mengisi brief dan mengirim pesanan.</p>
                                </div>
                                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                    <a href="{{ route('login') }}" class="rounded-lg bg-[#172554] text-white font-semibold px-5 py-2.5 text-sm hover:bg-[#26376c]">Login Pelanggan</a>
                                    <a href="{{ route('register') }}" class="rounded-lg border border-pink-300 bg-white text-pink-700 font-semibold px-5 py-2.5 text-sm hover:bg-pink-50">Daftar Akun Baru</a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </form>
    @endif
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('visora-order-form');
    if (!form) return;

    const kategoriBtns = Array.from(document.querySelectorAll('[data-kategori-card]'));
    const paketBtns = Array.from(document.querySelectorAll('[data-paket-card]'));
    const addonCards = Array.from(document.querySelectorAll('[data-addon-card]'));
    const selectedPaketInput = document.getElementById('selected-paket-input');

    const stepPaket = document.getElementById('step-paket');
    const stepAddon = document.getElementById('step-addon');
    const stepCheckout = document.getElementById('step-checkout');

    const labelKategoriPaket = document.getElementById('label-kategori-paket');
    const labelKategoriAddon = document.getElementById('label-kategori-addon');

    const summaryKategori = document.getElementById('summary-kategori');
    const summaryPaket = document.getElementById('summary-paket');
    const summaryHargaPaket = document.getElementById('summary-harga-paket');
    const summaryAddonCount = document.getElementById('summary-addon-count');
    const summaryHargaAddon = document.getElementById('summary-harga-addon');
    const summaryAddonList = document.getElementById('summary-addon-list');
    const summaryTotal = document.getElementById('summary-total');

    let activeKategoriId = null;
    let activeKategoriNama = '';
    let activePaketBtn = null;

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function updateSummary() {
        const hargaPaket = activePaketBtn ? parseFloat(activePaketBtn.dataset.paketHarga || '0') : 0;
        let hargaAddon = 0;
        const chosenNames = [];

        addonCards.forEach(function (card) {
            const cb = card.querySelector('.addon-checkbox');
            const isVisible = !card.classList.contains('hidden');
            if (cb && cb.checked && isVisible) {
                const h = parseFloat(card.dataset.addonHarga || '0');
                hargaAddon += h;
                chosenNames.push(card.dataset.addonNama + ' (+ ' + formatRupiah(h) + ')');
                card.classList.add('border-pink-600', 'bg-pink-50/30');
                card.classList.remove('border-slate-200');
            } else {
                card.classList.remove('border-pink-600', 'bg-pink-50/30');
                card.classList.add('border-slate-200');
            }
        });

        summaryKategori.textContent = activeKategoriNama || '-';
        summaryPaket.textContent = activePaketBtn ? activePaketBtn.dataset.paketNama : '-';
        summaryHargaPaket.textContent = formatRupiah(hargaPaket);
        summaryAddonCount.textContent = String(chosenNames.length);
        summaryHargaAddon.textContent = '+ ' + formatRupiah(hargaAddon);
        summaryAddonList.innerHTML = chosenNames.map(function (n) {
            return '<li>• ' + n + '</li>';
        }).join('');
        summaryTotal.textContent = formatRupiah(hargaPaket + hargaAddon);
    }

    function selectKategori(katId, shouldScroll) {
        activeKategoriId = String(katId);
        const btn = kategoriBtns.find(function (b) { return b.dataset.kategoriCard === activeKategoriId; });
        activeKategoriNama = btn ? btn.dataset.kategoriNama : '';

        kategoriBtns.forEach(function (b) {
            const selected = b.dataset.kategoriCard === activeKategoriId;
            b.classList.toggle('border-pink-600', selected);
            b.classList.toggle('bg-pink-50/40', selected);
            b.classList.toggle('border-slate-200', !selected);
            const badge = b.querySelector('.kategori-check');
            if (badge) badge.classList.toggle('hidden', !selected);
        });

        labelKategoriPaket.textContent = activeKategoriNama;
        labelKategoriAddon.textContent = activeKategoriNama;

        // Filter paket sesuai kategori
        let visiblePaketCount = 0;
        paketBtns.forEach(function (p) {
            const match = p.dataset.paketKategori === activeKategoriId;
            p.classList.toggle('hidden', !match);
            if (match) visiblePaketCount++;
        });
        const paketEmptyMsg = document.getElementById('paket-empty-msg');
        if (paketEmptyMsg) {
            paketEmptyMsg.classList.toggle('hidden', visiblePaketCount > 0);
        }

        // Reset paket jika tidak cocok dengan kategori baru
        if (activePaketBtn && activePaketBtn.dataset.paketKategori !== activeKategoriId) {
            activePaketBtn = null;
            selectedPaketInput.value = '';
            paketBtns.forEach(function (p) {
                p.classList.remove('border-pink-600', 'bg-pink-50/40');
                p.classList.add('border-slate-200');
                const badge = p.querySelector('.paket-check');
                if (badge) badge.classList.add('hidden');
            });
            stepAddon.classList.add('hidden');
            stepCheckout.classList.add('hidden');
        }

        // Filter add-on: tampilkan yang umum ('') atau sama dengan kategori terpilih
        addonCards.forEach(function (card) {
            const addonKat = card.dataset.addonKategori;
            const match = addonKat === '' || addonKat === activeKategoriId;
            card.classList.toggle('hidden', !match);
            if (!match) {
                const cb = card.querySelector('.addon-checkbox');
                if (cb) cb.checked = false;
            }
        });

        stepPaket.classList.remove('hidden');
        updateSummary();

        if (shouldScroll) {
            stepPaket.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function selectPaket(paketId, shouldScroll) {
        const targetId = String(paketId);
        activePaketBtn = paketBtns.find(function (p) { return p.dataset.paketCard === targetId; }) || null;
        selectedPaketInput.value = activePaketBtn ? targetId : '';

        paketBtns.forEach(function (p) {
            const selected = p.dataset.paketCard === targetId;
            p.classList.toggle('border-pink-600', selected);
            p.classList.toggle('bg-pink-50/40', selected);
            p.classList.toggle('border-slate-200', !selected);
            const badge = p.querySelector('.paket-check');
            if (badge) badge.classList.toggle('hidden', !selected);
        });

        if (activePaketBtn) {
            stepAddon.classList.remove('hidden');
            stepCheckout.classList.remove('hidden');
            updateSummary();
            if (shouldScroll) {
                stepAddon.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    kategoriBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectKategori(btn.dataset.kategoriCard, true);
        });
    });

    paketBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectPaket(btn.dataset.paketCard, true);
        });
    });

    addonCards.forEach(function (card) {
        const cb = card.querySelector('.addon-checkbox');
        if (cb) {
            cb.addEventListener('change', updateSummary);
        }
    });

    // Pulihkan pilihan jika terjadi error validasi form (old input)
    if (selectedPaketInput.value) {
        const oldPaket = paketBtns.find(function (p) { return p.dataset.paketCard === String(selectedPaketInput.value); });
        if (oldPaket) {
            selectKategori(oldPaket.dataset.paketKategori, false);
            selectPaket(oldPaket.dataset.paketCard, false);
        }
    }
});
</script>
@endif

@endsection
