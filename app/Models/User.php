<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'must_change_password',
        'role',
        'desa_id',
        'is_verified',
    ];

    /**
     * Atribut yang harus disembunyikan dalam serialisasi array/JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe data casting bawaan Laravel.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function penduduk(): HasOne
    {
        return $this->hasOne(Penduduk::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        if ($this->role === 'penduduk' || str_ends_with((string) $this->email, '@simade.id') || $this->penduduk()->exists()) {
            return false;
        }

        if (in_array($this->role, ['master_admin', 'admin_desa'], true)) {
            return true;
        }

        return true;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }
}
