<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('bantuan_lumbung_desa', 'lumbung_desa_id')) {
            Schema::table('bantuan_lumbung_desa', function (Blueprint $table) {
                $table->dropForeign(['lumbung_desa_id']);
                $table->dropColumn('lumbung_desa_id');
            });
        }

        if (! Schema::hasColumn('bantuan_lumbung_desa', 'nama_barang')) {
            Schema::table('bantuan_lumbung_desa', function (Blueprint $table) {
                if (Schema::hasColumn('bantuan_lumbung_desa', 'penduduk_id')) {
                    $table->string('nama_barang')->after('penduduk_id');
                } else {
                    $table->string('nama_barang');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bantuan_lumbung_desa', function (Blueprint $table) {
            //
        });
    }
};
