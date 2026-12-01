<div class="space-y-6">

    <!-- CTA CARD ASPIRASI -->
    <div class="sky-bezel">
        <div class="sky-bezel-inner p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs text-slate-400 font-medium block mb-1">/ Suara Warga /</span>
                <h3 class="text-xl font-extrabold text-[#0B1215] tracking-tight">
                    Sampaikan Pengaduan &amp; Aspirasi
                </h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed max-w-lg">
                    Laporkan kendala infrastruktur, kebersihan lingkungan, atau pelayanan publik agar segera ditindaklanjuti perangkat desa.
                </p>
            </div>
            <a href="{{ route('pengaduan.buat') }}"
               class="w-full sm:w-auto text-center px-5 py-3 bg-[#0B1215] hover:bg-slate-800 text-white text-xs sm:text-sm font-bold rounded-full transition inline-flex items-center justify-center gap-2 shrink-0">
                <span>Buat Laporan Baru</span>
                <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-xs">↗</span>
            </a>
        </div>
    </div>

    <!-- DAFTAR LAPORAN TERBARU -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.03)] overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-[#0B1215]">Status Pengaduan Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pantau tindak lanjut laporan yang telah Anda kirimkan.</p>
            </div>

            @if(!$semuaPengaduan->isEmpty())
                <a href="{{ route('pengaduan.riwayat') }}" class="text-xs sm:text-sm font-bold text-[#0B1215] hover:text-[#0A7CFF] transition inline-flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <span>↗</span>
                </a>
            @endif
        </div>

        @if($semuaPengaduan->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm text-slate-400">Anda belum memiliki riwayat laporan pengaduan saat ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#F6F8FB] text-xs font-semibold text-slate-500 border-b border-slate-200/70">
                            <th class="px-6 py-3.5">Judul Laporan</th>
                            <th class="px-6 py-3.5 text-center w-36">Status</th>
                            <th class="px-6 py-3.5 text-right w-24">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($semuaPengaduan as $aduan)
                            <tr class="hover:bg-[#F6F8FB]/70 transition">
                                <td class="px-6 py-4 font-semibold text-[#0B1215] truncate max-w-xs md:max-w-md">
                                    {{ $aduan->judul_pengaduan }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($aduan->status === 'dikirim')
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-sky-50 text-[#0A7CFF] border border-sky-200">
                                            Dikirim
                                        </span>
                                    @elseif($aduan->status === 'diproses')
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                            Diproses
                                        </span>
                                    @elseif($aduan->status === 'selesai')
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-[#C8F963]/60 text-[#0B1215]">
                                            ✓ Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">
                                            {{ ucfirst($aduan->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('pengaduan.detail', $aduan->id) }}" class="text-xs font-bold text-[#0B1215] hover:text-[#0A7CFF]">
                                        Buka ↗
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
