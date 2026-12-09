<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriLayananController extends Controller
{
    private const ALLOWED_KATEGORI = [
        'Video Editing',
        'Desain Grafis',
    ];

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
        $validated = $this->validateKategori($request, null, false);

        KategoriLayanan::updateOrCreate(
            ['nama_kategori' => $validated['nama_kategori']],
            [
                'deskripsi' => $validated['deskripsi'] ?? null,
                'status' => $validated['status'],
            ]
        );

        return redirect()
            ->route('kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil disimpan.');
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
        $validated = $this->validateKategori($request, $kategoriLayanan, true);

        $kategoriLayanan->update($validated);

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

        $kategoriLayanan->delete();

        return redirect()
            ->route('kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }

    private function validateKategori(Request $request, ?KategoriLayanan $kategoriLayanan, bool $checkUnique): array
    {
        $namaRules = [
            'required',
            'string',
            Rule::in(self::ALLOWED_KATEGORI),
        ];

        if ($checkUnique) {
            $namaRules[] = Rule::unique('kategori_layanan', 'nama_kategori')->ignore($kategoriLayanan?->id);
        }

        return $request->validate([
            'nama_kategori' => $namaRules,
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_kategori.required' => 'Kategori layanan wajib dipilih.',
            'nama_kategori.in' => 'Kategori harus dipilih antara Video Editing atau Desain Grafis.',
            'nama_kategori.unique' => 'Kategori tersebut sudah terdaftar.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);
    }
}
