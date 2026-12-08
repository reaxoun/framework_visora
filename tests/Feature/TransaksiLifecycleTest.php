<?php

namespace Tests\Feature;

use App\Models\AddonLayanan;
use App\Models\HasilPekerjaan;
use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use App\Models\Pengerjaan;
use App\Models\Penugasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransaksiLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_full_t1_to_t5_business_transaction_lifecycle(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $userLain = User::factory()->create(['role' => 'user']);
        $eksekutor1 = User::factory()->create(['role' => 'eksekutor']);
        $eksekutor2 = User::factory()->create(['role' => 'eksekutor']);

        $kategori = KategoriLayanan::create(['nama_kategori' => 'Video Editing', 'status' => 'aktif']);
        $paket = PaketLayanan::create([
            'kategori_layanan_id' => $kategori->id,
            'nama_paket' => 'Video Promosi Produk',
            'harga' => 350000,
            'estimasi_hari' => 5,
            'status' => 'aktif',
        ]);
        $addon = AddonLayanan::create([
            'kategori_layanan_id' => $kategori->id,
            'nama_addon' => 'Subtitle Inggris',
            'harga' => 50000,
            'status' => 'aktif',
        ]);

        // T1: User membuat pemesanan
        $this->actingAs($user)
            ->post(route('pemesanan.store'), [
                'paket_layanan_id' => $paket->id,
                'brief' => 'Video promosi parfum 60 detik',
                'deadline' => now()->addDays(5)->toDateString(),
                'addon_ids' => [$addon->id],
            ])
            ->assertRedirect(route('dashboard.user'));

        $pemesanan = DB::table('pemesanan')->first();
        $this->assertNotNull($pemesanan);
        $this->assertEquals(400000, (float) $pemesanan->total_harga);

        // T2: Admin menugaskan ke Eksekutor 1
        $this->actingAs($admin)
            ->post(route('penugasan.store'), [
                'pemesanan_id' => $pemesanan->id,
                'eksekutor_id' => $eksekutor1->id,
                'catatan_admin' => 'Utamakan kualitas audio',
            ])
            ->assertRedirect(route('penugasan.index'));

        $penugasan1 = Penugasan::first();
        $this->assertEquals('dalam_penugasan', DB::table('pemesanan')->where('id', $pemesanan->id)->value('status'));

        // T3: Eksekutor 1 menolak pesanan -> status pesanan kembali menunggu_penugasan
        $this->actingAs($eksekutor1)
            ->post(route('penerimaan-pesanan.store', $penugasan1->id), [
                'status_penerimaan' => 'ditolak',
                'alasan' => 'Sedang menangani proyek lain',
            ])
            ->assertRedirect(route('penerimaan-pesanan.index'));

        $this->assertEquals('menunggu_penugasan', DB::table('pemesanan')->where('id', $pemesanan->id)->value('status'));

        // T2 ulang: Admin menugaskan ke Eksekutor 2
        $this->actingAs($admin)
            ->post(route('penugasan.store'), [
                'pemesanan_id' => $pemesanan->id,
                'eksekutor_id' => $eksekutor2->id,
                'catatan_admin' => 'Pengalihan tugas',
            ])
            ->assertRedirect(route('penugasan.index'));

        $penugasan2 = Penugasan::latest('id')->first();

        // T3: Eksekutor 2 menerima pesanan
        $this->actingAs($eksekutor2)
            ->post(route('penerimaan-pesanan.store', $penugasan2->id), [
                'status_penerimaan' => 'diterima',
                'alasan' => 'Siap kerjakan',
            ])
            ->assertRedirect(route('penerimaan-pesanan.index'));

        // T4: Eksekutor 2 memulai pengerjaan & update progres 60%
        $this->actingAs($eksekutor2)
            ->post(route('pengerjaan-pesanan.start', $penugasan2->id))
            ->assertRedirect(route('pengerjaan-pesanan.show', $penugasan2->id));

        $this->assertEquals('dikerjakan', DB::table('pemesanan')->where('id', $pemesanan->id)->value('status'));

        $this->actingAs($eksekutor2)
            ->post(route('pengerjaan-pesanan.progres', $penugasan2->id), [
                'persentase' => 60,
                'status_pengerjaan' => 'dikerjakan',
                'keterangan' => 'Rough cut dan musik selesai',
            ])
            ->assertRedirect(route('pengerjaan-pesanan.show', $penugasan2->id));

        $pengerjaan = Pengerjaan::where('penugasan_id', $penugasan2->id)->firstOrFail();

        // T5: Eksekutor 2 mengunggah hasil akhir (final)
        $file = UploadedFile::fake()->create('video-promosi-final.mp4', 1024, 'video/mp4');

        $this->actingAs($eksekutor2)
            ->post(route('hasil-pekerjaan.store', $pengerjaan->id), [
                'file_hasil' => $file,
                'status_hasil' => 'final',
                'keterangan' => 'Hasil final 1080p',
            ])
            ->assertRedirect(route('hasil-pekerjaan.show', $pengerjaan->id));

        $hasil = HasilPekerjaan::where('pengerjaan_id', $pengerjaan->id)->firstOrFail();
        $this->assertEquals(1, $hasil->versi);
        $this->assertEquals('selesai', DB::table('pemesanan')->where('id', $pemesanan->id)->value('status'));
        $this->assertEquals('selesai', Penugasan::find($penugasan2->id)->status_penugasan);

        // User pemilik pesanan & Admin bisa mengunduh hasil, sedangkan User lain ditolak (403)
        $this->actingAs($user)
            ->get(route('hasil-pekerjaan.download', $hasil->id))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('hasil-pekerjaan.download', $hasil->id))
            ->assertOk();

        $this->actingAs($userLain)
            ->get(route('hasil-pekerjaan.download', $hasil->id))
            ->assertForbidden();
    }
}
