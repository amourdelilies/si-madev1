<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarSurat = [
            [
                'id' => 1,
                'nama_surat' => 'Surat Keterangan Domisili',
                'slug' => 'surat-keterangan-domisili',
                'deskripsi' => 'Surat keterangan tempat tinggal/domisili warga di wilayah desa.',
                'persyaratan' => ['KTP', 'Kartu Keluarga', 'Bukti Tempat Tinggal', 'Surat Pengantar RT/Banjar'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 2,
                'nama_surat' => 'Surat Keterangan Usaha (SKU)',
                'slug' => 'surat-keterangan-usaha-sku',
                'deskripsi' => 'Surat keterangan kepemilikan usaha mikro/kecil warga desa.',
                'persyaratan' => ['KTP', 'Kartu Keluarga', 'Foto Tempat Usaha', 'Surat Pengantar RT/Banjar'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 3,
                'nama_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'slug' => 'surat-keterangan-tidak-mampu-sktm',
                'deskripsi' => 'Surat keterangan keluarga kurang mampu untuk beasiswa, kesehatan, atau bantuan sosial.',
                'persyaratan' => ['KTP', 'Kartu Keluarga', 'Surat Pengantar RT/Banjar', 'Foto Rumah'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 4,
                'nama_surat' => 'Surat Keterangan Kelakuan Baik',
                'slug' => 'surat-keterangan-kelakuan-baik',
                'deskripsi' => 'Surat keterangan berkelakuan baik di lingkungan masyarakat desa.',
                'persyaratan' => ['KTP', 'Kartu Keluarga', 'Surat Pengantar RT/Banjar'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 5,
                'nama_surat' => 'Surat Pengantar SKCK',
                'slug' => 'surat-pengantar-skck',
                'deskripsi' => 'Surat pengantar desa untuk pengurusan SKCK di kepolisian.',
                'persyaratan' => ['KTP', 'Kartu Keluarga', 'Pas Foto 4x6'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 6,
                'nama_surat' => 'Surat Pindah',
                'slug' => 'surat-pindah',
                'deskripsi' => 'Surat pengantar perpindahan domisili penduduk keluar desa.',
                'persyaratan' => ['KTP', 'Kartu Keluarga', 'Surat Pengantar RT/Banjar'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 7,
                'nama_surat' => 'Surat Keterangan Kematian',
                'slug' => 'surat-keterangan-kematian',
                'deskripsi' => 'Surat keterangan pencatatan peristiwa kematian warga desa.',
                'persyaratan' => ['KTP Almarhum', 'Kartu Keluarga', 'Surat Keterangan RS/Bidan', 'Surat Pengantar RT/Banjar'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 8,
                'nama_surat' => 'Surat Keterangan Ahli Waris',
                'slug' => 'surat-keterangan-ahli-waris',
                'deskripsi' => 'Surat keterangan daftar ahli waris sah dari pewaris.',
                'persyaratan' => ['KTP Ahli Waris', 'Kartu Keluarga', 'Scan Akta Kematian', 'Surat Pengantar RT/Banjar'],
                'jalur_templat' => 'surat.template_master',
            ],
            [
                'id' => 9,
                'nama_surat' => 'Surat Keterangan Kelahiran',
                'slug' => 'surat-keterangan-kelahiran',
                'deskripsi' => 'Surat keterangan pencatatan kelahiran anak warga desa.',
                'persyaratan' => ['KTP Orang Tua', 'Kartu Keluarga', 'Surat Keterangan Lahir Bidan/RS'],
                'jalur_templat' => 'surat.template_master',
            ],
        ];

        foreach ($daftarSurat as $surat) {
            JenisSurat::updateOrCreate(
                ['id' => $surat['id']],
                [
                    'nama_surat' => $surat['nama_surat'],
                    'slug' => $surat['slug'],
                    'deskripsi' => $surat['deskripsi'],
                    'persyaratan' => $surat['persyaratan'],
                    'jalur_templat' => $surat['jalur_templat'],
                    'is_aktif' => true,
                ]
            );
        }
    }
}
