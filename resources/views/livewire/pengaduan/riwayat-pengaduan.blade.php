<div class="max-w-5xl mx-auto my-2 space-y-5">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 px-1">
        <div>
            <span class="text-xs text-slate-400 font-medium block mb-1">/ Arsip Aspirasi /</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1215] tracking-tight">
                Riwayat Pengaduan Anda
            </h1>
        </div>

        <a href="{{ route('pengaduan.buat') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#0B1215] hover:bg-slate-800 text-white text-xs sm:text-sm font-bold rounded-full shadow-xs transition shrink-0">
            <span>+ Buat Laporan Baru</span>
            <span class="w-4 h-4 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-[10px]">↗</span>
        </a>
    </div>

    <div class="sky-bezel">
        <div class="sky-bezel-inner overflow-hidden">
            <div class="p-6">
                @if($semuaPengaduan->isEmpty())
                    <div class="py-14 text-center bg-[#F6F8FB] rounded-2xl border border-dashed border-slate-200 flex flex-col items-center justify-center px-4">
                        <h3 class="text-base font-bold text-[#0B1215]">Belum Ada Riwayat Laporan</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-md">Semua keluhan atau aspirasi yang Anda kirimkan akan tercatat secara transparan di halaman ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/70">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-[#F6F8FB] text-xs font-semibold text-slate-500 border-b border-slate-200/70">
                                    <th class="px-6 py-3.5 w-32">Tanggal</th>
                                    <th class="px-6 py-3.5">Judul &amp; Kategori</th>
                                    <th class="px-6 py-3.5 text-center w-36">Status</th>
                                    <th class="px-6 py-3.5 text-right w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($semuaPengaduan as $aduan)
                                    <tr class="hover:bg-[#F6F8FB]/70 transition">
                                        <td class="px-6 py-4 text-xs font-mono text-slate-500 whitespace-nowrap">
                                            {{ $aduan->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-[#0B1215] truncate max-w-xs md:max-w-md">
                                                {{ $aduan->judul_pengaduan }}
                                            </div>
                                            <div class="text-xs text-slate-400 mt-0.5 capitalize">
                                                Kategori: {{ $aduan->kategori }}
                                            </div>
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
                                            <a href="{{ route('pengaduan.detail', $aduan->id) }}"
                                               class="inline-flex items-center gap-1 text-xs font-bold text-[#0B1215] hover:text-[#0A7CFF] transition">
                                                Detail ↗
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

            <div class="px-6 py-4 bg-[#F6F8FB] border-t border-slate-100 flex items-center justify-between text-xs sm:text-sm">
                <a href="{{ route('penduduk.dashboard') }}" class="font-bold text-slate-600 hover:text-[#0B1215] transition">
                    &larr; Kembali ke Dashboard
                </a>
                <span class="text-xs font-mono text-slate-400">SI-MADE</span>
            </div>
        </div>
    </div>
</div>
