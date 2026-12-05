# SI-MADE — Sistem Informasi Manajemen Desa

**SI-MADE** adalah platform layanan administrasi dan manajemen sumber daya desa berbasis web yang menghubungkan **Portal Mandiri Warga** dengan **Panel Perangkat Desa** secara terintegrasi, aman, dan transparan.

- **Live Production Demo:** [https://si-madev1.vercel.app](https://si-madev1.vercel.app)
- **Dokumentasi Teknis Lengkap:** [DOKUMENTASI_SISTEM.md](./DOKUMENTASI_SISTEM.md)

---

## Fitur Utama

### 1. Portal Mandiri Warga (`/login` & `/warga/dashboard`)
- **Registrasi Kependudukan Mandiri**: Pendaftaran akun menggunakan validasi 16 digit NIK & Nomor KK, pembuatan password pribadi terenkripsi, serta unggah KTP & KK ke penyimpanan privat.
- **Permohonan 8+ Jenis Surat Dinamis**: Formulir pintar yang menyesuaikan kolom input dan syarat unggahan secara otomatis untuk:
  - Surat Keterangan Usaha (SKU)
  - Surat Keterangan Tidak Mampu (SKTM)
  - Surat Keterangan Domisili
  - Surat Pengantar SKCK
  - Surat Pindah Domisili
  - Surat Keterangan Kematian, Kelahiran, & Ahli Waris
- **Unduh Surat PDF Resmi Ber-TTE**: Begitu pengajuan disetujui perangkat desa, surat resmi berpenomoran otomatis siap dilihat dan diunduh dalam format PDF dari rumah.
- **Aspirasi & Pengaduan Warga**: Pelaporan kendala infrastruktur, kebersihan, pelayanan, dan keamanan lengkap dengan pelacakan status tiket serta tanggapan resmi perangkat desa.
- **Transparansi Lumbung Desa**: Pemantauan riwayat penerimaan bantuan sosial dan ketahanan pangan desa.
- **Keamanan Akun & Privasi (UCD)**: Penyamaran (*masking*) Nomor KK di layar, fitur ubah password mandiri, wajib ganti password sementara (*first-login*), dan pemulihan password via email atau kantor desa.

### 2. Panel Perangkat Desa / Admin (`/admin`)
- **Dashboard Statistik Real-Time**: Pemantauan jumlah penduduk terdaftar, warga aktif, dan permohonan surat masuk.
- **Manajemen & Verifikasi Penduduk**: Pemeriksaan berkas KTP/KK privat, aktivasi status warga, serta fitur **Reset Password Warga** sekali klik untuk pelayanan di kantor desa.
- **Otomasi Penerbitan Surat PDF**: Pratinjau draf surat dan penerbitan otomatis nomor surat resmi (format Romawi/kode klasifikasi) menjadi dokumen PDF A4.
- **Tindak Lanjut Pengaduan**: Pembaruan status penanganan aduan dan pengiriman tanggapan resmi perangkat desa.
- **Manajemen Inventaris Aset ber-QR Code**: Pencatatan aset fisik desa dilengkapi cetak stiker label QR Code (satuan maupun cetak massal).
- **Distribusi Bantuan Lumbung Desa**: Pencatatan penyaluran bantuan pangan/sosial beserta dokumentasi penyerahan.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 12 (PHP 8.4) |
| **Portal Interaktif Warga** | Laravel Livewire 3 + Alpine.js |
| **Panel Admin Desa** | Filament Panel v3 |
| **Styling & UI** | Tailwind CSS v4 (`Plus Jakarta Sans` & `Poppins`) + Heroicons SVG |
| **Generator Dokumen & QR** | `barryvdh/laravel-dompdf` & `simplesoftwareio/simple-qrcode` |
| **Cloud Hosting & Database** | Vercel Serverless (`vercel-php@0.8.0`) + TiDB Cloud Serverless MySQL (TLS/SSL) |
| **Pengujian Otomatis** | PHPUnit 12 (Feature & Security Test Suite) |

---

## Akun Demo Pengujian

### Portal Mandiri Warga (`/login`)
- **NIK**: `5102021708997062`
- **Password**: `Warga123!`

### Panel Admin Desa (`/admin/login`)
Kredensial admin tidak dipublikasikan. Untuk instalasi lokal, akun admin dibuat otomatis oleh seeder menggunakan nilai `ADMIN_INITIAL_EMAIL` dan `ADMIN_INITIAL_PASSWORD` pada file `.env`.

---

## Instalasi & Menjalankan di Lokal

1. **Clone repository & pasang dependensi**
   ```bash
   git clone https://github.com/amourdelilies/si-madev1.git
   cd si-madev1
   composer install
   npm install && npm run build
   ```

2. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada file `.env`.

3. **Jalankan migrasi, seeder, & storage link**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

4. **Nyalakan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

5. **Jalankan pengujian otomatis**
   ```bash
   php artisan test
   ```

---

## Lisensi

Proyek ini dikembangkan untuk transformasi layanan administrasi desa digital dan dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
