@extends('layouts.app')

@section('title', 'Pengunggahan Hasil Pekerjaan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main space-y-6">
    <div>
        <p class="text-sm text-pink-500 font-semibold">TRANSAKSI T5 · EKSEKUTOR</p>
        <h1 class="text-2xl md:text-3xl font-bold text-[#172554] mt-1">Pengunggahan Hasil Pekerjaan</h1>
        <p class="mt-1 text-slate-600">Unggah file draft, revisi, atau hasil akhir agar dapat diunduh oleh pelanggan.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 divide-y divide-slate-100">
        @forelse ($daftarPengerjaan as $item)
            <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1 text-sm">
                    <div class="font-bold text-slate-900">
                        Pengerjaan #{{ $item->id }} · {{ $item->nama_paket ?? 'Pesanan #' . $item->pemesanan_id }}
                    </div>
                    <div class="text-slate-500 text-xs">
                        Status Pengerjaan: <strong>{{ str($item->status_pengerjaan)->replace('_', ' ')->title() }}</strong>
                        · File Terunggah: <strong>{{ $item->jumlah_file ?? 0 }} versi</strong>
                    </div>
                </div>
                <a href="{{ route('hasil-pekerjaan.show', $item->id) }}"
                   class="rounded-lg bg-indigo-600 text-white text-sm font-semibold px-4 py-2 text-center hover:bg-indigo-700">
                    Kelola & Unggah File
                </a>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-500">
                Belum ada pengerjaan yang aktif. Mulai pengerjaan terlebih dahulu pada menu <a href="{{ route('pengerjaan-pesanan.index') }}" class="text-indigo-600 font-semibold hover:underline">Pengerjaan Pesanan (T4)</a>.
            </p>
        @endforelse
    </div>
    </section>
</div>
@endsection
