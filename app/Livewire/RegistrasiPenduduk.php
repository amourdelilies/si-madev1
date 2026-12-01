<?php

namespace App\Livewire;

use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class RegistrasiPenduduk extends Component
{
    use WithFileUploads;

    public $nik, $no_kk, $nama_lengkap, $tempat_lahir, $tanggal_lahir;
    public $jenis_kelamin, $status_perkawinan, $pekerjaan, $alamat;
    public $nomor_telepon, $email;
    public $password, $password_confirmation;
    public $foto_ktp, $foto_kk;

    protected function rules(): array
    {
        return [
            'nik' => 'required|digits:16|unique:penduduk,nik',
            'no_kk' => 'required|digits:16',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:L,P',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'pekerjaan' => 'required|string|max:100',
            'nomor_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:users,email',
            'alamat' => 'required|string|max:500',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === $this->nik || $value === $this->no_kk) {
                        $fail('Demi keamanan, password tidak boleh sama dengan NIK atau Nomor KK Anda.');
                    }
                },
            ],
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_kk' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function isiDataOtomatis(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $faker = class_exists(\Faker\Factory::class)
            ? \Faker\Factory::create('id_ID')
            : null;

        $this->nik = '510202' . str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
        $this->no_kk = '510202' . str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
        $this->jenis_kelamin = random_int(0, 1) === 0 ? 'L' : 'P';

        if ($faker) {
            $this->nama_lengkap = $this->jenis_kelamin === 'L' ? $faker->name('male') : $faker->name('female');
            $this->tempat_lahir = $faker->city;
            $this->tanggal_lahir = $faker->date('Y-m-d', '2005-01-01');
            $this->alamat = $faker->address;
        } else {
            $this->nama_lengkap = $this->jenis_kelamin === 'L' ? 'I Made Pratama' : 'Ni Luh Sari Dewi';
            $this->tempat_lahir = 'Badung';
            $this->tanggal_lahir = '1998-08-17';
            $this->alamat = 'Br. Dinas Kampus, Desa Badung, Kuta Selatan';
        }

        $statusList = ['Belum Kawin', 'Kawin', 'Cerai Hidup'];
        $pekerjaanList = ['Karyawan Swasta', 'Wiraswasta', 'Petani', 'Pelajar/Mahasiswa', 'Tenaga Medis'];
        $this->status_perkawinan = $statusList[array_rand($statusList)];
        $this->pekerjaan = $pekerjaanList[array_rand($pekerjaanList)];
        $this->nomor_telepon = '0812' . random_int(10000000, 99999999);
        $this->password = 'Warga123!';
        $this->password_confirmation = 'Warga123!';
    }

    public function simpan()
    {
        $this->validate();

        $targetEmail = filled($this->email)
            ? strtolower(trim($this->email))
            : ($this->nik . '@simade.id');

        if (User::where('email', $targetEmail)->exists()) {
            $this->addError(filled($this->email) ? 'email' : 'nik', 'Akun dengan identitas tersebut sudah terdaftar.');
            return;
        }

        $pathKtp = $this->foto_ktp->store('berkas/ktp', 'local');
        $pathKk = $this->foto_kk->store('berkas/kk', 'local');

        DB::transaction(function () use ($targetEmail, $pathKtp, $pathKk) {
            $user = User::create([
                'name' => $this->nama_lengkap,
                'email' => $targetEmail,
                'password' => Hash::make($this->password),
                'must_change_password' => false,
                'role' => 'penduduk',
            ]);

            Penduduk::create([
                'user_id' => $user->id,
                'nik' => $this->nik,
                'no_kk' => $this->no_kk,
                'nama_lengkap' => $this->nama_lengkap,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'status_perkawinan' => $this->status_perkawinan,
                'pekerjaan' => $this->pekerjaan,
                'nomor_telepon' => $this->nomor_telepon ?: null,
                'alamat' => $this->alamat,
                'foto_ktp' => $pathKtp,
                'foto_kk' => $pathKk,
                'is_aktif' => false,
            ]);
        });

        session()->flash('success', 'Pendaftaran berhasil dikirim! Silakan tunggu verifikasi berkas oleh Perangkat Desa sebelum masuk menggunakan NIK & Password Anda.');

        return redirect()->route('login');
    }

    #[Layout('welcome')]
    public function render()
    {
        return view('livewire.registrasi-penduduk');
    }
}
