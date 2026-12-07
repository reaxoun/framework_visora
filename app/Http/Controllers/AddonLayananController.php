<?php

namespace App\Http\Controllers;

use App\Models\AddonLayanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AddonLayananController extends Controller
{
    public function index(Request $request): View
    {
        $query = AddonLayanan::query();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_addon', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (in_array($request->query('status'), ['aktif', 'nonaktif'], true)) {
            $query->where('status', $request->query('status'));
        }

        $addons = $query->latest('id')->paginate(10)->withQueryString();

        return view('addon_layanan.index', [
            'addons' => $addons,
            'role' => 'admin',
        ]);
    }

    public function create(): View
    {
        return view('addon_layanan.create', [
            'role' => 'admin',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAddon($request);

        AddonLayanan::create($validated);

        return redirect()
            ->route('addon-layanan.index')
            ->with('success', 'Add-on layanan berhasil ditambahkan.');
    }

    public function edit(AddonLayanan $addonLayanan): View
    {
        return view('addon_layanan.edit', [
            'addon' => $addonLayanan,
            'role' => 'admin',
        ]);
    }

    public function update(Request $request, AddonLayanan $addonLayanan): RedirectResponse
    {
        $validated = $this->validateAddon($request);

        $addonLayanan->update($validated);

        return redirect()
            ->route('addon-layanan.index')
            ->with('success', 'Add-on layanan berhasil diperbarui.');
    }

    public function destroy(AddonLayanan $addonLayanan): RedirectResponse
    {
        if (
            Schema::hasTable('pemesanan_addon')
            && DB::table('pemesanan_addon')->where('addon_layanan_id', $addonLayanan->id)->exists()
        ) {
            return redirect()
                ->route('addon-layanan.index')
                ->with('error', 'Add-on tidak dapat dihapus karena sudah digunakan pada pemesanan.');
        }

        $addonLayanan->delete();

        return redirect()
            ->route('addon-layanan.index')
            ->with('success', 'Add-on layanan berhasil dihapus.');
    }

    private function validateAddon(Request $request): array
    {
        return $request->validate([
            'nama_addon' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_addon.required' => 'Nama add-on wajib diisi.',
            'nama_addon.max' => 'Nama add-on maksimal 150 karakter.',
            'harga.required' => 'Harga add-on wajib diisi.',
            'harga.numeric' => 'Harga add-on harus berupa angka.',
            'harga.min' => 'Harga add-on tidak boleh negatif.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);
    }
}
