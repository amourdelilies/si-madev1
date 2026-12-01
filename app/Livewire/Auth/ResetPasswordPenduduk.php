<?php

namespace App\Livewire\Auth;

use App\Models\Penduduk;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ResetPasswordPenduduk extends Component
{
    public string $token = '';
    public string $nik = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->nik = (string) request()->query('nik', '');
    }

    public function simpanPasswordBaru()
    {
        $penduduk = Penduduk::with('user')->where('nik', $this->nik)->first();

        $this->validate([
            'nik' => 'required|digits:16',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, \Closure $fail) use ($penduduk): void {
                    if ($value === $this->nik || ($penduduk && $value === $penduduk->no_kk)) {
                        $fail('Demi keamanan, password baru tidak boleh sama dengan NIK atau Nomor KK.');
                    }
                },
            ],
        ]);

        $user = $penduduk?->user;
        if (! $user || ! Password::broker()->tokenExists($user, $this->token)) {
            session()->flash('error', 'Tautan atur ulang password tidak valid atau sudah kedaluwarsa.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->password),
            'must_change_password' => false,
        ]);

        Password::broker()->deleteToken($user);

        session()->flash('success', 'Password Anda berhasil diperbarui! Silakan masuk menggunakan NIK dan password baru Anda.');

        return redirect()->route('login');
    }

    #[Layout('welcome')]
    public function render()
    {
        return view('livewire.auth.reset-password-penduduk');
    }
}
