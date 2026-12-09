@extends('layouts.app')

@section('title', 'Master Add-on Layanan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Master Add-on Layanan</h1>
            <p class="mt-1 text-slate-600">Kelola daftar layanan tambahan (add-on) berdasarkan kategori beserta harga dan statusnya.</p>
        </div>
        <a href="{{ route('addon-layanan.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 text-white font-medium px-4 py-2.5 hover:bg-indigo-700">
            + Tambah Add-on
        </a>
    </div>

    <form method="GET" action="{{ route('addon-layanan.index') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi add-on..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @if ($kategoris->isNotEmpty())
            <select name="kategori_layanan_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Kategori</option>
                <option value="umum" @selected(request('kategori_layanan_id') === 'umum')>Umum (Semua Layanan)</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected((string) request('kategori_layanan_id') === (string) $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        @endif
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-sm font-medium px-4 py-2 hover:bg-slate-900">Filter</button>
        @if (request()->filled('q') || request()->filled('kategori_layanan_id') || request()->filled('status'))
            <a href="{{ route('addon-layanan.index') }}" class="rounded-lg border border-slate-300 text-sm px-4 py-2 text-center hover:bg-slate-50">Reset</a>
        @endif
    </form>

    <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Add-on</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Deskripsi</th>
                        <th class="px-5 py-3.5 font-semibold">Harga</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($addons as $addon)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $addon->nama_addon }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($addon->kategori)
                                    <span class="inline-flex rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-semibold">
                                        {{ $addon->kategori->nama_kategori }}
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 text-slate-700 px-2.5 py-0.5 text-xs font-semibold">
                                        Semua Kategori
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600 max-w-md">{{ $addon->deskripsi ?: '-' }}</td>
                            <td class="px-5 py-4 font-medium whitespace-nowrap">Rp {{ number_format((float) $addon->harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                @if ($addon->status === 'aktif')
                                    <span class="inline-flex rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-200 text-slate-700 px-2.5 py-0.5 text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('addon-layanan.edit', $addon) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('addon-layanan.destroy', $addon) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus add-on ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-red-200 text-red-600 px-3 py-1.5 text-xs font-medium hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data add-on layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($addons->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $addons->links() }}
            </div>
        @endif
    </div>
    </section>
</div>
@endsection
