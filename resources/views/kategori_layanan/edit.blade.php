@extends('layouts.app')

@section('title', 'Edit Kategori Layanan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Edit Kategori Layanan</h1>
    <p class="mt-1 text-slate-600">Perbarui informasi dan foto/poster kategori layanan <span class="font-medium">{{ $kategori->nama_kategori }}</span>.</p>

    <form method="POST" action="{{ route('kategori-layanan.update', $kategori) }}" enctype="multipart/form-data" class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @method('PUT')
        @include('kategori_layanan._form', ['kategori' => $kategori, 'submitLabel' => 'Perbarui Kategori'])
    </form>
</div>
@endsection
