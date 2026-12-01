<?php
namespace App\Livewire\Pengaduan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pengaduan;
use App\Models\Penduduk;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class RiwayatPengaduan extends Component
{
    use WithPagination; // Best practice industri: gunakan trait pagination

    #[Layout('welcome')] // Otomatis menggunakan layout welcome tanpa header bar atas sesuai preferensimu
    public function render()
    {
        $dataPenduduk = Penduduk::where('user_id', Auth::id())->first();
        
        $semuaPengaduan = collect();

        if ($dataPenduduk) {
            $semuaPengaduan = Pengaduan::where('penduduk_id', $dataPenduduk->id)
                ->latest()
                ->paginate(10);
        } else {
            $semuaPengaduan = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
        }

        return view('livewire.pengaduan.riwayat-pengaduan', [
            'semuaPengaduan' => $semuaPengaduan
        ]);
    }
}