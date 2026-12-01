<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DokumenAmanController extends Controller
{
    public function berkasPenduduk(Request $request, Penduduk $penduduk, string $jenis): Response
    {
        $user = Auth::user();
        if (! $user || (! $user->isAdmin() && $penduduk->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        if (! in_array($jenis, ['ktp', 'kk'], true)) {
            abort(404);
        }

        $path = $jenis === 'ktp' ? $penduduk->foto_ktp : $penduduk->foto_kk;
        if (! $path) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        $label = strtoupper($jenis) . '-' . preg_replace('/[^A-Za-z0-9_-]/', '_', $penduduk->nama_lengkap);

        return $this->servePath($path, $label, $request->boolean('download'));
    }

    public function buktiPengajuan(Request $request, PengajuanSurat $pengajuan, string $key): Response
    {
        $user = Auth::user();
        $ownerUserId = $pengajuan->penduduk?->user_id;

        if (! $user || (! $user->isAdmin() && $ownerUserId !== $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke dokumen persyaratan ini.');
        }

        $berkas = is_string($pengajuan->bukti_pendukung)
            ? (json_decode($pengajuan->bukti_pendukung, true) ?? [])
            : [];

        $path = $berkas[$key] ?? null;
        if (! $path || ! is_string($path)) {
            abort(404, 'Berkas pendukung tidak ditemukan.');
        }

        $namaWarga = preg_replace('/[^A-Za-z0-9_-]/', '_', $pengajuan->penduduk?->nama_lengkap ?? 'WARGA');
        $safeKey = preg_replace('/[^A-Za-z0-9_-]/', '_', strtoupper($key));

        return $this->servePath($path, "{$namaWarga}-{$safeKey}", $request->boolean('download'));
    }

    public function suratKeluar(Request $request, PengajuanSurat $pengajuan): Response
    {
        $user = Auth::user();
        $ownerUserId = $pengajuan->penduduk?->user_id;

        if (! $user || (! $user->isAdmin() && $ownerUserId !== $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke surat ini.');
        }

        $path = $pengajuan->jalur_pdf;
        if (! $path) {
            abort(404, 'File surat PDF belum tersedia.');
        }

        $filename = basename($path);

        if (Storage::disk('local')->exists($path)) {
            return $request->boolean('download')
                ? Storage::disk('local')->download($path, $filename)
                : Storage::disk('local')->response($path, $filename);
        }

        // Fallback kompatibilitas berkas lama yang sempat tersimpan di public/
        $legacyPublicFile = public_path($path);
        if (is_file($legacyPublicFile)) {
            return $request->boolean('download')
                ? response()->download($legacyPublicFile, $filename)
                : response()->file($legacyPublicFile);
        }

        // Regenerasi otomatis PDF dari database jika berada di lingkungan serverless (/tmp ter-reset)
        if (in_array(strtolower((string) $pengajuan->status), ['disetujui', 'selesai'], true)) {
            \Carbon\Carbon::setLocale('id');
            $tanggalCetak = \Carbon\Carbon::parse($pengajuan->disetujui_pada ?? $pengajuan->updated_at ?? now())->translatedFormat('d F Y');

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('surat.template_master', [
                'nomor_surat'   => $pengajuan->nomor_surat ?? ('470/' . str_pad((string) $pengajuan->id, 3, '0', STR_PAD_LEFT) . '/SRT/' . date('Y')),
                'warga'         => $pengajuan->penduduk,
                'data_surat'    => is_string($pengajuan->data_kustom) ? (json_decode($pengajuan->data_kustom, true) ?? []) : [],
                'tanggal_cetak' => $tanggalCetak,
                'record'        => $pengajuan,
                'tte_kades'     => true,
            ])->setPaper('a4', 'portrait');

            return $request->boolean('download')
                ? $pdf->download($filename)
                : $pdf->stream($filename);
        }

        abort(404, 'File PDF tidak ditemukan di penyimpanan server.');
    }

    private function servePath(string $path, string $downloadBaseName, bool $asDownload): Response
    {
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = $ext ? "{$downloadBaseName}.{$ext}" : $downloadBaseName;

                return $asDownload
                    ? Storage::disk($disk)->download($path, $filename)
                    : Storage::disk($disk)->response($path, $filename);
            }
        }

        abort(404, 'Dokumen tidak ditemukan.');
    }
}
