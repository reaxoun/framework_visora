@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-5 py-10">
    <div class="mb-8">
        <p class="text-sm text-pink-500 font-semibold">ADMIN PANEL</p>
        <h1 class="text-3xl font-bold text-[#172554] mt-1">Dashboard Admin</h1>
        <p class="text-slate-500 mt-2">Ringkasan data layanan VISORA.</p>
    </div>

    @if (! $databaseReady)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Tabel pesanan belum tersedia. Impor struktur database VISORA atau jalankan migration yang sesuai untuk menampilkan ringkasan pesanan.</div>
    @endif

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ([['Total Pesanan', $totalPesanan, 'bg-blue-50'], ['Menunggu Penugasan', $menungguPenugasan, 'bg-pink-50'], ['Pesanan Selesai', $pesananSelesai, 'bg-green-50'], ['Add-on Layanan', $jumlahAddon, 'bg-violet-50']] as [$label, $nilai, $warna])
            <div class="{{ $warna }} rounded-2xl p-6 border border-slate-100">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <h2 class="text-3xl font-bold text-[#172554] mt-3">{{ $nilai }}</h2>
            </div>
        @endforeach
    </div>

    <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-bold text-[#172554] text-lg">Menu Pengelolaan</h2>
        <div class="grid sm:grid-cols-2 gap-4 mt-5">
            <a href="{{ route('addon-layanan.index') }}" class="p-5 rounded-xl border border-slate-200 hover:border-pink-300 hover:bg-pink-50">
                <h3 class="font-semibold text-[#172554]">Add-on Layanan</h3>
                <p class="text-sm text-slate-500 mt-1">Kelola layanan tambahan dan harga.</p>
            </a>
            <div class="p-5 rounded-xl border border-slate-200 bg-slate-50">
                <h3 class="font-semibold text-[#172554]">Pesanan</h3>
                <p class="text-sm text-slate-500 mt-1">Jumlah pesanan saat ini: {{ $totalPesanan }}.</p>
            </div>
        </div>
    </div>
</div>
@endsection
