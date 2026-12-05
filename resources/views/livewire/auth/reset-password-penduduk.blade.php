<div class="max-w-xl mx-auto my-4">
    <div class="surface-card p-6 sm:p-9 space-y-6" x-data="{ show: false }">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Keamanan Akun</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#16241B]">Buat Password Baru</h1>
            <p class="text-sm sm:text-[15px] text-[#47584D] mt-1.5">
                Masukkan password baru minimal 8 karakter (tidak boleh sama dengan NIK atau Nomor KK).
            </p>
        </div>

        @if (session()->has('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-start gap-2.5">
                <x-heroicon-o-exclamation-circle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="simpanPasswordBaru" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">NIK</label>
                <input type="text" wire:model="nik" maxlength="16" required
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                @error('nik') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-sm font-semibold text-[#1E2D24]">Password Baru</label>
                    <button type="button" @click="show = !show" class="text-xs sm:text-sm font-semibold text-[#2D6A4F] hover:underline cursor-pointer inline-flex items-center gap-1">
                        <x-heroicon-o-eye x-show="!show" class="w-4 h-4" />
                        <x-heroicon-o-eye-slash x-show="show" style="display: none;" class="w-4 h-4" />
                        <span x-text="show ? 'Tutup' : 'Lihat'">Lihat</span>
                    </button>
                </div>
                <input :type="show ? 'text' : 'password'" wire:model="password" required minlength="8" placeholder="Minimal 8 karakter"
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                @error('password') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Ulangi Password Baru</label>
                <input :type="show ? 'text' : 'password'" wire:model="password_confirmation" required minlength="8" placeholder="Ketik ulang password baru"
                    class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
            </div>

            <button type="submit" wire:loading.attr="disabled"
                class="w-full py-3.5 px-6 bg-[#1B4332] hover:bg-[#143325] text-white rounded-xl text-[15px] font-semibold transition cursor-pointer flex items-center justify-center gap-2">
                <x-heroicon-o-check-circle class="w-5 h-5" />
                <span>Simpan Password Baru</span>
            </button>
        </form>
    </div>
</div>
