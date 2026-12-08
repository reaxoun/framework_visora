@extends('layouts.app')

@section('title', 'Edit Paket Layanan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Edit Paket Layanan</h1>
    <p class="mt-1 text-slate-600">Perbarui informasi paket layanan <span class="font-medium">{{ $paket->nama_paket }}</span>.</p>

    <form method="POST" action="{{ route('paket-layanan.update', $paket) }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @method('PUT')
        @include('paket_layanan._form', ['paket' => $paket, 'submitLabel' => 'Perbarui Paket'])
    </form>
</div>
@endsection
