@extends('layouts.app')

@section('title', 'Master Paket Layanan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold">Master Paket Layanan</h1>
            <p class="mt-1 text-slate-600">Kelola paket jasa video editing dan desain grafis beserta harga serta estimasi pengerjaannya.</p>
        </div>
        <a href="{{ route('paket-layanan.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 text-white font-medium px-4 py-2.5 hover:bg-indigo-700">
            + Tambah Paket
        </a>
    </div>

    <form method="GET" action="{{ route('paket-layanan.index') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi paket..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <select name="kategori_layanan_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Kategori</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" @selected((string) request('kategori_layanan_id') === (string) $kat->id)>{{ $kat->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-sm font-medium px-4 py-2 hover:bg-slate-900">Filter</button>
        @if (request()->filled('q') || request()->filled('kategori_layanan_id') || request()->filled('status'))
            <a href="{{ route('paket-layanan.index') }}" class="rounded-lg border border-slate-300 text-sm px-4 py-2 text-center hover:bg-slate-50">Reset</a>
        @endif
    </form>

    <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Paket</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Harga</th>
                        <th class="px-5 py-3.5 font-semibold">Estimasi</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pakets as $paket)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-900">{{ $paket->nama_paket }}</div>
                                @if ($paket->deskripsi)
                                    <div class="text-xs text-slate-500 mt-0.5 max-w-md">{{ $paket->deskripsi }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-semibold">
                                    {{ $paket->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-medium whitespace-nowrap">Rp {{ number_format((float) $paket->harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ $paket->estimasi_hari }} hari</td>
                            <td class="px-5 py-4">
                                @if ($paket->status === 'aktif')
                                    <span class="inline-flex rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-200 text-slate-700 px-2.5 py-0.5 text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('paket-layanan.edit', $paket) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('paket-layanan.destroy', $paket) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus paket ini?');">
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
                                Belum ada data paket layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pakets->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $pakets->links() }}
            </div>
        @endif
    </div>
    </section>
</div>
@endsection
