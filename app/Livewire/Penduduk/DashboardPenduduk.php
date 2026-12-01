<?php

namespace App\Livewire\Penduduk;

use App\Models\BantuanLumbungDesa;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class DashboardPenduduk extends Component
{
    use WithFileUploads;

    // Properti Layanan Surat
    public $jenis_surat, $keperluan;
    public $bukti_pendukung = [];
    public $activeTab = 'profil';
    public $data_kustom = [];
    public $dynamicFormFields = [];
    public $dynamicUploadFields = [];

    // Properti Donasi Lumbung Desa (Swadaya Warga)
    public $nama_donasi, $jumlah_donasi, $keterangan_donasi;
    public $foto_donasi;

    // Properti Keamanan Akun & Pemulihan
    public $password_saat_ini = '';
    public $password_baru = '';
    public $password_baru_confirmation = '';
    public $email_pemulihan = '';

    public function mount()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->isAdmin()) {
            return redirect('/admin');
        }

        $currentEmail = (string) Auth::user()->email;
        $this->email_pemulihan = str_ends_with($currentEmail, '@simade.id') ? '' : $currentEmail;
    }

    public function ubahPassword(): void
    {
        $user = Auth::user();
        $penduduk = Penduduk::where('user_id', $user->id)->first();

        $rules = [
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, \Closure $fail) use ($penduduk): void {
                    if ($penduduk && ($value === $penduduk->nik || $value === $penduduk->no_kk)) {
                        $fail('Demi keamanan, password baru tidak boleh sama dengan NIK atau Nomor KK Anda.');
                    }
                },
            ],
        ];

        if (! $user->must_change_password) {
            $rules['password_saat_ini'] = ['required', 'current_password'];
        }

        $this->validate($rules);

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($this->password_baru),
            'must_change_password' => false,
        ]);

        $this->reset(['password_saat_ini', 'password_baru', 'password_baru_confirmation']);
        session()->flash('message_keamanan', 'Password akun Anda berhasil diperbarui.');
    }

    public function simpanEmailPemulihan(): void
    {
        $user = Auth::user();

        $this->validate([
            'email_pemulihan' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $cleanEmail = strtolower(trim($this->email_pemulihan));
        if (str_ends_with($cleanEmail, '@simade.id')) {
            $this->addError('email_pemulihan', 'Gunakan alamat email aktif milik pribadi (misal Gmail/Yahoo).');
            return;
        }

        $user->update([
            'email' => $cleanEmail,
        ]);

        session()->flash('message_keamanan', 'Email pemulihan berhasil disimpan untuk fitur Lupa Password mandiri.');
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }

    private function daftarKonfigurasiSurat(): array
    {
        return [
            'Surat Keterangan Usaha (SKU)' => [
                'slug' => 'surat-keterangan-usaha-sku',
                'form' => [
                    ['name' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Toko Melati'],
                    ['name' => 'jenis_usaha', 'label' => 'Jenis Usaha / Sektor', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Sembako / Kuliner'],
                    ['name' => 'lama_usaha', 'label' => 'Tanggal Mulai Usaha', 'type' => 'date', 'required' => true, 'placeholder' => 'Contoh: 3 Tahun / Sejak 2023'],
                    ['name' => 'alamat_usaha', 'label' => 'Alamat Lengkap Tempat Usaha', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Banjar Dinas Semeton'],
                ],
                'upload' => [
                    ['name' => 'foto_usaha', 'label' => 'Foto Fisik Tempat Usaha', 'required' => true, 'accept' => '.jpg,.jpeg,.png', 'mimes' => 'jpg,jpeg,png', 'max' => '2MB'],
                    ['name' => 'pengantar_rt', 'label' => 'Surat Pengantar RT/Banjar', 'required' => false, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                ],
            ],
            'Surat Keterangan Tidak Mampu (SKTM)' => [
                'slug' => 'surat-keterangan-tidak-mampu-sktm',
                'form' => [
                    ['name' => 'peruntukan_sktm', 'label' => 'Peruntukan SKTM', 'type' => 'select', 'required' => true, 'options' => ['Beasiswa Pendidikan', 'BPJS Kesehatan', 'Bantuan Sosial']],
                ],
                'upload' => [
                    ['name' => 'pengantar_rt', 'label' => 'Surat Pengantar RT/Banjar', 'required' => true, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                    ['name' => 'foto_rumah', 'label' => 'Foto Rumah Tinggal (Tampak Depan)', 'required' => false, 'accept' => '.jpg,.jpeg,.png', 'mimes' => 'jpg,jpeg,png', 'max' => '2MB'],
                ],
            ],
            'Surat Keterangan Domisili' => [
                'slug' => 'surat-keterangan-domisili',
                'form' => [
                    ['name' => 'alamat_domisili_sekarang', 'label' => 'Alamat Domisili Sekarang', 'type' => 'text', 'required' => true, 'placeholder' => 'Alamat lengkap tempat tinggal sekarang'],
                    ['name' => 'lama_tinggal', 'label' => 'Lama Tinggal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 1 Tahun / 6 Bulan'],
                ],
                'upload' => [
                    ['name' => 'bukti_tinggal', 'label' => 'Bukti Tempat Tinggal (Sewa/Kos/Sertifikat)', 'required' => true, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                    ['name' => 'pengantar_rt', 'label' => 'Surat Pengantar RT/Banjar', 'required' => true, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                ],
            ],
            'Surat Pengantar SKCK' => [
                'slug' => 'surat-pengantar-skck',
                'form' => [
                    ['name' => 'peruntukan_skck', 'label' => 'Keperluan SKCK', 'type' => 'select', 'required' => true, 'options' => ['Melamar Pekerjaan Swasta', 'Pendaftaran CPNS / BUMN', 'Melanjutkan Pendidikan', 'Lainnya']],
                ],
                'upload' => [
                    ['name' => 'pas_foto', 'label' => 'Pas Foto Berwarna Terbaru (4x6)', 'required' => true, 'accept' => '.jpg,.jpeg,.png', 'mimes' => 'jpg,jpeg,png', 'max' => '2MB'],
                ],
            ],
            'Surat Pindah' => [
                'slug' => 'surat-pindah',
                'form' => [
                    ['name' => 'alamat_asal', 'label' => 'Alamat Asal Lengkap', 'type' => 'text', 'required' => true, 'placeholder' => 'Alamat asal sebelum pindah'],
                    ['name' => 'alamat_tujuan', 'label' => 'Alamat Tujuan Pindah', 'type' => 'text', 'required' => true, 'placeholder' => 'Alamat lengkap daerah tujuan baru'],
                    ['name' => 'alasan_pindah', 'label' => 'Alasan Pindah', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Pekerjaan / Urusan Keluarga'],
                ],
                'upload' => [
                    ['name' => 'pengantar_rt', 'label' => 'Surat Pengantar RT/Banjar', 'required' => true, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                ],
            ],
            'Surat Keterangan Kematian' => [
                'slug' => 'surat-keterangan-kematian',
                'form' => [
                    ['name' => 'nama_almarhum', 'label' => 'Nama Lengkap Almarhum', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama mendiang'],
                    ['name' => 'tanggal_meninggal', 'label' => 'Tanggal Meninggal', 'type' => 'date', 'required' => true, 'placeholder' => ''],
                    ['name' => 'tempat_meninggal', 'label' => 'Tempat Meninggal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: RS Sanglah / Rumah Tinggal'],
                    ['name' => 'penyebab_meninggal', 'label' => 'Penyebab Meninggal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Sakit / Usia Tua / Kecelakaan'],
                ],
                'upload' => [
                    ['name' => 'surat_rs', 'label' => 'Surat Keterangan Dokter / RS', 'required' => false, 'accept' => '.pdf,.jpg,.jpeg', 'mimes' => 'jpg,jpeg,pdf', 'max' => '2MB'],
                    ['name' => 'pengantar_rt', 'label' => 'Surat Keterangan Banjar/RT', 'required' => true, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                ],
            ],
            'Surat Keterangan Ahli Waris' => [
                'slug' => 'surat-keterangan-ahli-waris',
                'form' => [
                    ['name' => 'nama_pewaris', 'label' => 'Nama Lengkap Pewaris (Almarhum)', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama almarhum pewaris aset'],
                    ['name' => 'daftar_ahli_waris', 'label' => 'Daftar Nama Ahli Waris', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Anak 1, Anak 2 (Pisahkan dengan koma)'],
                ],
                'upload' => [
                    ['name' => 'akta_kematian', 'label' => 'Scan Akta Kematian', 'required' => true, 'accept' => '.pdf,.jpg,.jpeg', 'mimes' => 'jpg,jpeg,pdf', 'max' => '2MB'],
                    ['name' => 'pengantar_rt', 'label' => 'Surat Pengantar RT/Banjar', 'required' => true, 'accept' => '.jpg,.jpeg,.png,.pdf', 'mimes' => 'jpg,jpeg,png,pdf', 'max' => '2MB'],
                ],
            ],
            'Surat Keterangan Kelahiran' => [
                'slug' => 'surat-keterangan-kelahiran',
                'form' => [
                    ['name' => 'nama_bayi', 'label' => 'Nama Lengkap Bayi', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama anak yang baru lahir'],
                    ['name' => 'tanggal_lahir_bayi', 'label' => 'Tanggal Lahir Bayi', 'type' => 'date', 'required' => true, 'placeholder' => ''],
                    ['name' => 'tempat_lahir_bayi', 'label' => 'Tempat Lahir Bayi', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Denpasar / Klinik Bersalin'],
                    ['name' => 'nama_ayah', 'label' => 'Nama Lengkap Ayah', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama ayah kandung'],
                    ['name' => 'nama_ibu', 'label' => 'Nama Lengkap Ibu', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama ibu kandung'],
                ],
                'upload' => [
                    ['name' => 'surat_bidan', 'label' => 'Surat Keterangan Lahir Bidan/RS', 'required' => true, 'accept' => '.pdf,.jpg,.jpeg', 'mimes' => 'jpg,jpeg,pdf', 'max' => '2MB'],
                ],
            ],
        ];
    }

    public function updatedJenisSurat($value): void
    {
        $this->bukti_pendukung = [];
        $this->data_kustom = [];
        $this->dynamicFormFields = [];
        $this->dynamicUploadFields = [];

        $konfigurasiSurat = $this->daftarKonfigurasiSurat();

        if (array_key_exists($value, $konfigurasiSurat)) {
            $this->dynamicFormFields = $konfigurasiSurat[$value]['form'];
            $this->dynamicUploadFields = $konfigurasiSurat[$value]['upload'];
        }
    }

    public function ajukanSurat()
    {
        $pendudukFisik = Penduduk::where('user_id', Auth::id())->first();

        if (! $pendudukFisik || ! $pendudukFisik->is_aktif || Auth::user()->must_change_password) {
            abort(403, 'Akun Anda belum terverifikasi atau wajib memperbarui password sementara terlebih dahulu.');
        }

        $konfigurasiSurat = $this->daftarKonfigurasiSurat();
        $allowedJenis = array_keys($konfigurasiSurat);

        $validationRules = [
            'jenis_surat' => ['required', 'string', 'in:' . implode(',', $allowedJenis)],
            'keperluan' => 'required|string|min:5|max:500',
        ];

        $selectedConfig = $konfigurasiSurat[$this->jenis_surat] ?? ['form' => [], 'upload' => [], 'slug' => ''];

        foreach ($selectedConfig['form'] as $field) {
            $rule = $field['required'] ? 'required' : 'nullable';
            $typeRule = $field['type'] === 'date' ? 'date' : 'string|max:255';
            $validationRules['data_kustom.' . $field['name']] = "{$rule}|{$typeRule}";
        }

        $allowedUploadKeys = [];
        foreach ($selectedConfig['upload'] as $upload) {
            $allowedUploadKeys[] = $upload['name'];
            $presence = $upload['required'] ? 'required' : 'nullable';
            $mimes = $upload['mimes'] ?? 'jpg,jpeg,png,pdf';
            $validationRules['bukti_pendukung.' . $upload['name']] = "{$presence}|file|mimes:{$mimes}|max:2048";
        }

        $this->validate($validationRules);

        $jenisSuratModel = JenisSurat::firstOrCreate(
            ['slug' => $selectedConfig['slug'] ?: Str::slug($this->jenis_surat)],
            [
                'nama_surat' => $this->jenis_surat,
                'deskripsi' => 'Layanan ' . $this->jenis_surat,
                'persyaratan' => ['KTP', 'Kartu Keluarga'],
                'jalur_templat' => 'surat.template_master',
                'is_aktif' => true,
            ]
        );

        $uploadedPaths = [];
        foreach ($allowedUploadKeys as $key) {
            $file = $this->bukti_pendukung[$key] ?? null;
            if ($file) {
                $safeExt = $file->extension() ?: 'bin';
                $filename = Str::slug($pendudukFisik->nama_lengkap) . '-' . $key . '-' . uniqid() . '.' . $safeExt;
                $uploadedPaths[$key] = $file->storeAs('bukti_surat', $filename, 'local');
            }
        }

        PengajuanSurat::create([
            'penduduk_id'      => $pendudukFisik->id,
            'jenis_surat'      => $this->jenis_surat,
            'alasan_pengajuan' => $this->keperluan,
            'jenis_surat_id'   => $jenisSuratModel->id,
            'keperluan'        => $this->keperluan,
            'status'           => 'pending',
            'bukti_pendukung'  => json_encode($uploadedPaths),
            'data_kustom'      => json_encode($this->data_kustom),
        ]);

        $this->reset(['jenis_surat', 'keperluan', 'bukti_pendukung', 'data_kustom', 'dynamicFormFields', 'dynamicUploadFields']);
        session()->flash('message', 'Pengajuan surat berhasil dikirim dan sedang menunggu verifikasi perangkat desa!');
    }

    public function donasikanBarang()
    {
        $pendudukFisik = Penduduk::where('user_id', Auth::id())->first();

        if (! $pendudukFisik || ! $pendudukFisik->is_aktif) {
            abort(403, 'Akun Anda belum terverifikasi.');
        }

        $this->validate([
            'nama_donasi' => 'required|string|min:3|max:255',
            'jumlah_donasi' => 'required|integer|min:1',
            'keterangan_donasi' => 'nullable|string|max:500',
            'foto_donasi' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $safeExt = $this->foto_donasi->extension() ?: 'jpg';
        $filename = 'donasi_' . uniqid() . '.' . $safeExt;
        $pathFoto = $this->foto_donasi->storeAs('dokumentasi-lumbung/warga', $filename, 'public');

        BantuanLumbungDesa::create([
            'penduduk_id' => $pendudukFisik->id,
            'nama_barang' => $this->nama_donasi,
            'jumlah_bantuan' => $this->jumlah_donasi,
            'sumber_bantuan' => 'Swadaya / CSR / Sumbangan',
            'alasan_keperluan' => $this->keterangan_donasi,
            'status' => 'pending',
            'sumber_input' => 'warga',
            'foto_penerimaan_warga' => $pathFoto,
            'disalurkan_pada' => now(),
        ]);

        $this->reset(['nama_donasi', 'jumlah_donasi', 'keterangan_donasi', 'foto_donasi']);
        session()->flash('message_lumbung', 'Rencana donasi berhasil dikirim! Silakan bawa hasil bumi Anda ke Lumbung Desa untuk diverifikasi dan ditimbang petugas.');
    }

    #[Layout('welcome')]
    public function render()
    {
        $dataPenduduk = Penduduk::where('user_id', Auth::id())->first();

        $daftarPengaduan = $dataPenduduk
            ? Pengaduan::where('penduduk_id', $dataPenduduk->id)->latest()->take(3)->get()
            : collect();

        $riwayatSurat = $dataPenduduk
            ? PengajuanSurat::where('penduduk_id', $dataPenduduk->id)->latest()->get()
            : collect();

        $riwayatDonasi = $dataPenduduk
            ? BantuanLumbungDesa::where('penduduk_id', $dataPenduduk->id)->where('sumber_input', 'warga')->latest()->get()
            : collect();

        $riwayatPenerimaan = $dataPenduduk
            ? BantuanLumbungDesa::where('penduduk_id', $dataPenduduk->id)
                ->where('sumber_input', '!=', 'warga')
                ->where('status', 'disalurkan')
                ->latest()
                ->get()
            : collect();

        return view('livewire.penduduk.dashboard-penduduk', [
            'penduduk' => $dataPenduduk,
            'riwayatSurat' => $riwayatSurat,
            'daftarPengaduan' => $daftarPengaduan,
            'riwayatDonasi' => $riwayatDonasi,
            'riwayatPenerimaan' => $riwayatPenerimaan,
        ]);
    }
}
