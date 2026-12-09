<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class KategoriLayananController extends Controller
{
    public function index(Request $request): View
    {
        $query = KategoriLayanan::query()->withCount('paketLayanan');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (in_array($request->query('status'), ['aktif', 'nonaktif'], true)) {
            $query->where('status', $request->query('status'));
        }

        $kategoris = $query->latest('id')->paginate(10)->withQueryString();

        return view('kategori_layanan.index', [
            'kategoris' => $kategoris,
            'role' => 'admin',
        ]);
    }

    public function create(): View
    {
        return view('kategori_layanan.create', [
            'role' => 'admin',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateKategori($request);
        $data = [
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
        ];

        if ($request->hasFile('foto') && Schema::hasColumn('kategori_layanan', 'foto')) {
            $data['foto'] = $request->file('foto')->store('kategori-layanan', 'public');
        }

        KategoriLayanan::create($data);

        return redirect()
            ->route('kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function edit(KategoriLayanan $kategoriLayanan): View
    {
        return view('kategori_layanan.edit', [
            'kategori' => $kategoriLayanan,
            'role' => 'admin',
        ]);
    }

    public function update(Request $request, KategoriLayanan $kategoriLayanan): RedirectResponse
    {
        $validated = $this->validateKategori($request, $kategoriLayanan);
        $data = [
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
        ];

        if ($request->hasFile('foto') && Schema::hasColumn('kategori_layanan', 'foto')) {
            if (! empty($kategoriLayanan->foto) && ! str_starts_with($kategoriLayanan->foto, 'images/') && Storage::disk('public')->exists($kategoriLayanan->foto)) {
                Storage::disk('public')->delete($kategoriLayanan->foto);
            }

            $data['foto'] = $request->file('foto')->store('kategori-layanan', 'public');
        }

        $kategoriLayanan->update($data);

        return redirect()
            ->route('kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroy(KategoriLayanan $kategoriLayanan): RedirectResponse
    {
        if (
            Schema::hasTable('paket_layanan')
            && DB::table('paket_layanan')->where('kategori_layanan_id', $kategoriLayanan->id)->exists()
        ) {
            return redirect()
                ->route('kategori-layanan.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki paket layanan.');
        }

        if (! empty($kategoriLayanan->foto) && ! str_starts_with($kategoriLayanan->foto, 'images/') && Storage::disk('public')->exists($kategoriLayanan->foto)) {
            Storage::disk('public')->delete($kategoriLayanan->foto);
        }

        $kategoriLayanan->delete();

        return redirect()
            ->route('kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }

    public function photo(KategoriLayanan $kategoriLayanan): Response
    {
        abort_if(empty($kategoriLayanan->foto), 404);

        if (str_starts_with($kategoriLayanan->foto, 'images/')) {
            $full = public_path($kategoriLayanan->foto);
            abort_unless(is_file($full), 404);

            return response()->file($full);
        }

        abort_unless(Storage::disk('public')->exists($kategoriLayanan->foto), 404);

        return Storage::disk('public')->response($kategoriLayanan->foto);
    }

    private function validateKategori(Request $request, ?KategoriLayanan $kategoriLayanan = null): array
    {
        return $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_layanan', 'nama_kategori')->ignore($kategoriLayanan?->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
            'foto.image' => 'File yang diunggah harus berupa gambar/foto.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);
    }
}
