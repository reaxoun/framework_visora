<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('addon_layanan') && ! Schema::hasColumn('addon_layanan', 'kategori_layanan_id')) {
            Schema::table('addon_layanan', function (Blueprint $table) {
                $table->unsignedBigInteger('kategori_layanan_id')->nullable()->after('id');

                if (Schema::hasTable('kategori_layanan')) {
                    $table->foreign('kategori_layanan_id', 'fk_addon_kategori')
                        ->references('id')
                        ->on('kategori_layanan')
                        ->nullOnDelete()
                        ->cascadeOnUpdate();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('addon_layanan') && Schema::hasColumn('addon_layanan', 'kategori_layanan_id')) {
            Schema::table('addon_layanan', function (Blueprint $table) {
                $table->dropColumn('kategori_layanan_id');
            });
        }
    }
};
