<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerimaan_pesanan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penugasan_id')->unique('uq_penerimaan_penugasan');
            $table->enum('status_penerimaan', ['diterima', 'ditolak']);
            $table->text('alasan')->nullable();
            $table->dateTime('tanggal_respon')->useCurrent();
            $table->timestamps();

            if (Schema::hasTable('penugasan')) {
                $table->foreign('penugasan_id', 'fk_penerimaan_penugasan')
                    ->references('id')
                    ->on('penugasan')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerimaan_pesanan');
    }
};
