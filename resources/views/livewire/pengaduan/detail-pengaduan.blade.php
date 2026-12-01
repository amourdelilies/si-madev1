<div class="max-w-4xl mx-auto my-2">
    <div class="sky-bezel">
        <div class="sky-bezel-inner overflow-hidden">

            <!-- HEADER TIKET -->
            <div class="p-6 sm:p-7 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('pengaduan.riwayat') }}" class="w-9 h-9 bg-[#F6F8FB] border border-slate-200/80 text-[#0B1215] hover:bg-[#C8F963] rounded-full flex items-center justify-center transition font-bold text-sm">
                        &larr;
                    </a>
                    <div>
                        <span class="text-xs font-mono text-slate-400 block">Tiket #{{ str_pad((string) $pengaduan->id, 4, '0', STR_PAD_LEFT) }}</span>
                        <h1 class="text-lg sm:text-xl font-bold text-[#0B1215]">Detail Laporan Pengaduan</h1>
                    </div>
                </div>

                <div>
                    @if($pengaduan->status === 'dikirim')
                        <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-sky-50 text-[#0A7CFF] border border-sky-200">● Dikirim</span>
                    @elseif($pengaduan->status === 'diproses')
                        <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200">● Sedang Diproses</span>
                    @elseif($pengaduan->status === 'selesai')
                        <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-[#C8F963] text-[#0B1215]">✓ Selesai Ditangani</span>
                    @else
                        <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600">● {{ ucfirst($pengaduan->status) }}</span>
                    @endif
                </div>
            </div>

            <!-- ISI LAPORAN -->
            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 space-y-6">
                    <div>
                        <span class="text-xs font-medium text-slate-400">/ Judul Laporan /</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B1215] mt-1">{{ $pengaduan->judul_pengaduan }}</h2>
                    </div>

                    <div>
                        <span class="text-xs font-medium text-slate-400">/ Kronologi Lengkap /</span>
                        <div class="text-sm text-slate-700 leading-relaxed mt-2 bg-[#F6F8FB] p-5 rounded-2xl border border-slate-200/70">
                            {!! nl2br(e($pengaduan->deskripsi_pengaduan)) !!}
                        </div>
                    </div>

                    @if($pengaduan->tindak_lanjut)
                        <div class="bg-sky-50/70 border border-sky-200 rounded-2xl p-5 space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-[10px] font-bold">✓</span>
                                <span class="text-xs font-bold text-[#0B1215] uppercase tracking-wider">Tanggapan Resmi Perangkat Desa</span>
                            </div>
                            <p class="text-sm text-slate-800 leading-relaxed pt-1">{!! nl2br(e($pengaduan->tindak_lanjut)) !!}</p>
                        </div>
                    @endif
                </div>

                <!-- META TIKET -->
                <div class="bg-[#F6F8FB] p-5 rounded-2xl border border-slate-200/70 space-y-4 self-start">
                    <h3 class="text-xs font-bold text-[#0B1215] uppercase tracking-wider border-b border-slate-200/80 pb-2.5">Informasi Tiket</h3>

                    <div>
                        <p class="text-xs font-medium text-slate-400">Kategori</p>
                        <p class="text-sm font-bold text-[#0B1215] mt-1 capitalize">{{ $pengaduan->kategori }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-400">Waktu Pengajuan</p>
                        <p class="text-sm font-mono font-semibold text-[#0B1215] mt-1">
                            {{ $pengaduan->created_at->format('d M Y') }}
                            <span class="text-slate-400 text-xs font-normal">({{ $pengaduan->created_at->format('H:i') }})</span>
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-400">Pembaruan Terakhir</p>
                        <p class="text-sm font-medium text-slate-700 mt-1">{{ $pengaduan->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#F6F8FB] border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs sm:text-sm">
                <a href="{{ route('pengaduan.riwayat') }}" class="font-bold text-slate-600 hover:text-[#0B1215] transition">
                    &larr; Kembali ke Daftar Riwayat
                </a>

                @if($pengaduan->status === 'dikirim')
                    <span class="text-xs text-slate-600 font-semibold bg-white px-3 py-1 rounded-full border border-slate-200 self-start sm:self-auto">
                        Menunggu Tinjauan Perangkat Desa
                    </span>
                @endif
            </div>

        </div>
    </div>
</div>
