<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PaketLayananController extends Controller
{
    public function index(Request $request): View
    {
        $query = PaketLayanan::query()->with('kategori');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_layanan_id')) {
            $query->where('kategori_layanan_id', $request->query('kategori_layanan_id'));
        }

        if (in_array($request->query('status'), ['aktif', 'nonaktif'], true)) {
            $query->where('status', $request->query('status'));
        }

        $pakets = $query->latest('id')->paginate(10)->withQueryString();
        $kategoris = KategoriLayanan::orderBy('nama_kategori')->get();

        return view('paket_layanan.index', [
            'pakets' => $pakets,
            'kategoris' => $kategoris,
            'role' => 'admin',
        ]);
    }

    public function create(): View
    {
        return view('paket_layanan.create', [
            'kategoris' => KategoriLayanan::orderBy('nama_kategori')->get(),
            'role' => 'admin',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePaket($request);

        PaketLayanan::create($validated);

        return redirect()
            ->route('paket-layanan.index')
            ->with('success', 'Paket layanan berhasil ditambahkan.');
    }

    public function edit(PaketLayanan $paketLayanan): View
    {
        return view('paket_layanan.edit', [
            'paket' => $paketLayanan,
            'kategoris' => KategoriLayanan::orderBy('nama_kategori')->get(),
            'role' => 'admin',
        ]);
    }

    public function update(Request $request, PaketLayanan $paketLayanan): RedirectResponse
    {
        $validated = $this->validatePaket($request);

        $paketLayanan->update($validated);

        return redirect()
            ->route('paket-layanan.index')
            ->with('success', 'Paket layanan berhasil diperbarui.');
    }

    public function destroy(PaketLayanan $paketLayanan): RedirectResponse
    {
        if (
            Schema::hasTable('pemesanan')
            && DB::table('pemesanan')->where('paket_layanan_id', $paketLayanan->id)->exists()
        ) {
            return redirect()
                ->route('paket-layanan.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah digunakan pada pemesanan.');
        }

        $paketLayanan->delete();

        return redirect()
            ->route('paket-layanan.index')
            ->with('success', 'Paket layanan berhasil dihapus.');
    }

    private function validatePaket(Request $request): array
    {
        return $request->validate([
            'kategori_layanan_id' => ['required', 'integer', 'exists:kategori_layanan,id'],
            'nama_paket' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'estimasi_hari' => ['required', 'integer', 'min:1', 'max:365'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'kategori_layanan_id.required' => 'Kategori layanan wajib dipilih.',
            'kategori_layanan_id.exists' => 'Kategori layanan tidak ditemukan.',
            'nama_paket.required' => 'Nama paket wajib diisi.',
            'nama_paket.max' => 'Nama paket maksimal 150 karakter.',
            'harga.required' => 'Harga paket wajib diisi.',
            'harga.numeric' => 'Harga paket harus berupa angka.',
            'harga.min' => 'Harga paket tidak boleh negatif.',
            'estimasi_hari.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimasi_hari.integer' => 'Estimasi pengerjaan harus berupa angka hari.',
            'estimasi_hari.min' => 'Estimasi pengerjaan minimal 1 hari.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);
    }
}
