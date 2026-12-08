@extends('layouts.app')

@section('title', 'Detail Penugasan #' . $penugasan->id)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 space-y-6">
    <div>
        <a href="{{ route('penerimaan-pesanan.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar penerimaan</a>
        <h1 class="mt-2 text-2xl font-bold">Detail Penugasan #{{ $penugasan->id }}</h1>
        <p class="mt-1 text-slate-600">Pesanan #{{ $penugasan->pemesanan_id }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
        @if (!empty($penugasan->nama_paket))
            <div><span class="text-slate-500">Paket Layanan:</span> <span class="font-medium">{{ $penugasan->nama_paket }}</span></div>
        @endif
        @if (!empty($penugasan->addons) && $penugasan->addons->isNotEmpty())
            <div>
                <span class="text-slate-500">Add-on Pesanan:</span>
                <span class="font-medium">{{ $penugasan->addons->pluck('nama_addon')->join(', ') }}</span>
            </div>
        @endif
        @if (!empty($penugasan->deadline))
            <div><span class="text-slate-500">Deadline:</span> <span class="font-medium">{{ \Carbon\Carbon::parse($penugasan->deadline)->format('d M Y') }}</span></div>
        @endif
        @if (!empty($penugasan->brief))
            <div>
                <span class="text-slate-500 block">Brief Pesanan:</span>
                <p class="mt-1 rounded-lg bg-slate-50 p-3 text-slate-700">{{ $penugasan->brief }}</p>
            </div>
        @endif
        <div>
            <span class="text-slate-500">Catatan Admin:</span>
            <span class="text-slate-700">{{ $penugasan->catatan_admin ?: '-' }}</span>
        </div>
        <div>
            <span class="text-slate-500">Status Penugasan:</span>
            <span class="font-semibold">{{ $penugasan->status_penugasan }}</span>
        </div>
    </div>

    @if ($penerimaan)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-3">
            <h2 class="font-semibold text-base">Respon Sudah Tercatat</h2>
            <p>Status: <span class="font-semibold uppercase">{{ $penerimaan->status_penerimaan }}</span></p>
            @if ($penerimaan->alasan)
                <p>Alasan: {{ $penerimaan->alasan }}</p>
            @endif
            <p class="text-slate-500">Tanggal Respon: {{ $penerimaan->tanggal_respon->format('d M Y H:i') }}</p>
            @if ($penerimaan->status_penerimaan === 'diterima' && Route::has('pengerjaan-pesanan.show'))
                <div class="pt-2">
                    <a href="{{ route('pengerjaan-pesanan.show', $penugasan->id) }}"
                       class="inline-flex rounded-lg bg-indigo-600 text-white font-semibold px-4 py-2 text-xs hover:bg-indigo-700">
                        Lanjut ke Pengerjaan Pesanan (T4) &rarr;
                    </a>
                </div>
            @endif
        </div>
    @else
        <form method="POST" action="{{ route('penerimaan-pesanan.store', $penugasan->id) }}"
              class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            @csrf
            <h2 class="font-semibold text-base">Konfirmasi Penerimaan Pesanan</h2>

            <div>
                <span class="block text-sm font-medium text-slate-700 mb-2">Keputusan <span class="text-red-500">*</span></span>
                <div class="flex flex-col sm:flex-row gap-3">
                    <label class="flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="status_penerimaan" value="diterima" @checked(old('status_penerimaan', 'diterima') === 'diterima')>
                        <span class="text-sm font-medium text-green-700">Terima Pesanan</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="status_penerimaan" value="ditolak" @checked(old('status_penerimaan') === 'ditolak')>
                        <span class="text-sm font-medium text-red-700">Tolak Pesanan</span>
                    </label>
                </div>
                @error('status_penerimaan')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alasan" class="block text-sm font-medium text-slate-700">Alasan / Catatan (wajib diisi jika menolak)</label>
                <textarea id="alasan" name="alasan" rows="3" maxlength="1000"
                          placeholder="Tuliskan alasan penolakan atau catatan penerimaan..."
                          class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('alasan') }}</textarea>
                @error('alasan')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="rounded-lg bg-indigo-600 text-white text-sm font-medium px-5 py-2.5 hover:bg-indigo-700">
                Kirim Respon
            </button>
        </form>
    @endif
</div>
@endsection
