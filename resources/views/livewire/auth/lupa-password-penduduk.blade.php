<div class="max-w-xl mx-auto my-4">
    <div class="surface-card p-6 sm:p-9 space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Pemulihan Akun</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#16241B]">Lupa Password Warga</h1>
            <p class="text-sm sm:text-[15px] text-[#47584D] mt-1.5 leading-relaxed">
                Masukkan 16 digit NIK dan alamat email pemulihan Anda untuk menerima tautan pengaturan ulang password.
            </p>
        </div>

        @if (session()->has('success'))
            <div class="p-4 bg-[#EAF3EC] border border-[#B7D3C0] text-[#1B4332] rounded-xl text-sm font-medium leading-relaxed flex items-start gap-2.5">
                <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-start gap-2.5">
                <x-heroicon-o-exclamation-circle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="kirimTautan" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">NIK (16 Digit)</label>
                <input type="text" inputmode="numeric" maxlength="16" wire:model="nik" required placeholder="Masukkan 16 digit NIK"
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                @error('nik') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Email Pemulihan Terdaftar</label>
                <input type="email" wire:model="email" required placeholder="Contoh: nama@email.com"
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                @error('email') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled"
                class="w-full py-3.5 px-6 bg-[#1B4332] hover:bg-[#143325] text-white rounded-xl text-[15px] font-semibold transition cursor-pointer flex items-center justify-center gap-2">
                <span wire:loading.remove class="inline-flex items-center gap-2">
                    <x-heroicon-o-paper-airplane class="w-4 h-4" />
                    <span>Kirim Tautan Reset Password</span>
                </span>
                <span wire:loading>Memproses...</span>
            </button>
        </form>

        <div class="p-4 bg-[#F4F8F5] border border-[#DCE7DF] rounded-xl flex items-start gap-3">
            <x-heroicon-o-building-office-2 class="w-5 h-5 text-[#2D6A4F] shrink-0 mt-0.5" />
            <div class="space-y-1">
                <p class="text-sm font-bold text-[#16241B]">Belum mendaftarkan email aktif?</p>
                <p class="text-xs sm:text-sm text-[#47584D] leading-relaxed">
                    Silakan kunjungi Kantor Desa dengan membawa KTP asli. Petugas desa dapat membantu mengatur ulang password akun Anda secara langsung.
                </p>
            </div>
        </div>

        <div class="pt-1 text-center">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1.5">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                <span>Kembali ke Halaman Masuk</span>
            </a>
        </div>
    </div>
</div>
