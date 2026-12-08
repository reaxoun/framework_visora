<?php

namespace Tests\Feature;

use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PaketLayananTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private KategoriLayanan $kategori;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kategori = KategoriLayanan::create([
            'nama_kategori' => 'Video Editing',
            'deskripsi' => 'Layanan video',
            'status' => 'aktif',
        ]);
        $this->actingAs($this->admin);
    }

    public function test_index_displays_and_filters_paket(): void
    {
        PaketLayanan::create([
            'kategori_layanan_id' => $this->kategori->id,
            'nama_paket' => 'Video Reels / TikTok',
            'deskripsi' => 'Konten pendek',
            'harga' => 150000,
            'estimasi_hari' => 3,
            'status' => 'aktif',
        ]);

        PaketLayanan::create([
            'kategori_layanan_id' => $this->kategori->id,
            'nama_paket' => 'Video Dokumenter',
            'deskripsi' => 'Panjang',
            'harga' => 900000,
            'estimasi_hari' => 10,
            'status' => 'nonaktif',
        ]);

        $this->get(route('paket-layanan.index'))
            ->assertOk()
            ->assertSee('Video Reels / TikTok')
            ->assertSee('Video Dokumenter');

        $this->get(route('paket-layanan.index', ['q' => 'Reels', 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Video Reels / TikTok')
            ->assertDontSee('Video Dokumenter');
    }

    public function test_can_create_update_and_delete_paket(): void
    {
        $this->get(route('paket-layanan.create'))->assertOk();

        $this->post(route('paket-layanan.store'), [
            'kategori_layanan_id' => $this->kategori->id,
            'nama_paket' => 'Video Promosi Produk',
            'deskripsi' => 'Iklan produk',
            'harga' => 350000,
            'estimasi_hari' => 5,
            'status' => 'aktif',
        ])->assertRedirect(route('paket-layanan.index'));

        $paket = PaketLayanan::where('nama_paket', 'Video Promosi Produk')->firstOrFail();

        $this->put(route('paket-layanan.update', $paket), [
            'kategori_layanan_id' => $this->kategori->id,
            'nama_paket' => 'Video Promosi Produk Pro',
            'deskripsi' => 'Iklan produk + motion',
            'harga' => 450000,
            'estimasi_hari' => 6,
            'status' => 'aktif',
        ])->assertRedirect(route('paket-layanan.index'));

        $this->assertDatabaseHas('paket_layanan', [
            'id' => $paket->id,
            'nama_paket' => 'Video Promosi Produk Pro',
            'harga' => 450000,
        ]);

        $this->delete(route('paket-layanan.destroy', $paket))
            ->assertRedirect(route('paket-layanan.index'));

        $this->assertDatabaseMissing('paket_layanan', ['id' => $paket->id]);
    }

    public function test_cannot_delete_paket_used_in_pemesanan(): void
    {
        $paket = PaketLayanan::create([
            'kategori_layanan_id' => $this->kategori->id,
            'nama_paket' => 'Desain Logo',
            'deskripsi' => null,
            'harga' => 250000,
            'estimasi_hari' => 4,
            'status' => 'aktif',
        ]);

        DB::table('pemesanan')->insert([
            'user_id' => $this->admin->id,
            'paket_layanan_id' => $paket->id,
            'brief' => 'Brief logo',
            'deadline' => now()->addDays(4)->toDateString(),
            'harga_paket' => 250000,
            'total_harga' => 250000,
            'status' => 'menunggu_penugasan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->delete(route('paket-layanan.destroy', $paket))
            ->assertRedirect(route('paket-layanan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('paket_layanan', ['id' => $paket->id]);
    }
}
