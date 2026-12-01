<?php

use App\Http\Controllers\DokumenAmanController;
use App\Livewire\Auth\LoginPenduduk;
use App\Livewire\Auth\LupaPasswordPenduduk;
use App\Livewire\Auth\ResetPasswordPenduduk;
use App\Livewire\Penduduk\DashboardPenduduk;
use App\Livewire\Pengaduan\CreatePengaduan;
use App\Livewire\Pengaduan\DetailPengaduan;
use App\Livewire\Pengaduan\RiwayatPengaduan;
use App\Livewire\RegistrasiPenduduk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalJenisSurat = \Illuminate\Support\Facades\Schema::hasTable('jenis_surat')
        ? (\App\Models\JenisSurat::count() ?: 8)
        : 8;

    return view('landing', compact('totalJenisSurat'));
})->name('beranda');

Route::get('/registrasi', RegistrasiPenduduk::class)->name('registrasi');
Route::get('/login', LoginPenduduk::class)->name('login');
Route::get('/lupa-password', LupaPasswordPenduduk::class)->name('password.lupa');
Route::get('/reset-password/{token}', ResetPasswordPenduduk::class)->name('password.reset');

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari akun dengan aman.');
    })->name('logout');

    Route::get('/warga/dashboard', DashboardPenduduk::class)->name('penduduk.dashboard');

    Route::get('/pengaduan/create', CreatePengaduan::class)->name('pengaduan.buat');
    Route::get('/pengaduan/riwayat', RiwayatPengaduan::class)->name('pengaduan.riwayat');
    Route::get('/pengaduan/riwayat/{id}', DetailPengaduan::class)->name('pengaduan.detail');

    // Route dokumen terproteksi (hanya pemilik berkas atau perangkat desa/admin)
    Route::get('/dokumen/penduduk/{penduduk}/{jenis}', [DokumenAmanController::class, 'berkasPenduduk'])
        ->name('dokumen.penduduk');
    Route::get('/dokumen/pengajuan/{pengajuan}/bukti/{key}', [DokumenAmanController::class, 'buktiPengajuan'])
        ->name('dokumen.pengajuan.bukti');
    Route::get('/dokumen/pengajuan/{pengajuan}/surat', [DokumenAmanController::class, 'suratKeluar'])
        ->name('dokumen.pengajuan.surat');

    // Route cetak label inventaris khusus Admin
    Route::get('/inventaris/print-single/{id}', function ($id) {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Akses khusus perangkat desa.');

        $item = DB::table('inventaris')->where('id', $id)->first();
        if (! $item) {
            abort(404, 'Data inventaris tidak ditemukan.');
        }

        $pdf = Pdf::loadView('inventaris.print', compact('item'))
            ->setPaper([0, 0, 283.46, 141.73], 'portrait');

        $safeFileName = preg_replace('/[^A-Za-z0-9_-]/', '-', $item->kode_barang);

        return $pdf->stream("stiker-{$safeFileName}.pdf");
    })->name('inventaris.print-single');

    Route::get('/inventaris/print-bulk', function (Request $request) {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Akses khusus perangkat desa.');

        $ids = array_filter(array_map('intval', (array) $request->query('ids', [])));
        if (empty($ids)) {
            abort(400, 'Tidak ada data inventaris yang dipilih.');
        }

        $items = DB::table('inventaris')->whereIn('id', $ids)->get();
        if ($items->isEmpty()) {
            abort(404, 'Data inventaris tidak ditemukan.');
        }

        $pdf = Pdf::loadView('inventaris.print-bulk', compact('items'))
            ->setPaper([0, 0, 283.46, 141.73], 'portrait');

        return $pdf->stream('stiker-inventaris-massal.pdf');
    })->name('inventaris.print-bulk');
});
