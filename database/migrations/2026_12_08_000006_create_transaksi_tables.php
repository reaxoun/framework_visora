<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('penugasan')) {
            Schema::create('penugasan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pemesanan_id')->constrained('pemesanan')->restrictOnDelete()->cascadeOnUpdate();
                $table->foreignId('admin_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
                $table->foreignId('eksekutor_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
                $table->dateTime('tanggal_penugasan')->useCurrent();
                $table->enum('status_penugasan', ['menunggu_respon', 'diterima', 'ditolak', 'aktif', 'selesai'])
                    ->default('menunggu_respon');
                $table->text('catatan_admin')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pengerjaan')) {
            Schema::create('pengerjaan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('penugasan_id')
                    ->unique('uq_pengerjaan_penugasan')
                    ->constrained('penugasan')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->dateTime('tanggal_mulai')->nullable();
                $table->dateTime('tanggal_selesai')->nullable();
                $table->enum('status_pengerjaan', ['belum_dimulai', 'dikerjakan', 'menunggu_revisi', 'selesai'])
                    ->default('belum_dimulai');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('progres_pengerjaan')) {
            Schema::create('progres_pengerjaan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengerjaan_id')->constrained('pengerjaan')->restrictOnDelete()->cascadeOnUpdate();
                $table->unsignedTinyInteger('persentase');
                $table->text('keterangan')->nullable();
                $table->dateTime('tanggal_progres')->useCurrent();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('hasil_pekerjaan')) {
            Schema::create('hasil_pekerjaan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengerjaan_id')->constrained('pengerjaan')->restrictOnDelete()->cascadeOnUpdate();
                $table->string('nama_file', 255);
                $table->string('path_file', 500);
                $table->string('tipe_file', 100)->nullable();
                $table->unsignedBigInteger('ukuran_file')->nullable();
                $table->integer('versi')->default(1);
                $table->enum('status_hasil', ['draft', 'final', 'revisi'])->default('draft');
                $table->text('keterangan')->nullable();
                $table->dateTime('tanggal_upload')->useCurrent();
                $table->timestamps();
                $table->unique(['pengerjaan_id', 'versi'], 'uq_hasil_versi');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_pekerjaan');
        Schema::dropIfExists('progres_pengerjaan');
        Schema::dropIfExists('pengerjaan');
        Schema::dropIfExists('penugasan');
    }
};
