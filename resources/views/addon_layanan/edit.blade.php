@extends('layouts.app')

@section('title', 'Edit Add-on Layanan')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Edit Add-on Layanan</h1>
    <p class="mt-1 text-slate-600">Perbarui informasi add-on layanan <span class="font-medium">{{ $addon->nama_addon }}</span>.</p>

    <form method="POST" action="{{ route('addon-layanan.update', $addon) }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        @method('PUT')
        @include('addon_layanan._form', ['addon' => $addon, 'submitLabel' => 'Perbarui Add-on'])
    </form>
</div>
@endsection
