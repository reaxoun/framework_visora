@extends('layouts.app')

@section('title', 'Tambah Add-on Layanan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Tambah Add-on Layanan</h1>
    <p class="mt-1 text-slate-600">Tambahkan opsi layanan tambahan baru untuk pemesanan pelanggan.</p>

    <form method="POST" action="{{ route('addon-layanan.store') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @include('addon_layanan._form', ['submitLabel' => 'Simpan Add-on'])
    </form>
</div>
@endsection
