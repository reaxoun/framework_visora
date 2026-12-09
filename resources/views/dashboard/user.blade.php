@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main">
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
            <a href="{{ route('katalog-layanan') }}" class="bg-[#172554] text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-900">Pesan Layanan</a>
        </div>
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-pink-50 text-[#172554]"><tr><th class="p-3">Paket & Kategori</th><th class="p-3">Add-on Dipilih</th><th class="p-3">Progres Pengerjaan</th><th class="p-3">Hasil Pekerjaan</th><th class="p-3">Deadline & Total</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="p-3 align-top">
                                <div class="font-medium text-slate-900">{{ $order->nama_paket ?? 'Paket layanan' }}</div>
                                @if (!empty($order->nama_kategori))
                                    <span class="text-xs text-indigo-600 block">{{ $order->nama_kategori }}</span>
                                @endif
                                <span class="mt-1 inline-flex rounded-full bg-blue-100 text-blue-700 px-2.5 py-0.5 text-xs font-semibold">{{ str($order->status)->replace('_', ' ')->title() }}</span>
                            </td>
                            <td class="p-3 align-top text-slate-600">
                                @if (!empty($order->addons) && $order->addons->isNotEmpty())
                                    <ul class="text-xs space-y-0.5">
                                        @foreach ($order->addons as $ad)
                                            <li>• {{ $ad->nama_addon }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-xs text-slate-400">Tanpa add-on</span>
                                @endif
                            </td>
                            <td class="p-3 align-top min-w-[180px]">
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-slate-600">{{ $order->status_pengerjaan ? str($order->status_pengerjaan)->replace('_', ' ')->title() : 'Menunggu' }}</span>
                                    <span class="font-bold text-indigo-600">{{ $order->persentase ?? 0 }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $order->persentase ?? 0 }}%"></div>
                                </div>
                                @if (!empty($order->catatan_progres))
                                    <p class="mt-1 text-xs text-slate-500">{{ $order->catatan_progres }}</p>
                                @endif
                            </td>
                            <td class="p-3 align-top">
                                @if (!empty($order->hasil_files) && $order->hasil_files->isNotEmpty())
                                    <div class="space-y-1.5">
                                        @foreach ($order->hasil_files as $file)
                                            <a href="{{ route('hasil-pekerjaan.download', $file->id) }}"
                                               class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 text-white px-3 py-1 text-xs font-semibold hover:bg-indigo-700">
                                                Unduh v{{ $file->versi }} ({{ strtoupper($file->status_hasil) }})
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Belum tersedia</span>
                                @endif
                            </td>
                            <td class="p-3 align-top whitespace-nowrap">
                                <div class="font-semibold text-slate-900">Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</div>
                                <div class="text-xs text-slate-500">Deadline {{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-slate-500">Belum ada pesanan yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
</div>
@endsection
