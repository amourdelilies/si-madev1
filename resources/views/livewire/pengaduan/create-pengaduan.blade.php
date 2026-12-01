<div class="max-w-5xl mx-auto my-2">
    <div class="sky-bezel">
        <div class="sky-bezel-inner p-3 sm:p-4 grid grid-cols-1 lg:grid-cols-12 gap-4">

            <!-- PANEL KIRI: SKY SHOWCASE -->
            <div class="lg:col-span-4 sky-atmosphere rounded-2xl p-6 sm:p-8 text-white flex flex-col justify-between">
                <div class="space-y-5">
                    <span class="inline-flex items-center gap-2 bg-white text-[#0B1215] px-3 py-1 rounded-full text-[11px] font-bold shadow-xs">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#C8F963] flex items-center justify-center text-[9px]">✦</span>
                        Aspirasi Warga
                    </span>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight leading-snug">
                            Suara Anda <span class="text-[#C8F963]">Membangun Desa</span>
                        </h1>
                        <p class="text-xs sm:text-sm text-white/90 mt-2 leading-relaxed">
                            Laporkan kendala fasilitas umum, kebersihan, maupun ketertiban banjar secara langsung dan terukur.
                        </p>
                    </div>

                    <div class="bg-white/15 backdrop-blur-xs rounded-2xl p-4 space-y-2.5 border border-white/20 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] flex items-center justify-center font-mono font-bold text-[10px] shrink-0">1</span>
                            <span>Tulis lokasi &amp; kronologi jelas</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-white text-[#0B1215] flex items-center justify-center font-mono font-bold text-[10px] shrink-0">2</span>
                            <span>Verifikasi perangkat desa</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-white text-[#0B1215] flex items-center justify-center font-mono font-bold text-[10px] shrink-0">3</span>
                            <span>Pantau balasan resmi di tiket</span>
                        </div>
                    </div>
                </div>

                <p class="pt-6 mt-6 border-t border-white/20 text-[11px] text-white/80 font-medium">
                    Pelaporan Terbuka · SI-MADE
                </p>
            </div>

            <!-- FORM KANAN -->
            <form wire:submit.prevent="simpanPengaduan" class="lg:col-span-8 p-5 sm:p-8 space-y-5">
                <div>
                    <span class="text-xs text-slate-400 font-medium block mb-1">/ Formulir Laporan /</span>
                    <h2 class="text-2xl font-bold text-[#0B1215]">Buat Pengaduan Baru</h2>
                </div>

                @if (session()->has('success'))
                    <div class="p-4 text-sm text-emerald-900 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center gap-3" role="alert">
                        <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="p-4 text-sm text-rose-800 rounded-2xl bg-rose-50 border border-rose-200 font-medium" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Laporan <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="judul_pengaduan" placeholder="Contoh: Lampu penerangan jalan padam di Banjar Semeton"
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                    @error('judul_pengaduan') <span class="text-xs font-medium text-rose-600 block mt-1.5">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Pengaduan <span class="text-rose-500">*</span></label>
                    <select wire:model="kategori"
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm">
                        <option value="">-- Pilih Kategori Pengaduan --</option>
                        <option value="infrastruktur">Infrastruktur &amp; Fasilitas Umum</option>
                        <option value="kebersihan">Kebersihan &amp; Kesehatan Lingkungan</option>
                        <option value="pelayanan">Layanan Publik &amp; Administrasi Desa</option>
                        <option value="keamanan">Keamanan, Ketertiban &amp; Sosial</option>
                    </select>
                    @error('kategori') <span class="text-xs font-medium text-rose-600 block mt-1.5">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Uraian / Kronologi Lengkap <span class="text-rose-500">*</span></label>
                    <textarea wire:model="deskripsi_pengaduan" rows="5"
                        placeholder="Jelaskan lokasi spesifik, waktu kejadian, serta kondisi di lapangan..."
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400"></textarea>
                    @error('deskripsi_pengaduan') <span class="text-xs font-medium text-rose-600 block mt-1.5">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('penduduk.dashboard') }}" class="inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm font-bold text-slate-500 hover:text-[#0B1215] transition">
                        &larr; Kembali ke Dashboard
                    </a>

                    <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-3 bg-[#0B1215] hover:bg-slate-800 text-white text-xs sm:text-sm font-bold rounded-full shadow-xs transition duration-150 cursor-pointer inline-flex items-center justify-center gap-2 disabled:opacity-60">
                        <span>Kirim Laporan Resmi</span>
                        <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-xs">↗</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
