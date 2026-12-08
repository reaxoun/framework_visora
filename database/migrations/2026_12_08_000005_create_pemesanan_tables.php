<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pemesanan')) {
            Schema::create('pemesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
                $table->foreignId('paket_layanan_id')->constrained('paket_layanan')->restrictOnDelete()->cascadeOnUpdate();
                $table->text('brief');
                $table->date('deadline');
                $table->decimal('harga_paket', 12, 2);
                $table->decimal('total_harga', 12, 2);
                $table->enum('status', ['menunggu_penugasan', 'dalam_penugasan', 'dikerjakan', 'selesai', 'dibatalkan'])
                    ->default('menunggu_penugasan');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pemesanan_addon')) {
            Schema::create('pemesanan_addon', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pemesanan_id')->constrained('pemesanan')->restrictOnDelete()->cascadeOnUpdate();
                $table->foreignId('addon_layanan_id')->constrained('addon_layanan')->restrictOnDelete()->cascadeOnUpdate();
                $table->integer('jumlah')->default(1);
                $table->decimal('harga_satuan', 12, 2);
                $table->decimal('subtotal', 12, 2);
                $table->timestamps();
                $table->unique(['pemesanan_id', 'addon_layanan_id'], 'uq_pemesanan_addon');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_addon');
        Schema::dropIfExists('pemesanan');
    }
};
