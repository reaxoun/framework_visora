<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('paket_layanan')) {
            Schema::create('paket_layanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kategori_layanan_id')
                    ->constrained('kategori_layanan')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama_paket', 150);
                $table->text('deskripsi')->nullable();
                $table->decimal('harga', 12, 2);
                $table->integer('estimasi_hari');
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_layanan');
    }
};
