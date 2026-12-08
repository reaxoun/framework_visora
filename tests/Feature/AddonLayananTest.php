<?php

namespace Tests\Feature;

use App\Models\AddonLayanan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AddonLayananTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
    }

    public function test_index_displays_and_filters_addons(): void
    {
        AddonLayanan::create([
            'nama_addon' => 'Revisi Ekspres',
            'deskripsi' => 'Selesai dalam 24 jam',
            'harga' => 75000,
            'status' => 'aktif',
        ]);

        AddonLayanan::create([
            'nama_addon' => 'Source File PSD',
            'deskripsi' => 'File mentahan desain',
            'harga' => 100000,
            'status' => 'nonaktif',
        ]);

        $this->get(route('addon-layanan.index'))
            ->assertOk()
            ->assertSee('Revisi Ekspres')
            ->assertSee('Source File PSD');

        $this->get(route('addon-layanan.index', ['q' => 'Ekspres', 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Revisi Ekspres')
            ->assertDontSee('Source File PSD');
    }

    public function test_can_create_addon_layanan(): void
    {
        $this->get(route('addon-layanan.create'))->assertOk();

        $response = $this->post(route('addon-layanan.store'), [
            'nama_addon' => 'Subtitle Video',
            'deskripsi' => 'Penambahan subtitle Indonesia & Inggris',
            'harga' => 50000,
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('addon-layanan.index'));
        $this->assertDatabaseHas('addon_layanan', [
            'nama_addon' => 'Subtitle Video',
            'harga' => 50000,
            'status' => 'aktif',
        ]);
    }

    public function test_store_validates_required_and_numeric_fields(): void
    {
        $response = $this->post(route('addon-layanan.store'), [
            'nama_addon' => '',
            'harga' => -100,
            'status' => 'invalid',
        ]);

        $response->assertSessionHasErrors(['nama_addon', 'harga', 'status']);
    }

    public function test_can_update_addon_layanan(): void
    {
        $addon = AddonLayanan::create([
            'nama_addon' => 'Color Grading',
            'deskripsi' => 'Dasar',
            'harga' => 80000,
            'status' => 'aktif',
        ]);

        $this->get(route('addon-layanan.edit', $addon))->assertOk();

        $response = $this->put(route('addon-layanan.update', $addon), [
            'nama_addon' => 'Color Grading Pro',
            'deskripsi' => 'Lanjutan',
            'harga' => 150000,
            'status' => 'nonaktif',
        ]);

        $response->assertRedirect(route('addon-layanan.index'));
        $this->assertDatabaseHas('addon_layanan', [
            'id' => $addon->id,
            'nama_addon' => 'Color Grading Pro',
            'harga' => 150000,
            'status' => 'nonaktif',
        ]);
    }

    public function test_can_delete_unused_addon_layanan(): void
    {
        $addon = AddonLayanan::create([
            'nama_addon' => 'Voice Over',
            'deskripsi' => null,
            'harga' => 120000,
            'status' => 'aktif',
        ]);

        $this->delete(route('addon-layanan.destroy', $addon))
            ->assertRedirect(route('addon-layanan.index'));

        $this->assertDatabaseMissing('addon_layanan', ['id' => $addon->id]);
    }

    public function test_cannot_delete_addon_used_in_pemesanan_addon(): void
    {
        $kategori = \App\Models\KategoriLayanan::create([
            'nama_kategori' => 'Video Editing',
            'deskripsi' => null,
            'status' => 'aktif',
        ]);

        $paket = \App\Models\PaketLayanan::create([
            'kategori_layanan_id' => $kategori->id,
            'nama_paket' => 'Video Reels',
            'deskripsi' => null,
            'harga' => 150000,
            'estimasi_hari' => 3,
            'status' => 'aktif',
        ]);

        $addon = AddonLayanan::create([
            'kategori_layanan_id' => $kategori->id,
            'nama_addon' => 'Motion Graphic',
            'deskripsi' => null,
            'harga' => 200000,
            'status' => 'aktif',
        ]);

        $pemesananId = DB::table('pemesanan')->insertGetId([
            'user_id' => $this->admin->id,
            'paket_layanan_id' => $paket->id,
            'brief' => 'Tes brief',
            'deadline' => now()->addDays(5)->toDateString(),
            'harga_paket' => 150000,
            'total_harga' => 350000,
            'status' => 'menunggu_penugasan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pemesanan_addon')->insert([
            'pemesanan_id' => $pemesananId,
            'addon_layanan_id' => $addon->id,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->delete(route('addon-layanan.destroy', $addon))
            ->assertRedirect(route('addon-layanan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('addon_layanan', ['id' => $addon->id]);
    }
}
