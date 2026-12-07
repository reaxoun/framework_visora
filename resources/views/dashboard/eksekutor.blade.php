@extends('layouts.app')

@section('title', 'Dashboard Eksekutor')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-2xl md:text-3xl font-bold">Dashboard Eksekutor</h1>
    <p class="mt-1 text-slate-600">Terima tugas, perbarui progres, dan unggah hasil pekerjaan.</p>

    {{-- Angka DUMMY --}}
    <div class="mt-8 grid sm:grid-cols-3 gap-4">
        @include('partials.stat-card', ['label' => 'Tugas Baru', 'nilai' => 2, 'warna' => 'text-amber-600'])
        @include('partials.stat-card', ['label' => 'Sedang Dikerjakan', 'nilai' => 3, 'warna' => 'text-blue-600'])
        @include('partials.stat-card', ['label' => 'Selesai', 'nilai' => 9, 'warna' => 'text-green-600'])
    </div>

    <div class="mt-10 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="font-semibold">Tugas Saya</h2>
        <ul class="mt-4 divide-y divide-slate-100 text-sm">
            @foreach ([['#001', 'Video Reels / TikTok', '10 Des 2026', 'Baru'], ['#004', 'Video YouTube', '15 Des 2026', 'Dikerjakan']] as [$kode, $paket, $deadline, $status])
                <li class="py-3 flex items-center justify-between">
                    <span><span class="font-medium">{{ $kode }}</span> {{ $paket }}<br><span class="text-slate-500">Deadline {{ $deadline }} · {{ $status }}</span></span>
                    <a href="#" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-50">Lihat Detail</a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
