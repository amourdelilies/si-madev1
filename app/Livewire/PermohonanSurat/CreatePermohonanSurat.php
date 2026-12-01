<?php

namespace App\Livewire\PermohonanSurat;

use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreatePermohonanSurat extends Component
{
    use WithFileUploads;

    public $jenis_surat_id;
    public $keperluan;
    public $foto_usaha;
    public $nota_bahan;
    public $data_kustom = [];
    public $currentSlug = '';

    public function updatedJenisSuratId($value): void
    {
        $this->data_kustom = [];

        $jenisSurat = JenisSurat::find($value);
        $this->currentSlug = $jenisSurat ? $jenisSurat->slug : '';
    }

    public function kirimPermohonan()
    {
        $penduduk = Auth::user()?->penduduk;
        if (! $penduduk || ! $penduduk->is_aktif) {
            abort(403, 'Akun warga belum terverifikasi.');
        }

        $this->validate([
            'jenis_surat_id' => 'required|exists:jenis_surat,id',
            'keperluan' => 'required|string|min:5|max:500',
            'foto_usaha' => $this->currentSlug === 'surat-keterangan-usaha-sku' ? 'required|image|mimes:jpg,jpeg,png|max:2048' : 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nota_bahan' => $this->currentSlug === 'surat-keterangan-usaha-sku' ? 'required|image|mimes:jpg,jpeg,png|max:2048' : 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $jenisSurat = JenisSurat::findOrFail($this->jenis_surat_id);

        $berkas = [];
        if ($this->foto_usaha) {
            $berkas['foto_usaha'] = $this->foto_usaha->store('bukti_pendukung', 'local');
        }
        if ($this->nota_bahan) {
            $berkas['nota_insidentil'] = $this->nota_bahan->store('bukti_pendukung', 'local');
        }

        PengajuanSurat::create([
            'penduduk_id' => $penduduk->id,
            'jenis_surat_id' => $jenisSurat->id,
            'jenis_surat' => $jenisSurat->nama_surat,
            'keperluan' => $this->keperluan,
            'alasan_pengajuan' => $this->keperluan,
            'status' => 'pending',
            'bukti_pendukung' => json_encode($berkas),
            'data_kustom' => json_encode($this->data_kustom),
        ]);

        session()->flash('message', 'Permohonan surat Anda berhasil dikirim ke admin desa!');

        return redirect()->route('penduduk.dashboard');
    }

    public function render()
    {
        return view('livewire.permohonan-surat.create-permohonan-surat', [
            'daftarJenisSurat' => JenisSurat::where('is_aktif', true)->get(),
        ]);
    }
}
