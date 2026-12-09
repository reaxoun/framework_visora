@extends('layouts.app')

@section('title', 'Master Kategori Layanan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Master Kategori Layanan</h1>
            <p class="mt-1 text-slate-600">Kelola kategori layanan utama beserta poster yang tampil di katalog.</p>
        </div>
        <a href="{{ route('kategori-layanan.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 text-white font-medium px-4 py-2.5 hover:bg-indigo-700">
            + Tambah Kategori
        </a>
    </div>

    <form method="GET" action="{{ route('kategori-layanan.index') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi kategori..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-sm font-medium px-4 py-2 hover:bg-slate-900">Filter</button>
        @if (request()->filled('q') || request()->filled('status'))
            <a href="{{ route('kategori-layanan.index') }}" class="rounded-lg border border-slate-300 text-sm px-4 py-2 text-center hover:bg-slate-50">Reset</a>
        @endif
    </form>

    <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Poster</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Deskripsi</th>
                        <th class="px-5 py-3.5 font-semibold">Jumlah Paket</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kategoris as $kategori)
                        @php($posterUrl = $kategori->fotoUrl())
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-3">
                                @if ($posterUrl)
                                    <img src="{{ $posterUrl }}" alt="{{ $kategori->nama_kategori }}"
                                         class="h-14 w-12 rounded-lg border border-slate-200 object-cover bg-slate-50">
                                @else
                                    <div class="h-14 w-12 rounded-lg border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-[10px] text-slate-400">
                                        No Foto
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $kategori->nama_kategori }}</td>
                            <td class="px-5 py-4 text-slate-600 max-w-md">{{ $kategori->deskripsi ?: '-' }}</td>
                            <td class="px-5 py-4 text-slate-700 whitespace-nowrap">{{ $kategori->paket_layanan_count }} paket</td>
                            <td class="px-5 py-4">
                                @if ($kategori->status === 'aktif')
                                    <span class="inline-flex rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-200 text-slate-700 px-2.5 py-0.5 text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('kategori-layanan.edit', $kategori) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('kategori-layanan.destroy', $kategori) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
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
                                Belum ada data kategori layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategoris->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
    </section>
</div>
@endsection
