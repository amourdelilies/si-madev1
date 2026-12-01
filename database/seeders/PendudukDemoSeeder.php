<?php

namespace Database\Seeders;

use App\Models\BantuanLumbungDesa;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PendudukDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dummy Utama Warga (Siap Login Langsung di Halaman Login)
        $nikDummy = '5102021708997062';
        $kkDummy  = '5102021504090015';
        $pwDummy  = 'Warga123!';

        $userDummy = User::updateOrCreate(
            ['email' => $nikDummy . '@simade.id'],
            [
                'name' => 'I Made Arya Wiguna',
                'password' => Hash::make($pwDummy),
                'must_change_password' => false,
                'role' => 'penduduk',
                'is_verified' => true,
                'email_verified_at' => now(),
            ]
        );

        $pendudukDummy = Penduduk::updateOrCreate(
            ['nik' => $nikDummy],
            [
                'user_id'           => $userDummy->id,
                'no_kk'             => $kkDummy,
                'nama_lengkap'      => 'I Made Arya Wiguna',
                'tempat_lahir'      => 'Badung',
                'tanggal_lahir'     => '1999-08-17',
                'jenis_kelamin'     => 'L',
                'status_perkawinan' => 'Kawin',
                'pekerjaan'         => 'Wiraswasta',
                'alamat'            => 'Br. Dinas Semeton, Jl. Raya Kampus Unud No. 18, Desa Badung',
                'is_aktif'          => true,
            ]
        );

        // Tambahkan contoh data pengaduan & bantuan untuk akun dummy jika belum ada
        if (! Pengaduan::where('penduduk_id', $pendudukDummy->id)->exists()) {
            Pengaduan::create([
                'penduduk_id'         => $pendudukDummy->id,
                'judul_pengaduan'     => 'Lampu penerangan jalan redup di dekat Balai Banjar',
                'kategori'            => 'infrastruktur',
                'deskripsi_pengaduan' => 'Mohon tindak lanjut perbaikan lampu jalan di perempatan timur Balai Banjar Semeton karena padam sejak dua malam lalu.',
                'status'              => 'diproses',
                'tindak_lanjut'       => 'Petugas teknis desa telah menjadwalkan penggantian bohlam LED pada pekan ini.',
            ]);
        }

        if (! BantuanLumbungDesa::where('penduduk_id', $pendudukDummy->id)->exists()) {
            BantuanLumbungDesa::create([
                'penduduk_id'      => $pendudukDummy->id,
                'nama_barang'      => 'Paket Sembako Beras Lumbung Desa',
                'sumber_bantuan'   => 'Dana Desa',
                'keterangan_program' => 'Ketahanan Pangan Desa Tahap I',
                'jumlah_bantuan'   => 10,
                'alasan_keperluan' => 'Penyaluran rutin program ketahanan pangan warga aktif',
                'status'           => 'disalurkan',
                'sumber_input'     => 'admin',
                'disalurkan_pada'  => now(),
            ]);
        }

        // 2. Data Penduduk Tambahan untuk Tabel Admin
        $faker = class_exists(\Faker\Factory::class)
            ? \Faker\Factory::create('id_ID')
            : null;

        $pekerjaanList = ['Tenaga Medis', 'Karyawan Swasta', 'Wiraswasta', 'Petani', 'Belum/Tidak Bekerja', 'Pelajar/Mahasiswa'];
        $statusList = ['Belum Kawin', 'Kawin', 'Cerai Hidup'];

        $contohNamaPria = ['I Wayan Sudarma', 'I Made Putra Wijaya', 'I Nyoman Arimbawa', 'I Ketut Sujana', 'I Gede Mahendra', 'Kadek Adi Pratama', 'Komang Bagus Saputra', 'Putu Eka Darmawan'];
        $contohNamaWanita = ['Ni Wayan Sari Dewi', 'Ni Made Ayu Lestari', 'Ni Nyoman Ratna', 'Ni Ketut Purnami', 'Ni Luh Putu Yuni', 'Kadek Diah Pratiwi', 'Komang Sri Wahyuni', 'Desak Made Indah'];
        $contohBanjar = ['Br. Dinas Semeton', 'Br. Dinas Kampus', 'Br. Dinas Mekar Sari', 'Br. Dinas Kuta Karya', 'Br. Dinas Taman Giri'];

        for ($i = 1; $i <= 50; $i++) {
            $nikOtomatis = '51020217' . sprintf('%08d', $i + 300);
            $kkOtomatis  = '51020220' . sprintf('%08d', $i + 700);
            $jk          = $faker ? $faker->randomElement(['L', 'P']) : ($i % 2 === 0 ? 'P' : 'L');
            $namaLengkap = $faker
                ? ($jk === 'L' ? $faker->name('male') : $faker->name('female'))
                : ($jk === 'L'
                    ? $contohNamaPria[$i % count($contohNamaPria)]
                    : $contohNamaWanita[$i % count($contohNamaWanita)]);

            Penduduk::updateOrCreate(
                ['nik' => $nikOtomatis],
                [
                    'no_kk'             => $kkOtomatis,
                    'nama_lengkap'      => $namaLengkap,
                    'tempat_lahir'      => $faker ? $faker->city : 'Badung',
                    'tanggal_lahir'     => $faker ? $faker->date('Y-m-d', '2005-01-01') : sprintf('%d-%02d-%02d', 1975 + ($i % 28), ($i % 12) + 1, ($i % 27) + 1),
                    'jenis_kelamin'     => $jk,
                    'status_perkawinan' => $faker ? $faker->randomElement($statusList) : $statusList[$i % count($statusList)],
                    'pekerjaan'         => $faker ? $faker->randomElement($pekerjaanList) : $pekerjaanList[$i % count($pekerjaanList)],
                    'alamat'            => $faker ? $faker->address : ($contohBanjar[$i % count($contohBanjar)] . ' No. ' . $i . ', Desa Badung'),
                    'is_aktif'          => true,
                ]
            );
        }
    }
}
