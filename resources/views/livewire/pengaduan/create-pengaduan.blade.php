<div class="max-w-5xl mx-auto my-2">
    <div class="surface-card p-3 sm:p-4 grid grid-cols-1 lg:grid-cols-12 gap-4">

        <!-- PANEL KIRI -->
        <div class="lg:col-span-4 forest-banner rounded-2xl p-6 sm:p-8 text-white flex flex-col justify-between">
            <div class="space-y-5">
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/25 text-white px-3 py-1 rounded-full text-xs font-semibold">
                    <x-heroicon-o-megaphone class="w-4 h-4 text-[#B7E4C7]" />
                    <span>Aspirasi Warga</span>
                </span>

                <div>
                    <h1 class="text-2xl font-extrabold leading-snug">
                        Suara Anda Membangun Desa
                    </h1>
                    <p class="text-sm text-white/90 mt-2 leading-relaxed">
                        Laporkan kendala fasilitas umum, kebersihan, maupun ketertiban lingkungan banjar secara langsung.
                    </p>
                </div>

                <div class="bg-white/10 rounded-xl p-4 space-y-3 border border-white/20 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-[#1B4332] flex items-center justify-center font-bold text-xs shrink-0">1</span>
                        <span>Tulis lokasi &amp; kejadian dengan jelas</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-[#1B4332] flex items-center justify-center font-bold text-xs shrink-0">2</span>
                        <span>Ditinjau oleh perangkat desa</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-[#1B4332] flex items-center justify-center font-bold text-xs shrink-0">3</span>
                        <span>Pantau tanggapan resmi di akun Anda</span>
                    </div>
                </div>
            </div>

            <p class="pt-6 mt-6 border-t border-white/20 text-xs text-white/80 font-medium">
                Layanan Pengaduan Warga Desa Badung
            </p>
        </div>

        <!-- FORMULIR KANAN -->
        <form wire:submit.prevent="simpanPengaduan" class="lg:col-span-8 p-5 sm:p-8 space-y-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Formulir Laporan</p>
                <h2 class="text-2xl font-extrabold text-[#16241B]">Buat Pengaduan Baru</h2>
            </div>

            @if (session()->has('success'))
                <div class="p-4 text-sm text-[#1B4332] rounded-xl bg-[#EAF3EC] border border-[#B7D3C0] font-medium flex items-start gap-2.5" role="alert">
                    <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="p-4 text-sm text-rose-800 rounded-xl bg-rose-50 border border-rose-200 font-medium flex items-start gap-2.5" role="alert">
                    <x-heroicon-o-exclamation-circle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Judul Laporan <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="judul_pengaduan" placeholder="Contoh: Lampu penerangan jalan padam di Banjar Semeton"
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                @error('judul_pengaduan') <span class="text-xs font-medium text-rose-600 block mt-1.5">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Kategori Pengaduan <span class="text-rose-500">*</span></label>
                <select wire:model="kategori"
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                    <option value="">-- Pilih Kategori Pengaduan --</option>
                    <option value="infrastruktur">Infrastruktur &amp; Fasilitas Umum</option>
                    <option value="kebersihan">Kebersihan &amp; Kesehatan Lingkungan</option>
                    <option value="pelayanan">Layanan Publik &amp; Administrasi Desa</option>
                    <option value="keamanan">Keamanan, Ketertiban &amp; Sosial</option>
                </select>
                @error('kategori') <span class="text-xs font-medium text-rose-600 block mt-1.5">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Uraian / Kronologi Lengkap <span class="text-rose-500">*</span></label>
                <textarea wire:model="deskripsi_pengaduan" rows="5"
                    placeholder="Jelaskan lokasi spesifik, waktu kejadian, serta kondisi di lapangan..."
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400"></textarea>
                @error('deskripsi_pengaduan') <span class="text-xs font-medium text-rose-600 block mt-1.5">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 border-t border-[#E6EEE8] pt-5">
                <a href="{{ route('penduduk.dashboard') }}" class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#47584D] hover:text-[#1B4332] transition">
                    <x-heroicon-o-arrow-left class="w-4 h-4" />
                    <span>Kembali ke Dashboard</span>
                </a>

                <button type="submit" wire:loading.attr="disabled"
                    class="px-6 py-3 bg-[#1B4332] hover:bg-[#143325] text-white text-[15px] font-semibold rounded-xl shadow-sm transition cursor-pointer inline-flex items-center justify-center gap-2 disabled:opacity-60">
                    <x-heroicon-o-paper-airplane class="w-4 h-4" />
                    <span>Kirim Laporan Resmi</span>
                </button>
            </div>
        </form>

    </div>
</div>
