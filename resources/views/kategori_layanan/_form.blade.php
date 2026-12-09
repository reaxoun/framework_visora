@csrf

<div>
    <label for="nama_kategori" class="block text-sm font-medium text-slate-700">Pilih Kategori Layanan <span class="text-red-500">*</span></label>
    <select id="nama_kategori" name="nama_kategori" required
            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">-- Pilih Kategori (Video Editing / Desain Grafis) --</option>
        @foreach (['Video Editing', 'Desain Grafis'] as $opsiKategori)
            <option value="{{ $opsiKategori }}" @selected(old('nama_kategori', $kategori->nama_kategori ?? '') === $opsiKategori)>
                {{ $opsiKategori }}
            </option>
        @endforeach
    </select>
    <p class="mt-1 text-xs text-slate-500">Fokus kategori VISORA terbatas pada Video Editing dan Desain Grafis agar paket serta add-on tetap selaras.</p>
    @error('nama_kategori')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000"
              placeholder="Jelaskan cakupan layanan dalam kategori ini..."
              class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
    <select id="status" name="status" required
            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="aktif" @selected(old('status', $kategori->status ?? 'aktif') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(old('status', $kategori->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
    </select>
    @error('status')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="pt-2 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-indigo-600 text-white text-sm font-medium px-5 py-2.5 hover:bg-indigo-700">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('kategori-layanan.index') }}" class="rounded-lg border border-slate-300 text-sm font-medium px-5 py-2.5 hover:bg-slate-50">
        Batal
    </a>
</div>
