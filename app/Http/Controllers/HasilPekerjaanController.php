<?php

namespace App\Http\Controllers;

use App\Models\HasilPekerjaan;
use App\Models\Pengerjaan;
use App\Models\ProgresPengerjaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HasilPekerjaanController extends Controller
{
    public function index(): View
    {
        $daftarPengerjaan = collect();

        if (Schema::hasTable('pengerjaan') && Schema::hasTable('penugasan')) {
            $daftarPengerjaan = DB::table('pengerjaan')
                ->join('penugasan', 'penugasan.id', '=', 'pengerjaan.penugasan_id')
                ->leftJoin('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
                ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
                ->where('penugasan.eksekutor_id', auth()->id())
                ->select(
                    'pengerjaan.*',
                    'penugasan.pemesanan_id',
                    'pemesanan.deadline',
                    'paket_layanan.nama_paket'
                )
                ->orderByDesc('pengerjaan.id')
                ->get();

            if ($daftarPengerjaan->isNotEmpty() && Schema::hasTable('hasil_pekerjaan')) {
                $counts = DB::table('hasil_pekerjaan')
                    ->whereIn('pengerjaan_id', $daftarPengerjaan->pluck('id'))
                    ->select('pengerjaan_id', DB::raw('COUNT(*) as total'))
                    ->groupBy('pengerjaan_id')
                    ->pluck('total', 'pengerjaan_id');

                $daftarPengerjaan->each(fn ($p) => $p->jumlah_file = $counts->get($p->id, 0));
            }
        }

        return view('hasil_pekerjaan.index', compact('daftarPengerjaan'));
    }

    public function show(int $pengerjaanId): View
    {
        $detail = $this->findAuthorizedPengerjaan($pengerjaanId);
        $hasilList = HasilPekerjaan::where('pengerjaan_id', $pengerjaanId)
            ->orderByDesc('versi')
            ->get();

        return view('hasil_pekerjaan.show', compact('detail', 'hasilList'));
    }

    public function store(Request $request, int $pengerjaanId): RedirectResponse
    {
        $detail = $this->findAuthorizedPengerjaan($pengerjaanId);

        $validated = $request->validate([
            'file_hasil' => ['required', 'file', 'max:51200'],
            'status_hasil' => ['required', 'in:draft,revisi,final'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'file_hasil.required' => 'File hasil pekerjaan wajib dipilih.',
            'file_hasil.file' => 'Unggahan harus berupa file yang valid.',
            'file_hasil.max' => 'Ukuran file maksimal 50 MB.',
            'status_hasil.required' => 'Status hasil wajib dipilih.',
        ]);

        $uploaded = $request->file('file_hasil');
        $storedPath = $uploaded->store('hasil-pekerjaan', 'public');
        $namaAsli = $uploaded->getClientOriginalName();
        $mime = $uploaded->getClientMimeType();
        $size = $uploaded->getSize();

        DB::transaction(function () use ($detail, $pengerjaanId, $validated, $storedPath, $namaAsli, $mime, $size) {
            $versiBaru = ((int) HasilPekerjaan::where('pengerjaan_id', $pengerjaanId)->max('versi')) + 1;

            HasilPekerjaan::create([
                'pengerjaan_id' => $pengerjaanId,
                'nama_file' => $namaAsli,
                'path_file' => $storedPath,
                'tipe_file' => $mime,
                'ukuran_file' => $size,
                'versi' => $versiBaru,
                'status_hasil' => $validated['status_hasil'],
                'keterangan' => $validated['keterangan'] ?? null,
                'tanggal_upload' => now(),
            ]);

            if ($validated['status_hasil'] === 'final') {
                Pengerjaan::where('id', $pengerjaanId)->update([
                    'status_pengerjaan' => 'selesai',
                    'tanggal_selesai' => now(),
                ]);

                $lastPct = ProgresPengerjaan::where('pengerjaan_id', $pengerjaanId)->orderByDesc('id')->value('persentase');
                if ((int) $lastPct < 100) {
                    ProgresPengerjaan::create([
                        'pengerjaan_id' => $pengerjaanId,
                        'persentase' => 100,
                        'keterangan' => 'Hasil pekerjaan final telah diunggah.',
                        'tanggal_progres' => now(),
                    ]);
                }

                DB::table('penugasan')
                    ->where('id', $detail->penugasan_id)
                    ->update([
                        'status_penugasan' => 'selesai',
                        'updated_at' => now(),
                    ]);

                if (Schema::hasTable('pemesanan')) {
                    DB::table('pemesanan')
                        ->where('id', $detail->pemesanan_id)
                        ->update([
                            'status' => 'selesai',
                            'updated_at' => now(),
                        ]);
                }
            }
        });

        return redirect()
            ->route('hasil-pekerjaan.show', $pengerjaanId)
            ->with('success', 'Hasil pekerjaan berhasil diunggah.');
    }

    public function destroy(int $hasilId): RedirectResponse
    {
        $hasil = HasilPekerjaan::findOrFail($hasilId);
        $this->findAuthorizedPengerjaan($hasil->pengerjaan_id);

        if (Storage::disk('public')->exists($hasil->path_file)) {
            Storage::disk('public')->delete($hasil->path_file);
        }

        $pengerjaanId = $hasil->pengerjaan_id;
        $hasil->delete();

        return redirect()
            ->route('hasil-pekerjaan.show', $pengerjaanId)
            ->with('success', 'File hasil pekerjaan berhasil dihapus.');
    }

    public function download(int $hasilId): StreamedResponse
    {
        $row = DB::table('hasil_pekerjaan')
            ->join('pengerjaan', 'pengerjaan.id', '=', 'hasil_pekerjaan.pengerjaan_id')
            ->join('penugasan', 'penugasan.id', '=', 'pengerjaan.penugasan_id')
            ->join('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
            ->where('hasil_pekerjaan.id', $hasilId)
            ->select(
                'hasil_pekerjaan.*',
                'penugasan.eksekutor_id',
                'pemesanan.user_id'
            )
            ->first();

        abort_if(! $row, 404);

        $user = auth()->user();
        $authorized = $user->role === 'admin'
            || ((int) $row->eksekutor_id === (int) $user->id)
            || ((int) $row->user_id === (int) $user->id);

        abort_unless($authorized, 403, 'Anda tidak berhak mengunduh file hasil pekerjaan ini.');
        abort_unless(Storage::disk('public')->exists($row->path_file), 404, 'File tidak ditemukan di penyimpanan.');

        return Storage::disk('public')->download($row->path_file, $row->nama_file);
    }

    private function findAuthorizedPengerjaan(int $pengerjaanId): object
    {
        $detail = DB::table('pengerjaan')
            ->join('penugasan', 'penugasan.id', '=', 'pengerjaan.penugasan_id')
            ->leftJoin('pemesanan', 'pemesanan.id', '=', 'penugasan.pemesanan_id')
            ->leftJoin('paket_layanan', 'paket_layanan.id', '=', 'pemesanan.paket_layanan_id')
            ->where('pengerjaan.id', $pengerjaanId)
            ->select(
                'pengerjaan.*',
                'penugasan.eksekutor_id',
                'penugasan.pemesanan_id',
                'pemesanan.brief',
                'pemesanan.deadline',
                'paket_layanan.nama_paket'
            )
            ->first();

        abort_if(! $detail, 404);
        abort_if((int) $detail->eksekutor_id !== (int) auth()->id(), 403, 'Anda tidak memiliki akses ke pengerjaan ini.');

        return $detail;
    }
}
