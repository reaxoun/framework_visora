@extends('layouts.app')

@section('title', 'Penerimaan Pesanan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main space-y-8">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold">Penerimaan Pesanan</h1>
        <p class="mt-1 text-slate-600">Tinjau penugasan pesanan yang masuk lalu pilih untuk menerima atau menolak tugas.</p>
    </div>

    @if (! $hasPenugasanTable)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-amber-900 text-sm">
            Tabel <code class="font-mono font-semibold">penugasan</code> belum tersedia di database. Jalankan migrasi fitur penugasan (T2) atau impor <code class="font-mono font-semibold">visora.sql</code> untuk mulai menerima penugasan.
        </div>
    @else
        {{-- Daftar Menunggu Respon --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-semibold">Menunggu Respon ({{ $penugasanMenunggu->count() }})</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($penugasanMenunggu as $tugas)
                    <div class="py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="space-y-1 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-900">Penugasan #{{ $tugas->id }}</span>
                                <span class="rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">Menunggu Respon</span>
                            </div>
                            <p class="text-slate-700">
                                Pesanan #{{ $tugas->pemesanan_id }}
                                @if (!empty($tugas->nama_paket))
                                    · {{ $tugas->nama_paket }}
                                @endif
                                @if (!empty($tugas->deadline))
                                    · Deadline {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}
                                @endif
                            </p>
                            @if (!empty($tugas->catatan_admin))
                                <p class="text-slate-500">Catatan Admin: {{ $tugas->catatan_admin }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('penerimaan-pesanan.show', $tugas->id) }}"
                               class="rounded-lg bg-indigo-600 text-white text-sm font-medium px-4 py-2 hover:bg-indigo-700">
                                Tinjau & Respon
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">Tidak ada penugasan yang menunggu respon saat ini.</p>
                @endforelse
            </div>
        </section>

        {{-- Riwayat Penerimaan --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-semibold">Riwayat Respon ({{ $riwayatPenerimaan->count() }})</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Penugasan</th>
                            <th class="px-4 py-3 font-semibold">Paket</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Alasan</th>
                            <th class="px-4 py-3 font-semibold">Tanggal Respon</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($riwayatPenerimaan as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium">#{{ $item->penugasan_id }} (Pesanan #{{ $item->pemesanan_id }})</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->nama_paket ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if ($item->status_penerimaan === 'diterima')
                                        <span class="inline-flex rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold">Diterima</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 text-red-700 px-2.5 py-0.5 text-xs font-semibold">Ditolak</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->alasan ?: '-' }}</td>
                                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_respon)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada riwayat penerimaan pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
    </section>
</div>
@endsection
