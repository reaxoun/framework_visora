@extends('layouts.app')

@section('title', 'Pengerjaan Pesanan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main space-y-6">
    <div>
        <p class="text-sm text-pink-500 font-semibold">TRANSAKSI T4 · EKSEKUTOR</p>
        <h1 class="text-2xl md:text-3xl font-bold text-[#172554] mt-1">Pengerjaan & Progres Pesanan</h1>
        <p class="mt-1 text-slate-600">Mulai kerjakan tugas yang telah diterima dan catat perkembangan progres untuk pelanggan.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 divide-y divide-slate-100">
        @forelse ($daftarTugas as $tugas)
            <div class="py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-2 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <span class="font-bold text-slate-900">Penugasan #{{ $tugas->id }}</span>
                        <span class="text-slate-600">· {{ $tugas->nama_paket ?? 'Pesanan #' . $tugas->pemesanan_id }}</span>
                        @if ($tugas->deadline)
                            <span class="text-xs text-slate-500">· Deadline {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}</span>
                        @endif
                    </div>

                    <div class="max-w-md">
                        <div class="flex justify-between text-xs text-slate-600 mb-1">
                            <span>Status: <strong>{{ $tugas->status_pengerjaan ? str($tugas->status_pengerjaan)->replace('_', ' ')->title() : 'Belum Dimulai' }}</strong></span>
                            <span class="font-semibold text-indigo-600">{{ $tugas->persentase ?? 0 }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $tugas->persentase ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('pengerjaan-pesanan.show', $tugas->id) }}"
                       class="rounded-lg bg-indigo-600 text-white text-sm font-semibold px-4 py-2 hover:bg-indigo-700">
                        {{ $tugas->pengerjaan_id ? 'Update Progres' : 'Mulai Kerjakan' }}
                    </a>
                    @if ($tugas->pengerjaan_id)
                        <a href="{{ route('hasil-pekerjaan.show', $tugas->pengerjaan_id) }}"
                           class="rounded-lg border border-slate-300 text-sm font-medium px-4 py-2 hover:bg-slate-50">
                            Unggah Hasil (T5)
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-500">
                Belum ada pesanan yang siap dikerjakan. Terima penugasan terlebih dahulu di menu <a href="{{ route('penerimaan-pesanan.index') }}" class="text-indigo-600 font-semibold hover:underline">Penerimaan Pesanan (T3)</a>.
            </p>
        @endforelse
    </div>
    </section>
</div>
@endsection
