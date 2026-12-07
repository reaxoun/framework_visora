@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-2xl md:text-3xl font-bold">Dashboard Admin</h1>
    <p class="mt-1 text-slate-600">Kelola paket layanan dan tugaskan pesanan ke eksekutor.</p>

    {{-- Angka DUMMY, nanti diganti query --}}
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @include('partials.stat-card', ['label' => 'Total Pesanan', 'nilai' => 24])
        @include('partials.stat-card', ['label' => 'Menunggu Penugasan', 'nilai' => 5, 'warna' => 'text-amber-600'])
        @include('partials.stat-card', ['label' => 'Sedang Dikerjakan', 'nilai' => 8, 'warna' => 'text-blue-600'])
        @include('partials.stat-card', ['label' => 'Selesai', 'nilai' => 11, 'warna' => 'text-green-600'])
    </div>

    <div class="mt-10 grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold">Pesanan Menunggu Penugasan</h2>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @foreach ([['#001', 'Video Reels / TikTok', '10 Des 2026'], ['#002', 'Desain Logo', '12 Des 2026'], ['#003', 'Poster / Flyer', '14 Des 2026']] as [$kode, $paket, $deadline])
                    <li class="py-3 flex items-center justify-between">
                        <span><span class="font-medium">{{ $kode }}</span> {{ $paket }}<br><span class="text-slate-500">Deadline {{ $deadline }}</span></span>
                        <a href="#" class="rounded-lg bg-indigo-600 text-white px-3 py-1.5 hover:bg-indigo-700">Tugaskan</a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold">Menu Cepat</h2>
            <div class="mt-4 grid gap-3 text-sm">
                <a href="#" class="rounded-lg border border-slate-200 px-4 py-3 hover:bg-slate-50">Kelola Kategori Layanan</a>
                <a href="#" class="rounded-lg border border-slate-200 px-4 py-3 hover:bg-slate-50">Kelola Paket Layanan</a>
                <a href="#" class="rounded-lg border border-slate-200 px-4 py-3 hover:bg-slate-50">Penugasan Pesanan</a>
            </div>
        </div>
    </div>
</div>
@endsection
