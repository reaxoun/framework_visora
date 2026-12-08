git@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="max-w-7xl mx-auto px-5 py-10">
    <div class="mb-8">
        <p class="text-sm text-pink-500 font-semibold">CUSTOMER AREA</p>
        <h1 class="text-3xl font-bold text-[#172554] mt-1">Dashboard Saya</h1>
        <p class="text-slate-500 mt-2">Pantau pesanan layanan Anda.</p>
    </div>

    @if (! $databaseReady)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Tabel pesanan belum tersedia. Data pesanan akan tampil setelah skema database VISORA disiapkan.</div>
    @endif

    <div class="grid sm:grid-cols-3 gap-5">
        @foreach ([['Total Pesanan', $total, 'bg-blue-50'], ['Sedang Diproses', $diproses, 'bg-pink-50'], ['Pesanan Selesai', $selesai, 'bg-green-50']] as [$label, $nilai, $warna])
            <div class="{{ $warna }} rounded-2xl p-6 border border-slate-100">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <h2 class="text-3xl font-bold text-[#172554] mt-3">{{ $nilai }}</h2>
            </div>
        @endforeach
    </div>

    <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <h2 class="text-lg font-bold text-[#172554]">Pesanan Saya</h2>
            <a href="{{ route('home') }}#paket" class="bg-[#172554] text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-900">Lihat Paket Layanan</a>
        </div>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-pink-50 text-[#172554]"><tr><th class="p-3">Paket</th><th class="p-3">Deadline</th><th class="p-3">Status</th><th class="p-3">Total</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="p-3">{{ $order->nama_paket ?? 'Paket layanan' }}</td>
                            <td class="p-3">{{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</td>
                            <td class="p-3"><span class="rounded-full bg-blue-100 text-blue-700 px-3 py-1 text-xs">{{ str($order->status)->replace('_', ' ')->title() }}</span></td>
                            <td class="p-3">Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada pesanan yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
