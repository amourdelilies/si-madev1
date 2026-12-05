<div class="max-w-5xl mx-auto my-2 space-y-5">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 px-1">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Arsip Aspirasi</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#16241B]">
                Riwayat Pengaduan Anda
            </h1>
        </div>

        <a href="{{ route('pengaduan.buat') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1B4332] hover:bg-[#143325] text-white text-sm font-semibold rounded-xl shadow-sm transition shrink-0">
            <x-heroicon-o-plus class="w-4 h-4" />
            <span>Buat Laporan Baru</span>
        </a>
    </div>

    <div class="surface-card overflow-hidden">
        <div class="p-6">
            @if($semuaPengaduan->isEmpty())
                <div class="py-14 text-center bg-[#F7FAF8] rounded-xl border border-dashed border-[#CFE0D4] flex flex-col items-center justify-center px-4">
                    <x-heroicon-o-inbox class="w-9 h-9 text-[#94A89A] mb-2.5" />
                    <h3 class="text-base font-bold text-[#16241B]">Belum Ada Riwayat Laporan</h3>
                    <p class="text-sm text-[#526558] mt-1 max-w-md">Semua keluhan atau aspirasi yang Anda kirimkan akan tercatat secara terbuka di halaman ini.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-xl border border-[#E4ECE6]">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#F7FAF8] text-xs font-semibold text-[#47584D] border-b border-[#E4ECE6]">
                                <th class="px-6 py-3.5 w-32">Tanggal</th>
                                <th class="px-6 py-3.5">Judul &amp; Kategori</th>
                                <th class="px-6 py-3.5 text-center w-36">Status</th>
                                <th class="px-6 py-3.5 text-right w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EDF2EE]">
                            @foreach($semuaPengaduan as $aduan)
                                <tr class="hover:bg-[#F8FAF8] transition">
                                    <td class="px-6 py-4 text-sm text-[#526558] whitespace-nowrap">
                                        {{ $aduan->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-[#16241B] truncate max-w-xs md:max-w-md">
                                            {{ $aduan->judul_pengaduan }}
                                        </div>
                                        <div class="text-xs text-[#526558] mt-0.5 capitalize">
                                            Kategori: {{ $aduan->kategori }}
                                        </div>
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
                                        <a href="{{ route('pengaduan.detail', $aduan->id) }}"
                                           class="text-xs font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1">
                                            <span>Detail</span>
                                            <x-heroicon-o-arrow-right class="w-3.5 h-3.5" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $semuaPengaduan->links() }}
                </div>
            @endif
        </div>

        <div class="px-6 py-4 bg-[#F7FAF8] border-t border-[#E6EEE8] flex items-center justify-between text-sm">
            <a href="{{ route('penduduk.dashboard') }}" class="font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1.5">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                <span>Kembali ke Dashboard</span>
            </a>
            <span class="text-xs font-medium text-[#526558]">SI-MADE Desa Badung</span>
        </div>
    </div>
</div>
