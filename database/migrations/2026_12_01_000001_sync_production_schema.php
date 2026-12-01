<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Pastikan inventaris.desa_id boleh kosong (nullable)
        if (Schema::hasTable('inventaris') && Schema::hasColumn('inventaris', 'desa_id')) {
            Schema::table('inventaris', function (Blueprint $table) {
                $table->foreignId('desa_id')->nullable()->change();
            });
        }

        // 2. Sinkronisasi kolom tambahan pada pengajuan_surat
        if (Schema::hasTable('pengajuan_surat')) {
            Schema::table('pengajuan_surat', function (Blueprint $table) {
                if (! Schema::hasColumn('pengajuan_surat', 'jenis_surat')) {
                    $table->string('jenis_surat')->nullable()->after('penduduk_id');
                }
                if (! Schema::hasColumn('pengajuan_surat', 'alasan_pengajuan')) {
                    $table->text('alasan_pengajuan')->nullable()->after('keperluan');
                }
                if (! Schema::hasColumn('pengajuan_surat', 'bukti_pendukung')) {
                    $table->text('bukti_pendukung')->nullable()->after('data_kustom');
                }
            });
        }

        // 3. Sinkronisasi kolom dokumentasi & program pada bantuan_lumbung_desa
        if (Schema::hasTable('bantuan_lumbung_desa')) {
            Schema::table('bantuan_lumbung_desa', function (Blueprint $table) {
                if (! Schema::hasColumn('bantuan_lumbung_desa', 'keterangan_program')) {
                    $table->string('keterangan_program')->nullable()->after('sumber_bantuan');
                }
                if (! Schema::hasColumn('bantuan_lumbung_desa', 'foto_penyerahan_desa')) {
                    $table->string('foto_penyerahan_desa')->nullable()->after('disalurkan_pada');
                }
                if (! Schema::hasColumn('bantuan_lumbung_desa', 'foto_penerimaan_warga')) {
                    $table->string('foto_penerimaan_warga')->nullable()->after('foto_penyerahan_desa');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengajuan_surat')) {
            Schema::table('pengajuan_surat', function (Blueprint $table) {
                foreach (['jenis_surat', 'alasan_pengajuan', 'bukti_pendukung'] as $col) {
                    if (Schema::hasColumn('pengajuan_surat', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('bantuan_lumbung_desa')) {
            Schema::table('bantuan_lumbung_desa', function (Blueprint $table) {
                foreach (['keterangan_program', 'foto_penyerahan_desa', 'foto_penerimaan_warga'] as $col) {
                    if (Schema::hasColumn('bantuan_lumbung_desa', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
