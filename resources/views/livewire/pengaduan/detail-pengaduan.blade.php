<div class="max-w-4xl mx-auto my-2">
    <div class="surface-card overflow-hidden">

        <!-- HEADER TIKET -->
        <div class="p-6 sm:p-7 border-b border-[#E6EEE8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <a href="{{ route('pengaduan.riwayat') }}" class="w-10 h-10 bg-[#F2F7F3] border border-[#CFE0D4] text-[#1B4332] hover:bg-[#EAF3EC] rounded-xl flex items-center justify-center transition" aria-label="Kembali ke riwayat pengaduan">
                    <x-heroicon-o-arrow-left class="w-5 h-5" />
                </a>
                <div>
                    <span class="text-xs font-semibold text-[#526558] block">Tiket #{{ str_pad((string) $pengaduan->id, 4, '0', STR_PAD_LEFT) }}</span>
                    <h1 class="text-lg sm:text-xl font-bold text-[#16241B]">Detail Laporan Pengaduan</h1>
                </div>
            </div>

            <div>
                @if($pengaduan->status === 'dikirim')
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 text-xs font-semibold rounded-full bg-[#EAF3EC] text-[#1B4332] border border-[#B7D3C0]">
                        <x-heroicon-o-paper-airplane class="w-3.5 h-3.5" />
                        <span>Dikirim</span>
                    </span>
                @elseif($pengaduan->status === 'diproses')
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        <x-heroicon-o-clock class="w-3.5 h-3.5" />
                        <span>Sedang Diproses</span>
                    </span>
                @elseif($pengaduan->status === 'selesai')
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 text-xs font-semibold rounded-full bg-[#1B4332] text-white">
                        <x-heroicon-o-check-circle class="w-3.5 h-3.5" />
                        <span>Selesai Ditangani</span>
                    </span>
                @else
                    <span class="inline-flex items-center px-3.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">{{ ucfirst($pengaduan->status) }}</span>
                @endif
            </div>
        </div>

        <!-- ISI LAPORAN -->
        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Judul Laporan</span>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#16241B] mt-1">{{ $pengaduan->judul_pengaduan }}</h2>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Kronologi Lengkap</span>
                    <div class="text-[15px] text-[#2C3E32] leading-relaxed mt-2 bg-[#F7FAF8] p-5 rounded-xl border border-[#E2ECE4]">
                        {!! nl2br(e($pengaduan->deskripsi_pengaduan)) !!}
                    </div>
                </div>

                @if($pengaduan->tindak_lanjut)
                    <div class="bg-[#EAF3EC] border border-[#B7D3C0] rounded-xl p-5 space-y-1.5">
                        <span class="text-xs font-bold text-[#1B4332] uppercase tracking-wider inline-flex items-center gap-1.5">
                            <x-heroicon-o-chat-bubble-bottom-center-text class="w-4 h-4 text-[#2D6A4F]" />
                            <span>Tanggapan Resmi Perangkat Desa</span>
                        </span>
                        <p class="text-[15px] text-[#16241B] leading-relaxed pt-1">{!! nl2br(e($pengaduan->tindak_lanjut)) !!}</p>
                    </div>
                @endif
            </div>

            <!-- INFORMASI TIKET -->
            <div class="bg-[#F7FAF8] p-5 rounded-xl border border-[#E2ECE4] space-y-4 self-start">
                <h3 class="text-xs font-bold text-[#1B4332] uppercase tracking-wider border-b border-[#DCE7DF] pb-2.5">Informasi Tiket</h3>

                <div>
                    <p class="text-xs font-medium text-[#526558]">Kategori</p>
                    <p class="text-sm font-bold text-[#16241B] mt-1 capitalize">{{ $pengaduan->kategori }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-[#526558]">Waktu Pengajuan</p>
                    <p class="text-sm font-semibold text-[#16241B] mt-1">
                        {{ $pengaduan->created_at->format('d M Y') }}
                        <span class="text-[#526558] text-xs font-normal">({{ $pengaduan->created_at->format('H:i') }})</span>
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-[#526558]">Pembaruan Terakhir</p>
                    <p class="text-sm font-medium text-[#334438] mt-1">{{ $pengaduan->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-[#F7FAF8] border-t border-[#E6EEE8] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
            <a href="{{ route('pengaduan.riwayat') }}" class="font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1.5">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                <span>Kembali ke Daftar Riwayat</span>
            </a>

            @if($pengaduan->status === 'dikirim')
                <span class="text-xs text-[#47584D] font-medium bg-white px-3 py-1 rounded-full border border-[#DCE7DF] self-start sm:self-auto inline-flex items-center gap-1.5">
                    <x-heroicon-o-clock class="w-3.5 h-3.5 text-[#2D6A4F]" />
                    <span>Menunggu Tinjauan Perangkat Desa</span>
                </span>
            @endif
        </div>

    </div>
</div>
