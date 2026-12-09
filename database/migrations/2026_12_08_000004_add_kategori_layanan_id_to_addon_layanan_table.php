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
                // Gunakan unsignedBigInteger dengan index tanpa foreign key ketat agar kompatibel
                // baik dengan kategori_layanan.id bertipe INT (visora.sql) maupun BIGINT (Laravel migration).
                $table->unsignedBigInteger('kategori_layanan_id')->nullable()->index('idx_addon_kategori')->after('id');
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
