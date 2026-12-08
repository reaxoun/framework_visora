@csrf

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label for="kategori_layanan_id" class="block text-sm font-medium text-slate-700">Kategori Layanan <span class="text-red-500">*</span></label>
        <select id="kategori_layanan_id" name="kategori_layanan_id" required
                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" @selected((string) old('kategori_layanan_id', $paket->kategori_layanan_id ?? '') === (string) $kat->id)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_layanan_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_paket" class="block text-sm font-medium text-slate-700">Nama Paket <span class="text-red-500">*</span></label>
        <input id="nama_paket" type="text" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket ?? '') }}" required maxlength="150"
               placeholder="Contoh: Video Reels / TikTok"
               class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @error('nama_paket')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000"
              placeholder="Jelaskan rincian paket layanan ini..."
              class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi', $paket->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="grid sm:grid-cols-3 gap-4">
    <div>
        <label for="harga" class="block text-sm font-medium text-slate-700">Harga (Rp) <span class="text-red-500">*</span></label>
        <input id="harga" type="number" name="harga" value="{{ old('harga', isset($paket) ? (int) $paket->harga : '') }}" required min="0" step="1"
               placeholder="150000"
               class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @error('harga')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="estimasi_hari" class="block text-sm font-medium text-slate-700">Estimasi (Hari) <span class="text-red-500">*</span></label>
        <input id="estimasi_hari" type="number" name="estimasi_hari" value="{{ old('estimasi_hari', $paket->estimasi_hari ?? '') }}" required min="1" max="365"
               placeholder="3"
               class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @error('estimasi_hari')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
        <select id="status" name="status" required
                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="aktif" @selected(old('status', $paket->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $paket->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="pt-2 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-indigo-600 text-white text-sm font-medium px-5 py-2.5 hover:bg-indigo-700">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('paket-layanan.index') }}" class="rounded-lg border border-slate-300 text-sm font-medium px-5 py-2.5 hover:bg-slate-50">
        Batal
    </a>
</div>
