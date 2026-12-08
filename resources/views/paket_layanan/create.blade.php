@extends('layouts.app')

@section('title', 'Tambah Paket Layanan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Tambah Paket Layanan</h1>
    <p class="mt-1 text-slate-600">Tambahkan paket layanan baru yang dapat dipesan oleh pelanggan.</p>

    <form method="POST" action="{{ route('paket-layanan.store') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @include('paket_layanan._form', ['submitLabel' => 'Simpan Paket'])
    </form>
</div>
@endsection
