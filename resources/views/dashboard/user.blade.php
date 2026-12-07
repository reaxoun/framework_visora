@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Dashboard</h1>
            <p class="mt-1 text-slate-600">Pantau pesanan Anda di sini.</p>
        </div>
        <a href="#" class="rounded-lg bg-indigo-600 text-white font-medium px-5 py-2.5 text-center hover:bg-indigo-700">+ Pesan Layanan</a>
    </div>

    {{-- Angka DUMMY --}}
    <div class="mt-8 grid sm:grid-cols-3 gap-4">
        @include('partials.stat-card', ['label' => 'Total Pesanan', 'nilai' => 6])
        @include('partials.stat-card', ['label' => 'Sedang Diproses', 'nilai' => 2, 'warna' => 'text-blue-600'])
        @include('partials.stat-card', ['label' => 'Selesai', 'nilai' => 4, 'warna' => 'text-green-600'])
    </div>

    <div class="mt-10 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-semibold">Pesanan Terbaru</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-slate-500 border-b border-slate-200">
                    <tr><th class="py-2 pr-4">Kode</th><th class="py-2 pr-4">Paket</th><th class="py-2 pr-4">Deadline</th><th class="py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ([['#001', 'Video Reels / TikTok', '10 Des 2026', 'Dikerjakan'], ['#002', 'Desain Logo', '12 Des 2026', 'Menunggu'], ['#003', 'Poster / Flyer', '05 Des 2026', 'Selesai']] as [$kode, $paket, $deadline, $status])
                        <tr>
                            <td class="py-3 pr-4 font-medium">{{ $kode }}</td>
                            <td class="py-3 pr-4">{{ $paket }}</td>
                            <td class="py-3 pr-4">{{ $deadline }}</td>
                            <td class="py-3">{{ $status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
