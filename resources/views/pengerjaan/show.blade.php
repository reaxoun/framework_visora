@extends('layouts.app')

@section('title', 'Pengerjaan Penugasan #' . $penugasan->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pengerjaan-pesanan.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar pengerjaan</a>
            <h1 class="mt-2 text-2xl font-bold text-[#172554]">Pengerjaan Penugasan #{{ $penugasan->id }}</h1>
            <p class="text-sm text-slate-600">{{ $penugasan->nama_paket }} {{ $penugasan->nama_kategori ? '(' . $penugasan->nama_kategori . ')' : '' }}</p>
        </div>
        @if ($pengerjaan)
            <a href="{{ route('hasil-pekerjaan.show', $pengerjaan->id) }}"
               class="rounded-lg bg-[#172554] text-white text-sm font-semibold px-4 py-2.5 hover:bg-blue-950">
                Lanjut Unggah Hasil Pekerjaan (T5) &rarr;
            </a>
        @endif
    </div>

    {{-- Detail Brief & Add-on --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
        <div class="flex flex-wrap gap-6">
            @if ($penugasan->deadline)
                <div><span class="text-slate-500">Deadline:</span> <span class="font-semibold">{{ \Carbon\Carbon::parse($penugasan->deadline)->format('d M Y') }}</span></div>
            @endif
            <div><span class="text-slate-500">Add-on:</span> <span class="font-medium">{{ $addons->isNotEmpty() ? $addons->pluck('nama_addon')->join(', ') : 'Tanpa add-on' }}</span></div>
        </div>
        @if ($penugasan->brief)
            <div>
                <span class="text-slate-500 block">Brief Pelanggan:</span>
                <p class="mt-1 rounded-lg bg-slate-50 p-3 text-slate-700">{{ $penugasan->brief }}</p>
            </div>
        @endif
        @if ($penugasan->catatan_admin)
            <div><span class="text-slate-500">Catatan Admin:</span> <span>{{ $penugasan->catatan_admin }}</span></div>
        @endif
    </div>

    @if (! $pengerjaan)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Siap Memulai Pengerjaan?</h2>
            <p class="text-sm text-slate-600">Klik tombol di bawah untuk mencatat waktu mulai pengerjaan dan mengaktifkan pelacakan progres.</p>
            <form method="POST" action="{{ route('pengerjaan-pesanan.start', $penugasan->id) }}">
                @csrf
                <button type="submit" class="rounded-lg bg-indigo-600 text-white font-semibold px-6 py-2.5 text-sm hover:bg-indigo-700">
                    Mulai Pengerjaan Sekarang
                </button>
            </form>
        </div>
    @else
        {{-- Form Tambah Progres --}}
        <form method="POST" action="{{ route('pengerjaan-pesanan.progres', $penugasan->id) }}"
              class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            @csrf
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-[#172554] text-base">Perbarui Progres Pengerjaan</h2>
                <span class="text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 px-3 py-1">
                    Progres Saat Ini: {{ $persentaseTerakhir }}%
                </span>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="persentase" class="block text-sm font-medium text-slate-700">Persentase Selesai (0 - 100%) *</label>
                    <input id="persentase" type="number" name="persentase" min="0" max="100" required
                           value="{{ old('persentase', $persentaseTerakhir) }}"
                           class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="status_pengerjaan" class="block text-sm font-medium text-slate-700">Status Pengerjaan *</label>
                    <select id="status_pengerjaan" name="status_pengerjaan" required
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                        <option value="dikerjakan" @selected(old('status_pengerjaan', $pengerjaan->status_pengerjaan) === 'dikerjakan')>Sedang Dikerjakan</option>
                        <option value="menunggu_revisi" @selected(old('status_pengerjaan', $pengerjaan->status_pengerjaan) === 'menunggu_revisi')>Menunggu Revisi</option>
                        <option value="selesai" @selected(old('status_pengerjaan', $pengerjaan->status_pengerjaan) === 'selesai')>Selesai (100%)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700">Catatan Progres *</label>
                <textarea id="keterangan" name="keterangan" rows="3" required maxlength="1000"
                          placeholder="Contoh: Rough cut selesai 60%, sedang lanjut color grading & subtitle..."
                          class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="rounded-lg bg-indigo-600 text-white text-sm font-semibold px-5 py-2.5 hover:bg-indigo-700">
                Simpan Progres
            </button>
        </form>

        {{-- Riwayat Progres --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
            <h2 class="font-bold text-[#172554] text-base">Riwayat Progres ({{ $progresList->count() }})</h2>
            <div class="divide-y divide-slate-100">
                @foreach ($progresList as $prog)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <span class="inline-flex rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-bold">{{ $prog->persentase }}%</span>
                            <span class="ml-2 text-slate-700">{{ $prog->keterangan }}</span>
                        </div>
                        <span class="text-xs text-slate-400 whitespace-nowrap">{{ $prog->tanggal_progres->format('d M Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
