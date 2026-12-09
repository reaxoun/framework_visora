@extends('layouts.app')

@section('title', 'Dashboard Eksekutor')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main">
    <div class="mb-8">
        <p class="text-sm text-pink-500 font-semibold">EXECUTOR AREA</p>
        <h1 class="text-3xl font-bold text-[#172554] mt-1">Dashboard Eksekutor</h1>
        <p class="text-slate-500 mt-2">Ringkasan penugasan untuk akun Anda.</p>
    </div>
    @if (! $ready)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Tabel penugasan belum tersedia. Impor struktur database VISORA untuk menampilkan tugas.</div>
    @endif
    <div class="grid sm:grid-cols-3 gap-5">
        @foreach ([['Tugas Baru', $baru, 'bg-pink-50'], ['Sedang Dikerjakan', $aktif, 'bg-blue-50'], ['Tugas Selesai', $selesai, 'bg-green-50']] as [$label, $nilai, $warna])
            <div class="{{ $warna }} rounded-2xl p-6 border border-slate-100"><p class="text-sm text-slate-500">{{ $label }}</p><h2 class="text-3xl font-bold text-[#172554] mt-3">{{ $nilai }}</h2></div>
        @endforeach
    </div>
    <div class="mt-8 grid sm:grid-cols-3 gap-4">
        <a href="{{ route('penerimaan-pesanan.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-pink-300 hover:bg-pink-50">
            <span class="text-xs font-bold text-pink-500">TRANSAKSI T3</span>
            <h3 class="font-bold text-[#172554] mt-1">Penerimaan Pesanan</h3>
            <p class="text-xs text-slate-500 mt-1">Terima atau tolak tugas baru dari Admin.</p>
        </a>
        <a href="{{ route('pengerjaan-pesanan.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-pink-300 hover:bg-pink-50">
            <span class="text-xs font-bold text-indigo-600">TRANSAKSI T4</span>
            <h3 class="font-bold text-[#172554] mt-1">Pengerjaan & Progres</h3>
            <p class="text-xs text-slate-500 mt-1">Mulai kerjakan pesanan & perbarui persentase progres.</p>
        </a>
        <a href="{{ route('hasil-pekerjaan.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-pink-300 hover:bg-pink-50">
            <span class="text-xs font-bold text-green-600">TRANSAKSI T5</span>
            <h3 class="font-bold text-[#172554] mt-1">Unggah Hasil Pekerjaan</h3>
            <p class="text-xs text-slate-500 mt-1">Kirim file draft, revisi, atau hasil akhir ke pelanggan.</p>
        </a>
    </div>

    <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-lg font-bold text-[#172554]">Tugas Saya</h2><a href="{{ route('penerimaan-pesanan.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">Buka daftar penerimaan</a></div>
        <div class="mt-5 divide-y divide-slate-100">
            @forelse ($tugas as $task)
                <div class="py-4 flex flex-wrap items-center justify-between gap-3">
                    <div><h3 class="font-semibold text-[#172554]">{{ $task->nama_paket ?? 'Pesanan #' . $task->pemesanan_id }}</h3><p class="text-sm text-slate-500 mt-1">Pesanan #{{ $task->pemesanan_id }} @if ($task->deadline) · Deadline {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }} @endif</p></div>
                    <span class="rounded-full bg-slate-100 text-slate-700 px-3 py-1 text-xs">{{ str($task->status_penugasan)->replace('_', ' ')->title() }}</span>
                </div>
            @empty
                <p class="py-6 text-sm text-slate-500 text-center">Belum ada tugas yang ditugaskan ke akun Anda.</p>
            @endforelse
        </div>
    </div>
</section>
</div>
@endsection
