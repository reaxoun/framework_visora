<?php

namespace Tests\Feature;

use App\Models\KategoriLayanan;
use App\Models\PaketLayanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriLayananTest extends TestCase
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

    public function test_index_displays_and_filters_kategori(): void
    {
        KategoriLayanan::create([
            'nama_kategori' => 'Video Editing',
            'deskripsi' => 'Jasa video',
            'status' => 'aktif',
        ]);

        KategoriLayanan::create([
            'nama_kategori' => 'Desain Grafis',
            'deskripsi' => 'Jasa desain',
            'status' => 'nonaktif',
        ]);

        $this->get(route('kategori-layanan.index'))
            ->assertOk()
            ->assertSee('Video Editing')
            ->assertSee('Desain Grafis');

        $this->get(route('kategori-layanan.index', ['q' => 'Video', 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Video Editing')
            ->assertDontSee('Jasa desain');
    }

    public function test_can_create_and_update_allowed_kategori_and_rejects_other_names(): void
    {
        $this->get(route('kategori-layanan.create'))->assertOk();

        // Menolak nama di luar opsi Video Editing / Desain Grafis
        $this->post(route('kategori-layanan.store'), [
            'nama_kategori' => 'Fotografi Bebas',
            'deskripsi' => 'Tidak diizinkan',
            'status' => 'aktif',
        ])->assertSessionHasErrors('nama_kategori');

        $this->post(route('kategori-layanan.store'), [
            'nama_kategori' => 'Desain Grafis',
            'deskripsi' => 'Logo dan poster',
            'status' => 'aktif',
        ])->assertRedirect(route('kategori-layanan.index'));

        $kategori = KategoriLayanan::where('nama_kategori', 'Desain Grafis')->firstOrFail();

        $this->put(route('kategori-layanan.update', $kategori), [
            'nama_kategori' => 'Desain Grafis',
            'deskripsi' => 'Identitas visual brand & poster promosi',
            'status' => 'nonaktif',
        ])->assertRedirect(route('kategori-layanan.index'));

        $this->assertDatabaseHas('kategori_layanan', [
            'id' => $kategori->id,
            'nama_kategori' => 'Desain Grafis',
            'deskripsi' => 'Identitas visual brand & poster promosi',
            'status' => 'nonaktif',
        ]);
    }

    public function test_cannot_delete_kategori_that_has_paket(): void
    {
        $kategori = KategoriLayanan::create([
            'nama_kategori' => 'Video Editing',
            'deskripsi' => null,
            'status' => 'aktif',
        ]);

        PaketLayanan::create([
            'kategori_layanan_id' => $kategori->id,
            'nama_paket' => 'Video Reels',
            'deskripsi' => null,
            'harga' => 150000,
            'estimasi_hari' => 3,
            'status' => 'aktif',
        ]);

        $this->delete(route('kategori-layanan.destroy', $kategori))
            ->assertRedirect(route('kategori-layanan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori_layanan', ['id' => $kategori->id]);
    }

    public function test_can_delete_unused_kategori(): void
    {
        $kategori = KategoriLayanan::create([
            'nama_kategori' => 'Desain Grafis',
            'deskripsi' => null,
            'status' => 'aktif',
        ]);

        $this->delete(route('kategori-layanan.destroy', $kategori))
            ->assertRedirect(route('kategori-layanan.index'));

        $this->assertDatabaseMissing('kategori_layanan', ['id' => $kategori->id]);
    }
}
