<?php

namespace Tests\Feature;

use App\Livewire\Auth\LoginPenduduk;
use App\Livewire\Penduduk\DashboardPenduduk;
use App\Livewire\RegistrasiPenduduk;
use App\Models\Inventaris;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrations_and_database_seeder_run_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@gmail.com',
            'role' => 'master_admin',
        ]);
        $this->assertDatabaseCount('jenis_surat', 9);
        $this->assertGreaterThan(0, Inventaris::count());
    }

    public function test_filament_admin_panel_allows_admin_and_blocks_warga(): void
    {
        $panel = Filament::getPanel('admin');

        $admin = User::factory()->create([
            'email' => 'admin@desa.id',
            'role' => 'admin_desa',
        ]);

        $wargaUser = User::factory()->create([
            'email' => '5102021234567890@simade.id',
            'role' => 'penduduk',
        ]);

        $this->assertTrue($admin->canAccessPanel($panel));
        $this->assertFalse($wargaUser->canAccessPanel($panel));

        $this->actingAs($wargaUser)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();
    }

    public function test_registrasi_stores_private_files_and_requires_verification_before_login(): void
    {
        Storage::fake('local');

        // 1. Menolak jika warga mencoba memakai Nomor KK sebagai password
        Livewire::test(RegistrasiPenduduk::class)
            ->set('nik', '5102029988776655')
            ->set('no_kk', '5102021122334455')
            ->set('nama_lengkap', 'I Wayan Dharma')
            ->set('tempat_lahir', 'Badung')
            ->set('tanggal_lahir', '1995-04-10')
            ->set('jenis_kelamin', 'L')
            ->set('status_perkawinan', 'Kawin')
            ->set('pekerjaan', 'Wiraswasta')
            ->set('alamat', 'Br. Dinas Semeton, Badung')
            ->set('password', '5102021122334455')
            ->set('password_confirmation', '5102021122334455')
            ->set('foto_ktp', UploadedFile::fake()->image('ktp.jpg'))
            ->set('foto_kk', UploadedFile::fake()->image('kk.jpg'))
            ->call('simpan')
            ->assertHasErrors(['password']);

        // 2. Registrasi valid menggunakan password pribadi
        Livewire::test(RegistrasiPenduduk::class)
            ->set('nik', '5102029988776655')
            ->set('no_kk', '5102021122334455')
            ->set('nama_lengkap', 'I Wayan Dharma')
            ->set('tempat_lahir', 'Badung')
            ->set('tanggal_lahir', '1995-04-10')
            ->set('jenis_kelamin', 'L')
            ->set('status_perkawinan', 'Kawin')
            ->set('pekerjaan', 'Wiraswasta')
            ->set('email', 'wayan.dharma@example.com')
            ->set('alamat', 'Br. Dinas Semeton, Badung')
            ->set('password', 'RahasiaDesa99!')
            ->set('password_confirmation', 'RahasiaDesa99!')
            ->set('foto_ktp', UploadedFile::fake()->image('ktp.jpg'))
            ->set('foto_kk', UploadedFile::fake()->image('kk.jpg'))
            ->call('simpan')
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $penduduk = Penduduk::where('nik', '5102029988776655')->firstOrFail();
        $this->assertFalse((bool) $penduduk->is_aktif);
        Storage::disk('local')->assertExists($penduduk->foto_ktp);
        Storage::disk('local')->assertExists($penduduk->foto_kk);

        // Login ditolak sebelum diverifikasi admin
        Livewire::test(LoginPenduduk::class)
            ->set('nik', '5102029988776655')
            ->set('password', 'RahasiaDesa99!')
            ->call('login')
            ->assertNoRedirect();

        $this->assertGuest();

        // Setelah diaktifkan oleh perangkat desa, login dengan Nomor KK tetap ditolak!
        $penduduk->update(['is_aktif' => true]);

        Livewire::test(LoginPenduduk::class)
            ->set('nik', '5102029988776655')
            ->set('password', '5102021122334455')
            ->call('login')
            ->assertNoRedirect();

        $this->assertGuest();

        // Login berhasil dengan NIK + Password pribadi
        Livewire::test(LoginPenduduk::class)
            ->set('nik', '5102029988776655')
            ->set('password', 'RahasiaDesa99!')
            ->call('login')
            ->assertRedirect(route('penduduk.dashboard'));

        $this->assertAuthenticatedAs($penduduk->user);
    }

    public function test_mandatory_password_change_and_reset_flow(): void
    {
        $user = User::create([
            'name' => 'I Kadek Surya',
            'email' => 'kadek@example.com',
            'password' => Hash::make('Desa1234!'),
            'must_change_password' => true,
            'role' => 'penduduk',
        ]);

        Penduduk::create([
            'user_id' => $user->id,
            'nik' => '5102023333444455',
            'no_kk' => '5102023333444466',
            'nama_lengkap' => 'I Kadek Surya',
            'tempat_lahir' => 'Badung',
            'tanggal_lahir' => '1992-03-03',
            'jenis_kelamin' => 'L',
            'status_perkawinan' => 'Kawin',
            'pekerjaan' => 'Petani',
            'alamat' => 'Desa Badung',
            'is_aktif' => true,
        ]);

        // Saat must_change_password = true, warga bisa langsung set password baru tanpa password lama
        Livewire::actingAs($user)
            ->test(DashboardPenduduk::class)
            ->set('password_baru', 'PasswordBaruAman88!')
            ->set('password_baru_confirmation', 'PasswordBaruAman88!')
            ->call('ubahPassword')
            ->assertHasNoErrors();

        $this->assertFalse((bool) $user->fresh()->must_change_password);
        $this->assertTrue(Hash::check('PasswordBaruAman88!', $user->fresh()->password));

        // Uji alur reset password dengan token resmi
        $token = \Illuminate\Support\Facades\Password::broker()->createToken($user->fresh());

        Livewire::test(\App\Livewire\Auth\ResetPasswordPenduduk::class, ['token' => $token])
            ->set('nik', '5102023333444455')
            ->set('password', 'PasswordPulih99!')
            ->set('password_confirmation', 'PasswordPulih99!')
            ->call('simpanPasswordBaru')
            ->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('PasswordPulih99!', $user->fresh()->password));
    }

    public function test_surat_upload_blocks_php_files_and_protects_private_documents(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $wargaUser = User::create([
            'name' => 'Ni Ketut Ayu',
            'email' => '5102025544332211@simade.id',
            'password' => Hash::make('5102026677889900'),
            'role' => 'penduduk',
        ]);

        $penduduk = Penduduk::create([
            'user_id' => $wargaUser->id,
            'nik' => '5102025544332211',
            'no_kk' => '5102026677889900',
            'nama_lengkap' => 'Ni Ketut Ayu',
            'tempat_lahir' => 'Badung',
            'tanggal_lahir' => '1997-01-20',
            'jenis_kelamin' => 'P',
            'status_perkawinan' => 'Kawin',
            'pekerjaan' => 'Wiraswasta',
            'alamat' => 'Jimbaran',
            'is_aktif' => true,
        ]);

        // 1. Coba unggah file .php berbahaya pada field opsional -> wajib ditolak!
        Livewire::actingAs($wargaUser)
            ->test(DashboardPenduduk::class)
            ->set('jenis_surat', 'Surat Keterangan Usaha (SKU)')
            ->set('keperluan', 'Pengajuan modal usaha mikro')
            ->set('data_kustom.nama_usaha', 'Warung Ayu')
            ->set('data_kustom.jenis_usaha', 'Kuliner')
            ->set('data_kustom.lama_usaha', '2024-01-01')
            ->set('data_kustom.alamat_usaha', 'Jimbaran')
            ->set('bukti_pendukung.foto_usaha', UploadedFile::fake()->image('usaha.jpg'))
            ->set('bukti_pendukung.pengantar_rt', UploadedFile::fake()->create('shell.php', 10, 'text/x-php'))
            ->call('ajukanSurat')
            ->assertHasErrors(['bukti_pendukung.pengantar_rt']);

        // 2. Unggah file valid (.jpg & .pdf) -> sukses tersimpan di private disk
        Livewire::actingAs($wargaUser)
            ->test(DashboardPenduduk::class)
            ->set('jenis_surat', 'Surat Keterangan Usaha (SKU)')
            ->set('keperluan', 'Pengajuan modal usaha mikro')
            ->set('data_kustom.nama_usaha', 'Warung Ayu')
            ->set('data_kustom.jenis_usaha', 'Kuliner')
            ->set('data_kustom.lama_usaha', '2024-01-01')
            ->set('data_kustom.alamat_usaha', 'Jimbaran')
            ->set('bukti_pendukung.foto_usaha', UploadedFile::fake()->image('usaha.jpg'))
            ->set('bukti_pendukung.pengantar_rt', UploadedFile::fake()->create('pengantar.pdf', 100, 'application/pdf'))
            ->call('ajukanSurat')
            ->assertHasNoErrors();

        $pengajuan = PengajuanSurat::where('penduduk_id', $penduduk->id)->firstOrFail();

        // 3. Warga lain tidak boleh mengintip berkas milik warga ini (403)
        $otherWarga = User::create([
            'name' => 'Warga Lain',
            'email' => '5102020000111122@simade.id',
            'password' => Hash::make('5102020000111133'),
            'role' => 'penduduk',
        ]);

        $this->actingAs($otherWarga)
            ->get(route('dokumen.pengajuan.bukti', ['pengajuan' => $pengajuan->id, 'key' => 'foto_usaha']))
            ->assertForbidden();

        // Pemilik asli & Admin diizinkan mengakses
        $this->actingAs($wargaUser)
            ->get(route('dokumen.pengajuan.bukti', ['pengajuan' => $pengajuan->id, 'key' => 'foto_usaha']))
            ->assertOk();
    }

    public function test_inventaris_print_routes_require_admin_and_support_bulk_print(): void
    {
        $this->seed(DatabaseSeeder::class);
        $item = Inventaris::firstOrFail();

        // Guest diarahkan ke login
        $this->get(route('inventaris.print-single', $item->id))
            ->assertRedirect(route('login'));

        // Warga ditolak 403
        $warga = User::factory()->create([
            'email' => '5102027777888899@simade.id',
            'role' => 'penduduk',
        ]);
        $this->actingAs($warga)
            ->get(route('inventaris.print-single', $item->id))
            ->assertForbidden();

        // Admin sukses mencetak single maupun bulk PDF
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('inventaris.print-single', $item->id))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('inventaris.print-bulk', ['ids' => [$item->id]]))
            ->assertOk();
    }

    public function test_all_warga_pages_render_without_blade_errors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('login'))->assertOk()->assertSee('Akun Warga');
        $this->get(route('registrasi'))->assertOk()->assertSee('Pendaftaran Warga Baru');
        $this->get(route('password.lupa'))->assertOk()->assertSee('Lupa Password Warga');

        $warga = User::create([
            'name' => 'I Made Sudiana',
            'email' => '5102028888999900@simade.id',
            'password' => Hash::make('5102028888999911'),
            'role' => 'penduduk',
        ]);

        $penduduk = Penduduk::create([
            'user_id' => $warga->id,
            'nik' => '5102028888999900',
            'no_kk' => '5102028888999911',
            'nama_lengkap' => 'I Made Sudiana',
            'tempat_lahir' => 'Badung',
            'tanggal_lahir' => '1990-06-12',
            'jenis_kelamin' => 'L',
            'status_perkawinan' => 'Kawin',
            'pekerjaan' => 'Petani',
            'alamat' => 'Br. Semeton, Desa Badung',
            'is_aktif' => true,
        ]);

        $aduan = \App\Models\Pengaduan::create([
            'penduduk_id' => $penduduk->id,
            'judul_pengaduan' => 'Perbaikan saluran irigasi subak',
            'kategori' => 'infrastruktur',
            'deskripsi_pengaduan' => 'Saluran air di timur balai banjar tersumbat lumpur.',
            'status' => 'diproses',
            'tindak_lanjut' => 'Tim teknis desa dijadwalkan turun besok pagi.',
        ]);

        $this->actingAs($warga)->get(route('penduduk.dashboard'))
            ->assertOk()
            ->assertSee('Keluar Akun');
        $this->actingAs($warga)->get(route('pengaduan.buat'))
            ->assertOk()
            ->assertSee('Keluar Akun');
        $this->actingAs($warga)->get(route('pengaduan.riwayat'))->assertOk();
        $this->actingAs($warga)->get(route('pengaduan.detail', $aduan->id))
            ->assertOk()
            ->assertSee('Tanggapan Resmi Perangkat Desa');

        // Uji tombol POST /logout di pojok kanan atas
        $this->actingAs($warga)
            ->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
