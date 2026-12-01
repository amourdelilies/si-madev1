<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $desa = Desa::firstOrCreate(
            ['kode_desa' => '51.03.05.2001'],
            [
                'nama_desa' => 'Desa Badung',
                'alamat_kantor' => 'Jl. Raya Kampus Unud, Bukit Jimbaran, Badung, Bali - 80361',
                'kepala_desa' => 'I Gede Sukarja, S.Kom.',
            ]
        );

        User::firstOrCreate(
            ['email' => env('ADMIN_INITIAL_EMAIL', 'admin@gmail.com')],
            [
                'name' => 'Administrator Desa',
                'password' => Hash::make(env('ADMIN_INITIAL_PASSWORD', 'password')),
                'role' => 'master_admin',
                'desa_id' => $desa->id,
                'is_verified' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            JenisSuratSeeder::class,
        ]);

        if (app()->environment(['local', 'testing']) || filter_var(env('SEED_DEMO_DATA', false), FILTER_VALIDATE_BOOLEAN)) {
            User::updateOrCreate(
                ['email' => 'admin.demo@desa.id'],
                [
                    'name' => 'Admin Demo Desa',
                    'password' => Hash::make('admin12345'),
                    'role' => 'master_admin',
                    'desa_id' => $desa->id,
                    'is_verified' => true,
                    'email_verified_at' => now(),
                ]
            );

            $this->call([
                PendudukDemoSeeder::class,
                InventarisSeeder::class,
            ]);
        }
    }
}
