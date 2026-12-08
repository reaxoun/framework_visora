<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PenerimaanPesananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createEksekutor(): User
    {
        return User::factory()->create(['role' => 'eksekutor']);
    }

    public function test_index_handles_missing_penugasan_table_gracefully(): void
    {
        $eksekutor = $this->createEksekutor();

        $this->actingAs($eksekutor)
            ->get(route('penerimaan-pesanan.index'))
            ->assertOk()
            ->assertSee('Penerimaan Pesanan');
    }

    public function test_eksekutor_can_accept_penugasan(): void
    {
        $this->createPenugasanSchema();
        $eksekutor = $this->createEksekutor();

        $penugasanId = $this->seedPenugasan($eksekutor->id);

        $this->actingAs($eksekutor)
            ->get(route('penerimaan-pesanan.index'))
            ->assertOk()
            ->assertSee('Penugasan #' . $penugasanId);

        $this->actingAs($eksekutor)
            ->get(route('penerimaan-pesanan.show', $penugasanId))
            ->assertOk()
            ->assertSee('Detail Penugasan #' . $penugasanId);

        $response = $this->actingAs($eksekutor)
            ->post(route('penerimaan-pesanan.store', $penugasanId), [
                'status_penerimaan' => 'diterima',
                'alasan' => 'Siap dikerjakan sesuai deadline.',
            ]);

        $response->assertRedirect(route('penerimaan-pesanan.index'));
        $this->assertDatabaseHas('penerimaan_pesanan', [
            'penugasan_id' => $penugasanId,
            'status_penerimaan' => 'diterima',
        ]);
        $this->assertDatabaseHas('penugasan', [
            'id' => $penugasanId,
            'status_penugasan' => 'diterima',
        ]);
    }

    public function test_rejecting_penugasan_requires_alasan(): void
    {
        $this->createPenugasanSchema();
        $eksekutor = $this->createEksekutor();
        $penugasanId = $this->seedPenugasan($eksekutor->id);

        $this->actingAs($eksekutor)
            ->post(route('penerimaan-pesanan.store', $penugasanId), [
                'status_penerimaan' => 'ditolak',
                'alasan' => '',
            ])
            ->assertSessionHasErrors('alasan');

        $this->actingAs($eksekutor)
            ->post(route('penerimaan-pesanan.store', $penugasanId), [
                'status_penerimaan' => 'ditolak',
                'alasan' => 'Jadwal penuh minggu ini.',
            ])
            ->assertRedirect(route('penerimaan-pesanan.index'));

        $this->assertDatabaseHas('penerimaan_pesanan', [
            'penugasan_id' => $penugasanId,
            'status_penerimaan' => 'ditolak',
            'alasan' => 'Jadwal penuh minggu ini.',
        ]);
        $this->assertDatabaseHas('penugasan', [
            'id' => $penugasanId,
            'status_penugasan' => 'ditolak',
        ]);
    }

    public function test_cannot_respond_twice_to_same_penugasan(): void
    {
        $this->createPenugasanSchema();
        $eksekutor = $this->createEksekutor();
        $penugasanId = $this->seedPenugasan($eksekutor->id);

        $this->actingAs($eksekutor)->post(route('penerimaan-pesanan.store', $penugasanId), [
            'status_penerimaan' => 'diterima',
        ]);

        $this->actingAs($eksekutor)
            ->post(route('penerimaan-pesanan.store', $penugasanId), [
                'status_penerimaan' => 'ditolak',
                'alasan' => 'Berubah pikiran',
            ])
            ->assertRedirect(route('penerimaan-pesanan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('penerimaan_pesanan', 1);
    }

    public function test_other_eksekutor_cannot_access_or_respond_to_penugasan(): void
    {
        $this->createPenugasanSchema();
        $eksekutorA = $this->createEksekutor();
        $eksekutorB = $this->createEksekutor();
        $penugasanId = $this->seedPenugasan($eksekutorA->id);

        $this->actingAs($eksekutorB)
            ->get(route('penerimaan-pesanan.show', $penugasanId))
            ->assertForbidden();

        $this->actingAs($eksekutorB)
            ->post(route('penerimaan-pesanan.store', $penugasanId), [
                'status_penerimaan' => 'diterima',
            ])
            ->assertForbidden();
    }

    private function createPenugasanSchema(): void
    {
        if (! Schema::hasTable('penugasan')) {
            Schema::create('penugasan', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pemesanan_id');
                $table->unsignedBigInteger('admin_id');
                $table->unsignedBigInteger('eksekutor_id');
                $table->dateTime('tanggal_penugasan')->useCurrent();
                $table->string('status_penugasan')->default('menunggu_respon');
                $table->text('catatan_admin')->nullable();
                $table->timestamps();
            });
        }
    }

    private function seedPenugasan(int $eksekutorId): int
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);
        $kategori = \App\Models\KategoriLayanan::firstOrCreate(
            ['nama_kategori' => 'Video Editing'],
            ['status' => 'aktif']
        );
        $paket = \App\Models\PaketLayanan::create([
            'kategori_layanan_id' => $kategori->id,
            'nama_paket' => 'Video Reels',
            'harga' => 150000,
            'estimasi_hari' => 3,
            'status' => 'aktif',
        ]);
        $pemesananId = DB::table('pemesanan')->insertGetId([
            'user_id' => $customer->id,
            'paket_layanan_id' => $paket->id,
            'brief' => 'Brief tes',
            'deadline' => now()->addDays(5)->toDateString(),
            'harga_paket' => 150000,
            'total_harga' => 150000,
            'status' => 'dalam_penugasan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (int) DB::table('penugasan')->insertGetId([
            'pemesanan_id' => $pemesananId,
            'admin_id' => $admin->id,
            'eksekutor_id' => $eksekutorId,
            'tanggal_penugasan' => now(),
            'status_penugasan' => 'menunggu_respon',
            'catatan_admin' => 'Mohon diprioritaskan.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
