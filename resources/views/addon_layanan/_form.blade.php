@csrf

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label for="kategori_layanan_id" class="block text-sm font-medium text-slate-700">Kategori Layanan</label>
        <select id="kategori_layanan_id" name="kategori_layanan_id"
                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Kategori (Video Editing & Desain Grafis)</option>
            @foreach ($kategoris ?? [] as $kat)
                <option value="{{ $kat->id }}" @selected((string) old('kategori_layanan_id', $addon->kategori_layanan_id ?? '') === (string) $kat->id)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_layanan_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_addon" class="block text-sm font-medium text-slate-700">Nama Add-on <span class="text-red-500">*</span></label>
        <input id="nama_addon" type="text" name="nama_addon" value="{{ old('nama_addon', $addon->nama_addon ?? '') }}" required maxlength="150"
               placeholder="Contoh: Pengerjaan Ekspres 24 Jam"
               class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @error('nama_addon')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000"
              placeholder="Jelaskan detail layanan tambahan ini..."
              class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi', $addon->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label for="harga" class="block text-sm font-medium text-slate-700">Harga (Rp) <span class="text-red-500">*</span></label>
        <input id="harga" type="number" name="harga" value="{{ old('harga', isset($addon) ? (int) $addon->harga : '') }}" required min="0" step="1"
               placeholder="50000"
               class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @error('harga')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
        <select id="status" name="status" required
                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="aktif" @selected(old('status', $addon->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $addon->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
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
    <a href="{{ route('addon-layanan.index') }}" class="rounded-lg border border-slate-300 text-sm font-medium px-5 py-2.5 hover:bg-slate-50">
        Batal
    </a>
</div>
