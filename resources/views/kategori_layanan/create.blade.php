@extends('layouts.app')

@section('title', 'Tambah Kategori Layanan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Tambah Kategori Layanan</h1>
    <p class="mt-1 text-slate-600">Tambahkan kategori layanan baru beserta foto/poster untuk ditampilkan di katalog.</p>

    <form method="POST" action="{{ route('kategori-layanan.store') }}" enctype="multipart/form-data" class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @include('kategori_layanan._form', ['submitLabel' => 'Simpan Kategori'])
    </form>
</div>
@endsection
