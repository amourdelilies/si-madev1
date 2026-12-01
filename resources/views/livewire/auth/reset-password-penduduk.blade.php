<div class="max-w-xl mx-auto my-4">
    <div class="sky-bezel">
        <div class="sky-bezel-inner p-6 sm:p-9 space-y-6" x-data="{ show: false }">
            <div>
                <span class="text-xs text-slate-400 font-medium block mb-1.5">/ Pembaruan Kredensial /</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1215] tracking-tight">Buat Password Baru</h1>
                <p class="text-sm text-slate-500 mt-1.5">
                    Masukkan password baru minimal 8 karakter (tidak boleh sama dengan NIK atau Nomor KK).
                </p>
            </div>

            @if (session()->has('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <form wire:submit.prevent="simpanPasswordBaru" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK</label>
                    <input type="text" wire:model="nik" maxlength="16" required
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] px-4 py-3 text-sm font-mono tracking-wider">
                    @error('nik') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Password Baru</label>
                        <button type="button" @click="show = !show" class="text-xs font-bold text-[#0A7CFF] cursor-pointer">
                            <span x-text="show ? 'Tutup' : 'Lihat'">Lihat</span>
                        </button>
                    </div>
                    <input :type="show ? 'text' : 'password'" wire:model="password" required minlength="8" placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-3 text-sm">
                    @error('password') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Password Baru</label>
                    <input :type="show ? 'text' : 'password'" wire:model="password_confirmation" required minlength="8" placeholder="Ketik ulang password baru"
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-3 text-sm">
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="w-full py-3.5 px-6 bg-[#0B1215] hover:bg-slate-800 text-white rounded-full text-sm font-bold transition cursor-pointer flex items-center justify-center gap-2">
                    <span>Simpan Password Baru</span>
                    <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-xs">↗</span>
                </button>
            </form>
        </div>
    </div>
</div>
