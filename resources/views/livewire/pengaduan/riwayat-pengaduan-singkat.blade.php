<div class="space-y-6">

    <!-- KARTU AJAKAN ASPIRASI -->
    <div class="surface-card p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Suara Warga</p>
            <h3 class="text-xl font-extrabold text-[#16241B]">
                Sampaikan Pengaduan &amp; Aspirasi
            </h3>
            <p class="text-sm text-[#47584D] mt-1 leading-relaxed max-w-lg">
                Laporkan kendala fasilitas umum, kebersihan lingkungan, atau pelayanan publik agar segera ditindaklanjuti perangkat desa.
            </p>
        </div>
        <a href="{{ route('pengaduan.buat') }}"
           class="w-full sm:w-auto text-center px-5 py-3 bg-[#1B4332] hover:bg-[#143325] text-white text-sm font-semibold rounded-xl transition inline-flex items-center justify-center gap-2 shrink-0">
            <x-heroicon-o-plus class="w-4 h-4" />
            <span>Buat Laporan Baru</span>
        </a>
    </div>

    <!-- DAFTAR LAPORAN TERBARU -->
    <div class="surface-card overflow-hidden">
        <div class="px-6 py-5 border-b border-[#E6EEE8] flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-[#16241B]">Status Pengaduan Terbaru</h3>
                <p class="text-xs sm:text-sm text-[#526558] mt-0.5">Pantau tindak lanjut laporan yang telah Anda kirimkan.</p>
            </div>

            @if(!$semuaPengaduan->isEmpty())
                <a href="{{ route('pengaduan.riwayat') }}" class="text-sm font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <x-heroicon-o-arrow-right class="w-4 h-4" />
                </a>
            @endif
        </div>

        @if($semuaPengaduan->isEmpty())
            <div class="p-10 text-center">
                <x-heroicon-o-inbox class="w-8 h-8 text-[#94A89A] mx-auto mb-2" />
                <p class="text-sm text-[#526558]">Anda belum memiliki riwayat laporan pengaduan saat ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#F7FAF8] text-xs font-semibold text-[#47584D] border-b border-[#E6EEE8]">
                            <th class="px-6 py-3.5">Judul Laporan</th>
                            <th class="px-6 py-3.5 text-center w-36">Status</th>
                            <th class="px-6 py-3.5 text-right w-24">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EDF2EE]">
                        @foreach($semuaPengaduan as $aduan)
                            <tr class="hover:bg-[#F8FAF8] transition">
                                <td class="px-6 py-4 font-semibold text-[#16241B] truncate max-w-xs md:max-w-md">
                                    {{ $aduan->judul_pengaduan }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($aduan->status === 'dikirim')
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-[#EAF3EC] text-[#1B4332] border border-[#B7D3C0]">
                                            Dikirim
                                        </span>
                                    @elseif($aduan->status === 'diproses')
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                            Diproses
                                        </span>
                                    @elseif($aduan->status === 'selesai')
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-[#1B4332] text-white">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">
                                            {{ ucfirst($aduan->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('pengaduan.detail', $aduan->id) }}" class="text-xs font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1">
                                        <span>Buka</span>
                                        <x-heroicon-o-arrow-right class="w-3.5 h-3.5" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
