@extends('layouts.app')

@section('title', 'Monitoring Penugasan #' . $penugasan->id)

@section('content')
<div class="max-w-4xl mx-auto px-5 py-10 space-y-6">
    <div>
        <a href="{{ route('penugasan.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar penugasan</a>
        <h1 class="mt-2 text-2xl font-bold text-[#172554]">Monitoring Penugasan #{{ $penugasan->id }}</h1>
        <p class="text-sm text-slate-600">Pesanan #{{ $penugasan->pemesanan_id }} · Pelanggan: {{ $penugasan->nama_pemesan }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 grid sm:grid-cols-2 gap-4 text-sm">
        <div><span class="text-slate-500">Paket:</span> <span class="font-semibold">{{ $penugasan->nama_paket }} ({{ $penugasan->nama_kategori }})</span></div>
        <div><span class="text-slate-500">Eksekutor:</span> <span class="font-semibold">{{ $penugasan->nama_eksekutor }}</span></div>
        <div><span class="text-slate-500">Deadline:</span> <span class="font-semibold">{{ \Carbon\Carbon::parse($penugasan->deadline)->format('d M Y') }}</span></div>
        <div><span class="text-slate-500">Total Biaya:</span> <span class="font-semibold text-indigo-600">Rp {{ number_format((float) $penugasan->total_harga, 0, ',', '.') }}</span></div>
        <div class="sm:col-span-2">
            <span class="text-slate-500">Add-on:</span>
            <span class="font-medium">{{ $addons->isNotEmpty() ? $addons->pluck('nama_addon')->join(', ') : 'Tanpa add-on' }}</span>
        </div>
        <div class="sm:col-span-2">
            <span class="text-slate-500 block">Brief Pelanggan:</span>
            <p class="mt-1 rounded-lg bg-slate-50 p-3 text-slate-700">{{ $penugasan->brief }}</p>
        </div>
        <div class="sm:col-span-2">
            <span class="text-slate-500">Catatan Admin:</span>
            <span>{{ $penugasan->catatan_admin ?: '-' }}</span>
        </div>
    </div>

    {{-- Monitoring T3 --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-2">
        <h2 class="font-bold text-[#172554] text-base">T3 — Penerimaan Pesanan</h2>
        @if ($penerimaan)
            <p>Status: <span class="font-semibold uppercase">{{ $penerimaan->status_penerimaan }}</span> ({{ \Carbon\Carbon::parse($penerimaan->tanggal_respon)->format('d M Y H:i') }})</p>
            @if ($penerimaan->alasan)
                <p class="text-slate-600">Alasan/Catatan Eksekutor: {{ $penerimaan->alasan }}</p>
            @endif
        @else
            <p class="text-slate-500">Menunggu respon dari eksekutor.</p>
        @endif
    </div>

    {{-- Monitoring T4 --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-3">
        <h2 class="font-bold text-[#172554] text-base">T4 — Pengerjaan & Progres</h2>
        @if ($pengerjaan)
            <p>Status Pengerjaan: <span class="font-semibold">{{ str($pengerjaan->status_pengerjaan)->replace('_', ' ')->title() }}</span></p>
            <div class="divide-y divide-slate-100">
                @forelse ($progresList as $prog)
                    <div class="py-2.5 flex items-center justify-between gap-4">
                        <div>
                            <span class="font-semibold text-indigo-600">{{ $prog->persentase }}%</span>
                            <span class="text-slate-700 ml-2">{{ $prog->keterangan ?: 'Pembaruan progres' }}</span>
                        </div>
                        <span class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($prog->tanggal_progres)->format('d M Y H:i') }}</span>
                    </div>
                @empty
                    <p class="text-slate-500">Belum ada catatan progres.</p>
                @endforelse
            </div>
        @else
            <p class="text-slate-500">Pengerjaan belum dimulai oleh eksekutor.</p>
        @endif
    </div>

    {{-- Monitoring T5 --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-3">
        <h2 class="font-bold text-[#172554] text-base">T5 — Hasil Pekerjaan</h2>
        <div class="divide-y divide-slate-100">
            @forelse ($hasilList as $hasil)
                <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="font-semibold">Versi {{ $hasil->versi }} ({{ strtoupper($hasil->status_hasil) }})</span>
                        <span class="text-slate-600 block">{{ $hasil->nama_file }} {{ $hasil->keterangan ? '· ' . $hasil->keterangan : '' }}</span>
                    </div>
                    <a href="{{ route('hasil-pekerjaan.download', $hasil->id) }}"
                       class="rounded-lg bg-indigo-600 text-white px-3.5 py-1.5 text-xs font-semibold hover:bg-indigo-700">
                        Unduh File
                    </a>
                </div>
            @empty
                <p class="text-slate-500">Belum ada file hasil pekerjaan yang diunggah.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
