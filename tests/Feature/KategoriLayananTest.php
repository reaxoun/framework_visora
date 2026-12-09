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
            'nama_kategori' => 'Animasi 3D',
            'deskripsi' => 'Jasa animasi',
            'status' => 'nonaktif',
        ]);

        $this->get(route('kategori-layanan.index'))
            ->assertOk()
            ->assertSee('Video Editing')
            ->assertSee('Animasi 3D');

        $this->get(route('kategori-layanan.index', ['q' => 'Video', 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Video Editing')
            ->assertDontSee('Animasi 3D');
    }

    public function test_can_create_and_update_custom_kategori(): void
    {
        $this->get(route('kategori-layanan.create'))->assertOk();

        $this->post(route('kategori-layanan.store'), [
            'nama_kategori' => 'Motion Graphic',
            'deskripsi' => 'Animasi logo dan bumper video',
            'status' => 'aktif',
        ])->assertRedirect(route('kategori-layanan.index'));

        $kategori = KategoriLayanan::where('nama_kategori', 'Motion Graphic')->firstOrFail();

        $this->put(route('kategori-layanan.update', $kategori), [
            'nama_kategori' => 'Motion Graphic & 3D',
            'deskripsi' => 'Animasi 2D dan 3D',
            'status' => 'nonaktif',
        ])->assertRedirect(route('kategori-layanan.index'));

        $this->assertDatabaseHas('kategori_layanan', [
            'id' => $kategori->id,
            'nama_kategori' => 'Motion Graphic & 3D',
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
            'nama_kategori' => 'Fotografi Produk',
            'deskripsi' => null,
            'status' => 'aktif',
        ]);

        $this->delete(route('kategori-layanan.destroy', $kategori))
            ->assertRedirect(route('kategori-layanan.index'));

        $this->assertDatabaseMissing('kategori_layanan', ['id' => $kategori->id]);
    }

    public function test_can_upload_and_serve_kategori_photo(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $foto = \Illuminate\Http\UploadedFile::fake()->createWithContent('poster-motion.png', $pngBytes);

        $this->post(route('kategori-layanan.store'), [
            'nama_kategori' => 'Motion Graphic',
            'deskripsi' => 'Layanan motion graphic & bumper',
            'foto' => $foto,
            'status' => 'aktif',
        ])->assertRedirect(route('kategori-layanan.index'));

        $kategori = KategoriLayanan::where('nama_kategori', 'Motion Graphic')->firstOrFail();
        $this->assertNotNull($kategori->foto);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($kategori->foto);

        $this->get(route('kategori-layanan.photo', $kategori))
            ->assertOk();
    }
}
