@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main">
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
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
            <a href="{{ route('kategori-layanan.index') }}" class="p-5 rounded-xl border border-slate-200 hover:border-pink-300 hover:bg-pink-50">
                <h3 class="font-semibold text-[#172554]">Kategori Layanan</h3>
                <p class="text-sm text-slate-500 mt-1">Kelola kategori layanan utama.</p>
            </a>
            <a href="{{ route('paket-layanan.index') }}" class="p-5 rounded-xl border border-slate-200 hover:border-pink-300 hover:bg-pink-50">
                <h3 class="font-semibold text-[#172554]">Paket Layanan</h3>
                <p class="text-sm text-slate-500 mt-1">Kelola paket jasa, harga, dan estimasi.</p>
            </a>
            <a href="{{ route('addon-layanan.index') }}" class="p-5 rounded-xl border border-slate-200 hover:border-pink-300 hover:bg-pink-50">
                <h3 class="font-semibold text-[#172554]">Add-on Layanan</h3>
                <p class="text-sm text-slate-500 mt-1">Kelola layanan tambahan dan harga.</p>
            </a>
            <a href="{{ route('penugasan.index') }}" class="p-5 rounded-xl border border-slate-200 hover:border-pink-300 hover:bg-pink-50">
                <h3 class="font-semibold text-[#172554]">Penugasan & Monitoring (T2)</h3>
                <p class="text-sm text-slate-500 mt-1">Tugaskan eksekutor & pantau progres pesanan ({{ $menungguPenugasan }} menunggu).</p>
            </a>
        </div>
    </div>

    @if (!empty($recentOrders) && $recentOrders->isNotEmpty())
        <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-[#172554] text-lg">Daftar Pesanan Masuk</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-pink-50 text-[#172554]">
                        <tr>
                            <th class="p-3">Pelanggan</th>
                            <th class="p-3">Paket & Kategori</th>
                            <th class="p-3">Add-on</th>
                            <th class="p-3">Deadline</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="p-3 font-medium">{{ $order->nama_pemesan ?? 'User #' . $order->user_id }}</td>
                                <td class="p-3">
                                    <div class="font-medium">{{ $order->nama_paket ?? 'Paket layanan' }}</div>
                                    @if (!empty($order->nama_kategori))
                                        <span class="text-xs text-indigo-600">{{ $order->nama_kategori }}</span>
                                    @endif
                                </td>
                                <td class="p-3 text-xs text-slate-600">
                                    @if (!empty($order->addons) && $order->addons->isNotEmpty())
                                        @foreach ($order->addons as $ad)
                                            <div>• {{ $ad->nama_addon }}</div>
                                        @endforeach
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</td>
                                <td class="p-3"><span class="rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">{{ str($order->status)->replace('_', ' ')->title() }}</span></td>
                                <td class="p-3 font-semibold whitespace-nowrap">Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</section>
</div>
@endsection
