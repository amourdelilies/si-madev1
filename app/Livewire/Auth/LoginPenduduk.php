<?php

namespace App\Livewire\Auth;

use App\Models\Penduduk;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

class LoginPenduduk extends Component
{
    public $nik;
    public $password;

    protected $rules = [
        'nik' => 'required|digits:16',
        'password' => 'required|string|min:6',
    ];

    public function mount()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect('/admin')
                : redirect()->route('penduduk.dashboard');
        }
    }

    public function isiDataOtomatis(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $this->nik = '5102021708997062';
        $this->password = 'Warga123!';
    }

    public function login()
    {
        $this->validate();

        $throttleKey = Str::transliterate($this->nik . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            session()->flash('error', "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.");
            return;
        }

        $penduduk = Penduduk::where('nik', $this->nik)->first();

        $credentials = ($penduduk && $penduduk->user_id)
            ? ['id' => $penduduk->user_id, 'password' => $this->password]
            : ['email' => $this->nik . '@simade.id', 'password' => $this->password];

        if (Auth::attempt($credentials)) {
            $penduduk ??= Penduduk::where('user_id', Auth::id())->first();

            if (! $penduduk || ! $penduduk->is_aktif) {
                Auth::logout();
                session()->invalidate();
                session()->regenerateToken();

                session()->flash('error', 'Akun Anda belum aktif. Silakan tunggu verifikasi berkas oleh Perangkat Desa.');
                return;
            }

            RateLimiter::clear($throttleKey);
            session()->regenerate();

            return redirect()->route('penduduk.dashboard');
        }

        RateLimiter::hit($throttleKey, 60);
        session()->flash('error', 'NIK atau Password yang Anda masukkan tidak sesuai.');
    }

    #[Layout('welcome')]
    public function render()
    {
        return view('livewire.auth.login-penduduk');
    }
}
