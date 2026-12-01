<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            if (! Schema::hasColumn('inventaris', 'kode_barang')) {
                $table->string('kode_barang')->unique()->after('id');
            }
            if (! Schema::hasColumn('inventaris', 'foto_barang')) {
                $table->string('foto_barang')->nullable()->after('kategori');
            }
            if (! Schema::hasColumn('inventaris', 'merek_spesifikasi')) {
                $table->string('merek_spesifikasi')->nullable()->after('foto_barang');
            }
            if (! Schema::hasColumn('inventaris', 'penanggung_jawab')) {
                $table->string('penanggung_jawab')->after('lokasi');
            }
            if (! Schema::hasColumn('inventaris', 'sumber_perolehan')) {
                $table->string('sumber_perolehan')->after('penanggung_jawab');
            }
            if (! Schema::hasColumn('inventaris', 'tanggal_pengadaan')) {
                $table->date('tanggal_pengadaan')->after('sumber_perolehan');
            }
            if (! Schema::hasColumn('inventaris', 'catatan')) {
                $table->text('catatan')->nullable()->after('tanggal_pengadaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->dropColumn([
                'kode_barang', 
                'foto_barang', 
                'merek_spesifikasi', 
                'penanggung_jawab', 
                'sumber_perolehan', 
                'tanggal_pengadaan', 
                'catatan'
            ]);
        });
    }
};