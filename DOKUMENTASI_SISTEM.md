# Dokumentasi Teknis & Operasional — SI-MADE V1

Dokumen ini menjelaskan arsitektur teknis, alur kerja sistem, rancangan basis data, mekanisme keamanan, serta panduan operasional **SI-MADE (Sistem Informasi Manajemen Desa)**.

---

## 1. Arsitektur Sistem & Cloud Deployment

SI-MADE dijalankan menggunakan arsitektur *fullstack* Laravel 12 yang telah diadaptasi agar berjalan penuh pada lingkungan **Serverless Vercel** (PHP 8.4) maupun **Docker Container**, terhubung melalui koneksi terenkripsi TLS/SSL ke basis data terkelola **TiDB Cloud MySQL** di region Singapura (`ap-southeast-1`).

```mermaid
flowchart LR
    W["Warga Desa (Browser / HP)"] -->|"HTTPS"| V["Vercel Edge & CDN"]
    A["Perangkat Desa (Browser)"] -->|"HTTPS"| V

    V -->|"/build, /css, /js"| S["Static Assets (Vite & Filament)"]
    V -->|"Dynamic Routes & Livewire"| P["Serverless PHP 8.4 (api/index.php)"]

    P -->|"PDO MySQL over TLS/SSL"| DB[("TiDB Cloud MySQL (Singapore)")]
    P -->|"DomPDF & Simple QRCode"| PDF["Generator PDF Surat & Stiker Aset"]
    P -->|"Otorisasi Dokumen"| ST["Private Storage (/tmp & Local Disk)"]
```

### Cara Kerja Koneksi Backend di Produksi
1. Setiap permintaan halaman dinamis, aksi formulir **Livewire** (`POST /livewire/update`), dan panel **Filament** (`/admin/*`) diteruskan oleh `vercel.json` ke *entry point* `api/index.php`.
2. `api/index.php` menyiapkan struktur direktori tulis sementara pada `/tmp/storage`, menyalin manifest paket Laravel, dan mem-boot aplikasi Laravel 12.
3. Sesi login (`sessions`), cache sistem (`cache`), dan seluruh transaksi data kependudukan disimpan secara persisten di **TiDB Cloud MySQL** melalui koneksi SSL (`MYSQL_ATTR_SSL_CA=auto` pada `config/database.php`).
4. Dokumen surat PDF resmi yang telah disetujui dapat diregenerasi kapan saja secara *on-the-fly* langsung dari data database melalui `DokumenAmanController`, sehingga dokumen tetap dapat diunduh warga meskipun *container serverless* mengalami *cold start*.

---

## 2. Pembagian Peran Pengguna (*Role-Based Access Control*)

Sistem memisahkan hak akses secara ketat pada model `App\Models\User` melalui implementasi kontrak `FilamentUser`:

| Peran (`role`) | Area Akses | Hak & Kewenangan Utama |
| :--- | :--- | :--- |
| **`master_admin`** | Panel `/admin` | Akses penuh seluruh modul desa, verifikasi warga, reset password warga, penerbitan surat PDF, pengaduan, inventaris, dan lumbung desa. |
| **`admin_desa`** | Panel `/admin` | Operasional harian perangkat desa (verifikasi berkas, persetujuan surat, tindak lanjut pengaduan, pencatatan aset & bantuan). |
| **`penduduk`** | Portal `/warga/dashboard` | Mengajukan permohonan surat (setelah terverifikasi), mengunduh surat milik sendiri, mengirim pengaduan, melihat riwayat bantuan, & mengelola keamanan akun. Ditolak (`403 Forbidden`) bila mengakses `/admin`. |

---

## 3. Alur Proses Bisnis Utama

### 3.1 Alur Registrasi, Verifikasi, dan Keamanan Login Warga

```mermaid
sequenceDiagram
    actor W as Warga
    participant S as Portal SI-MADE
    participant DB as Database MySQL
    actor A as Perangkat Desa (Admin)

    W->>S: Isi NIK, No. KK, Profil, Buat Password & Upload KTP/KK
    S->>S: Validasi 16 digit & tolak jika Password == NIK/KK
    S->>DB: Simpan User (role: penduduk) & Penduduk (is_aktif: false)
    Note over W,S: Warga belum dapat masuk sebelum berkas diverifikasi
    A->>S: Buka /admin/penduduks & periksa foto KTP/KK privat
    A->>DB: Aktifkan status domisili (is_aktif: true)
    W->>S: Login dengan NIK + Password Pribadi
    S->>DB: Cek RateLimiter, kecocokan Hash Password & is_aktif
    S-->>W: Masuk ke Dashboard Mandiri Warga
```

### 3.2 Alur Permohonan Surat hingga Terbit PDF Ber-TTE

```mermaid
sequenceDiagram
    actor W as Warga Terverifikasi
    participant S as SI-MADE (Livewire & DomPDF)
    participant DB as Database MySQL
    actor A as Perangkat Desa (Admin)

    W->>S: Pilih Jenis Surat (misal SKU) di Dashboard
    S-->>W: Render kolom dinamis & syarat unggahan spesifik
    W->>S: Isi data kustom & unggah berkas pendukung (.jpg/.pdf)
    S->>DB: Simpan PengajuanSurat (status: pending)
    A->>S: Buka /admin/pengajuan-surats & klik Preview / Periksa Berkas
    A->>S: Klik aksi "Setujui & Buat PDF"
    S->>S: Hitung nomor urut surat otomatis & render PDF A4 ber-TTE
    S->>DB: Update status = disetujui, nomor_surat, & disetujui_pada
    W->>S: Klik tombol "Lihat" atau "Unduh PDF" di Dashboard
    S-->>W: DokumenAmanController memverifikasi kepemilikan & mengirim PDF
```

---

## 4. Rancangan Basis Data (ERD)

```mermaid
erDiagram
    DESA ||--o{ USERS : "memiliki"
    DESA ||--o{ BANJAR : "menaungi"
    DESA ||--o{ INVENTARIS : "mencatat"
    USERS ||--o| PENDUDUK : "akun_login"
    PENDUDUK ||--o{ PENGAJUAN_SURAT : "mengajukan"
    JENIS_SURAT ||--o{ PENGAJUAN_SURAT : "kategori"
    USERS ||--o{ PENGAJUAN_SURAT : "memproses"
    PENDUDUK ||--o{ PENGADUAN : "melaporkan"
    USERS ||--o{ PENGADUAN : "menangani"
    PENDUDUK ||--o{ BANTUAN_LUMBUNG_DESA : "menerima_atau_donasi"
    USERS ||--o{ BANTUAN_LUMBUNG_DESA : "menyalurkan"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        boolean must_change_password
        enum role
        bigint desa_id FK
    }

    PENDUDUK {
        bigint id PK
        bigint user_id FK
        string nik UK
        string no_kk
        string nama_lengkap
        string tempat_lahir
        date tanggal_lahir
        enum jenis_kelamin
        string status_perkawinan
        string pekerjaan
        string nomor_telepon
        text alamat
        string foto_ktp
        string foto_kk
        boolean is_aktif
    }

    JENIS_SURAT {
        bigint id PK
        string nama_surat
        string slug UK
        text deskripsi
        json persyaratan
        string jalur_templat
        boolean is_aktif
    }

    PENGAJUAN_SURAT {
        bigint id PK
        bigint penduduk_id FK
        bigint jenis_surat_id FK
        string jenis_surat
        text keperluan
        text data_kustom
        text bukti_pendukung
        enum status
        text catatan_admin
        string nomor_surat
        string jalur_pdf
        bigint diproses_oleh FK
        timestamp disetujui_pada
    }

    PENGADUAN {
        bigint id PK
        bigint penduduk_id FK
        string judul_pengaduan
        text deskripsi_pengaduan
        enum kategori
        enum status
        text tindak_lanjut
        bigint ditangani_oleh FK
    }

    INVENTARIS {
        bigint id PK
        string kode_barang UK
        string nama_barang
        string kategori
        integer jumlah
        enum kondisi
        string lokasi
        string penanggung_jawab
        string sumber_perolehan
        date tanggal_pengadaan
    }

    BANTUAN_LUMBUNG_DESA {
        bigint id PK
        bigint penduduk_id FK
        string nama_barang
        string sumber_bantuan
        string keterangan_program
        integer jumlah_bantuan
        string status
        string sumber_input
        bigint diproses_oleh FK
        timestamp disalurkan_pada
    }
```

---

## 5. Daftar Endpoint & Routing Aplikasi

| Method | URI | Nama Route | Middleware / Akses | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `beranda` | Publik | Halaman utama (*Landing Page*) SI-MADE |
| `GET` | `/login` | `login` | Publik / Guest | Halaman masuk warga (`NIK + Password`) |
| `GET` | `/registrasi` | `registrasi` | Publik / Guest | Formulir pendaftaran penduduk mandiri |
| `GET` | `/lupa-password` | `password.lupa` | Publik | Permintaan tautan reset password via email |
| `GET` | `/reset-password/{token}` | `password.reset` | Publik | Pembuatan password baru dengan token valid |
| `POST` | `/logout` | `logout` | `auth` | Mengakhiri sesi pengguna dengan aman |
| `GET` | `/warga/dashboard` | `penduduk.dashboard` | `auth` (Warga) | Dashboard profil, keamanan, surat, & lumbung desa |
| `GET` | `/pengaduan/create` | `pengaduan.buat` | `auth` (Warga) | Formulir pembuatan laporan pengaduan baru |
| `GET` | `/pengaduan/riwayat` | `pengaduan.riwayat` | `auth` (Warga) | Daftar seluruh riwayat pengaduan warga (paginasi) |
| `GET` | `/pengaduan/riwayat/{id}` | `pengaduan.detail` | `auth` (Pemilik) | Detail tiket pengaduan & tanggapan perangkat desa |
| `GET` | `/dokumen/penduduk/{penduduk}/{jenis}` | `dokumen.penduduk` | `auth` (Pemilik/Admin) | Akses terproteksi berkas KTP/KK |
| `GET` | `/dokumen/pengajuan/{pengajuan}/bukti/{key}` | `dokumen.pengajuan.bukti` | `auth` (Pemilik/Admin) | Akses terproteksi lampiran syarat surat |
| `GET` | `/dokumen/pengajuan/{pengajuan}/surat` | `dokumen.pengajuan.surat` | `auth` (Pemilik/Admin) | Pratinjau & unduh surat resmi PDF |
| `GET` | `/inventaris/print-single/{id}` | `inventaris.print-single` | `auth` (Admin) | Cetak PDF stiker label QR Code 1 aset |
| `GET` | `/inventaris/print-bulk` | `inventaris.print-bulk` | `auth` (Admin) | Cetak PDF stiker label QR Code massal |
| `GET` | `/admin/*` | `filament.admin.*` | `FilamentUser` (Admin) | Seluruh modul manajemen perangkat desa |

---

## 6. Standar Keamanan & Prinsip UCD yang Diterapkan

### Keamanan Aplikasi (*Application Security*)
1. **Pemisahan Nomor KK dari Kredensial Login**: Warga masuk menggunakan `NIK + Password Pribadi` (di-*hash* menggunakan `bcrypt`). Sistem secara aktif menolak password yang identik dengan NIK atau Nomor KK.
2. **Proteksi Brute-Force (`RateLimiter`)**: Percobaan login dibatasi maksimal 5 kali gagal per menit untuk setiap kombinasi NIK & alamat IP, dan permintaan lupa password dibatasi 3 kali per menit.
3. **Otorisasi Dokumen Kependudukan (*Zero Public PII Exposure*)**: Berkas sensitif (scan KTP, KK, syarat surat, dan surat keluar) tidak pernah diletakkan di folder publik bebas; seluruh akses melewati `DokumenAmanController` yang memeriksa kepemilikan data (`403 Forbidden` bagi akun warga lain).
4. **Validasi Ketat File Upload**: Seluruh field unggahan (baik wajib maupun opsional) memvalidasi ekstensi dan MIME konten asli (`jpg, jpeg, png, pdf` maks. 2MB) menggunakan `$file->extension()` untuk mencegah unggahan skrip berbahaya (*Remote Code Execution*).
5. **Mode Wajib Ganti Password Sementara (*First-Login Enforcement*)**: Ketika perangkat desa mereset password warga yang lupa di kantor desa, bendera `must_change_password` aktif otomatis sehingga warga wajib membuat password pribadi baru sesaat setelah login.

### Prinsip User-Centered Design (UCD)
1. **Konsistensi & Visibilitas Sesi**: Indikator nama pengguna aktif dan tombol **Keluar Akun** berwarna semantik ditempatkan konsisten di pojok kanan atas *sticky navbar* di seluruh halaman disertai konfirmasi pencegahan salah klik.
2. **Tipografi Ramah Keterbacaan**: Menggunakan font *sans-serif* modern (`Plus Jakarta Sans` & `Inter`) untuk teks antarmuka serta `JetBrains Mono` khusus pada deretan 16 digit NIK/KK dan kode surat agar angka tidak mudah tertukar.
3. **Privasi Visual di Tempat Umum**: Nomor Kartu Keluarga pada halaman profil warga disamarkan secara bawaan (`510202••••••••15`) dengan tombol kontrol *Tampilkan / Sembunyikan*.
4. **Dua Jalur Pemulihan Akun Inklusif**: Mendukung reset mandiri via email bagi warga melek digital, sekaligus menyediakan tombol **Reset Password** di panel admin kantor desa bagi warga lansia yang tidak memiliki email.

---

## 7. Panduan Singkat Operasional Perangkat Desa

1. **Memverifikasi Pendaftaran Warga Baru**
   - Masuk ke `/admin` → buka menu **Data Penduduk**.
   - Klik **Edit** pada warga berstatus belum aktif → klik tombol **Lihat** pada bagian *Berkas Digital Warga* untuk memeriksa foto KTP dan KK.
   - Aktifkan sakelar **Status Domisili Aktif** → klik **Save changes**.

2. **Menyetujui & Menerbitkan PDF Surat Otomatis**
   - Buka menu **Permohonan Surat** (angka lencana kuning menunjukkan jumlah surat *pending*).
   - Klik **Preview** untuk meninjau isi draf surat, atau klik **Proses Surat** untuk melihat lampiran berkas persyaratan warga.
   - Klik tombol hijau **Setujui & Buat PDF** → sistem otomatis membuat nomor surat resmi dan mengarsipkan PDF yang langsung muncul di akun warga.

3. **Membantu Warga yang Lupa Password**
   - Verifikasi KTP fisik warga yang datang ke kantor desa.
   - Buka menu **Data Penduduk** → klik aksi kuning **Reset Password** pada baris nama warga → catat *Password Sementara Baru* yang muncul → klik **Confirm**.
   - Saat warga login memakai password sementara tersebut, sistem otomatis memandunya membuat password pribadi baru.

4. **Mencetak Stiker QR Code Inventaris Desa**
   - Buka menu **Inventaris Desa** → centang beberapa barang sekaligus → klik **Bulk actions** → pilih **Cetak Label Pilihan** untuk mengunduh PDF stiker ber-QR Code siap tempel.
