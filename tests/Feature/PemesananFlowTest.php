<?php

namespace Tests\Feature;

use App\Models\AddonLayanan;
use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemesananFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_customer_can_order_paket_with_matching_and_general_addons(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $video = KategoriLayanan::create(['nama_kategori' => 'Video Editing', 'status' => 'aktif']);
        $desain = KategoriLayanan::create(['nama_kategori' => 'Desain Grafis', 'status' => 'aktif']);

        $paketVideo = PaketLayanan::create([
            'kategori_layanan_id' => $video->id,
            'nama_paket' => 'Video Reels',
            'harga' => 150000,
            'estimasi_hari' => 3,
            'status' => 'aktif',
        ]);

        $addonUmum = AddonLayanan::create([
            'kategori_layanan_id' => null,
            'nama_addon' => 'Ekspres 24 Jam',
            'harga' => 75000,
            'status' => 'aktif',
        ]);

        $addonVideo = AddonLayanan::create([
            'kategori_layanan_id' => $video->id,
            'nama_addon' => 'Subtitle Video',
            'harga' => 50000,
            'status' => 'aktif',
        ]);

        $addonDesain = AddonLayanan::create([
            'kategori_layanan_id' => $desain->id,
            'nama_addon' => 'Source File PSD',
            'harga' => 100000,
            'status' => 'aktif',
        ]);

        // Menolak add-on dari kategori yang berbeda
        $this->actingAs($user)
            ->post(route('pemesanan.store'), [
                'paket_layanan_id' => $paketVideo->id,
                'brief' => 'Edit video reels produk',
                'deadline' => now()->addDays(5)->toDateString(),
                'addon_ids' => [$addonDesain->id],
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pemesanan', 0);

        // Menerima paket + add-on kategori yang cocok + add-on umum
        $this->actingAs($user)
            ->post(route('pemesanan.store'), [
                'paket_layanan_id' => $paketVideo->id,
                'brief' => 'Edit video reels produk skincare',
                'deadline' => now()->addDays(5)->toDateString(),
                'addon_ids' => [$addonUmum->id, $addonVideo->id],
            ])
            ->assertRedirect(route('dashboard.user'));

        $this->assertDatabaseHas('pemesanan', [
            'user_id' => $user->id,
            'paket_layanan_id' => $paketVideo->id,
            'harga_paket' => 150000,
            'total_harga' => 275000,
        ]);

        $this->assertDatabaseCount('pemesanan_addon', 2);

        $this->actingAs($user)
            ->get(route('dashboard.user'))
            ->assertOk()
            ->assertSee('Video Reels')
            ->assertSee('Ekspres 24 Jam')
            ->assertSee('Subtitle Video');
    }
}
