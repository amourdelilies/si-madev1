<?php

namespace App\Livewire\Auth;

use App\Models\Penduduk;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

class LupaPasswordPenduduk extends Component
{
    public $nik;
    public $email;

    protected $rules = [
        'nik' => 'required|digits:16',
        'email' => 'required|email',
    ];

    public function kirimTautan(): void
    {
        $this->validate();

        $throttleKey = 'forgot-pw|' . $this->nik . '|' . request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            session()->flash('error', "Mohon tunggu {$seconds} detik sebelum mengirim ulang permintaan.");
            return;
        }

        RateLimiter::hit($throttleKey, 60);

        $penduduk = Penduduk::with('user')->where('nik', $this->nik)->first();
        $user = $penduduk?->user;

        $normalizedEmail = strtolower(trim($this->email));

        if (
            $user &&
            ! str_ends_with((string) $user->email, '@simade.id') &&
            strtolower($user->email) === $normalizedEmail
        ) {
            $token = Password::broker()->createToken($user);
            $resetUrl = route('password.reset', [
                'token' => $token,
                'nik' => $this->nik,
            ]);

            try {
                Mail::raw(
                    "Halo {$user->name},\n\nKami menerima permintaan pengaturan ulang password akun SI-MADE Anda.\nSilakan klik tautan berikut (berlaku 60 menit):\n\n{$resetUrl}\n\nJika Anda tidak merasa meminta ini, abaikan pesan ini.",
                    function ($message) use ($user) {
                        $message->to($user->email)
                            ->subject('Atur Ulang Password Akun Warga — SI-MADE');
                    }
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Pesan generik yang aman agar tidak membocorkan terdaftar/tidaknya NIK & email
        session()->flash(
            'success',
            'Jika NIK dan Email cocok dengan data terdaftar, tautan atur ulang password telah dikirim ke kotak masuk email Anda. Jika belum mendaftarkan email, silakan hubungi Perangkat Desa untuk reset langsung.'
        );

        $this->reset(['email']);
    }

    #[Layout('welcome')]
    public function render()
    {
        return view('livewire.auth.lupa-password-penduduk');
    }
}
