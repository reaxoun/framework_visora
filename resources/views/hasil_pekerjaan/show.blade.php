@extends('layouts.app')

@section('title', 'Unggah Hasil Pengerjaan #' . $detail->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    <div>
        <a href="{{ route('hasil-pekerjaan.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar hasil pekerjaan</a>
        <h1 class="mt-2 text-2xl font-bold text-[#172554]">Unggah Hasil Pekerjaan · Pesanan #{{ $detail->pemesanan_id }}</h1>
        <p class="text-sm text-slate-600">{{ $detail->nama_paket ?? 'Paket Layanan' }}</p>
    </div>

    <form method="POST" action="{{ route('hasil-pekerjaan.store', $detail->id) }}" enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        @csrf
        <h2 class="font-bold text-[#172554] text-base">Unggah Versi Baru</h2>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="file_hasil" class="block text-sm font-medium text-slate-700">Pilih File Hasil (Maks 50 MB) *</label>
                <input id="file_hasil" type="file" name="file_hasil" required
                       class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            </div>
            <div>
                <label for="status_hasil" class="block text-sm font-medium text-slate-700">Status File *</label>
                <select id="status_hasil" name="status_hasil" required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="draft">Draft (Pratinjau Awal)</option>
                    <option value="revisi">Revisi</option>
                    <option value="final" selected>Final (Selesaikan Pesanan)</option>
                </select>
            </div>
        </div>

        <div>
            <label for="keterangan" class="block text-sm font-medium text-slate-700">Keterangan / Catatan Hasil</label>
            <textarea id="keterangan" name="keterangan" rows="3" maxlength="1000"
                      placeholder="Contoh: File video final resolusi 1080p60 beserta subtitle sesuai brief."
                      class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('keterangan') }}</textarea>
        </div>

        <button type="submit" class="rounded-lg bg-indigo-600 text-white text-sm font-semibold px-5 py-2.5 hover:bg-indigo-700">
            Unggah File Hasil
        </button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
        <h2 class="font-bold text-[#172554] text-base">Daftar File Terunggah ({{ $hasilList->count() }})</h2>
        <div class="divide-y divide-slate-100">
            @forelse ($hasilList as $hasil)
                <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-900">Versi {{ $hasil->versi }} — {{ $hasil->nama_file }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $hasil->status_hasil === 'final' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ strtoupper($hasil->status_hasil) }}
                            </span>
                        </div>
                        @if ($hasil->keterangan)
                            <p class="text-xs text-slate-600 mt-1">{{ $hasil->keterangan }}</p>
                        @endif
                        <p class="text-xs text-slate-400 mt-0.5">Diunggah {{ $hasil->tanggal_upload->format('d M Y H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('hasil-pekerjaan.download', $hasil->id) }}"
                           class="rounded-lg border border-indigo-200 text-indigo-700 px-3 py-1.5 text-xs font-semibold hover:bg-indigo-50">
                            Unduh
                        </a>
                        <form method="POST" action="{{ route('hasil-pekerjaan.destroy', $hasil->id) }}"
                              onsubmit="return confirm('Hapus file hasil ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 text-red-600 px-3 py-1.5 text-xs font-medium hover:bg-red-50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-4 text-slate-500 text-center">Belum ada file hasil yang diunggah.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
