<div class="max-w-xl mx-auto my-4">
    <div class="sky-bezel">
        <div class="sky-bezel-inner p-6 sm:p-9 space-y-6">
            <div>
                <span class="text-xs text-slate-400 font-medium block mb-1.5">/ Pemulihan Akses Akun /</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1215] tracking-tight">Lupa Password Warga</h1>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                    Masukkan NIK dan alamat Email yang Anda daftarkan untuk menerima tautan pengaturan ulang password.
                </p>
            </div>

            @if (session()->has('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm font-medium leading-relaxed">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <form wire:submit.prevent="kirimTautan" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (16 Digit)</label>
                    <input type="text" inputmode="numeric" maxlength="16" wire:model="nik" required placeholder="Masukkan 16 digit NIK"
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-3 text-sm font-mono tracking-wider placeholder:font-sans placeholder:tracking-normal placeholder:text-slate-400">
                    @error('nik') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Pemulihan Terdaftar</label>
                    <input type="email" wire:model="email" required placeholder="nama@email.com"
                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-3 text-sm placeholder:text-slate-400">
                    @error('email') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="w-full py-3.5 px-6 bg-[#0B1215] hover:bg-slate-800 text-white rounded-full text-sm font-bold transition cursor-pointer flex items-center justify-center gap-2">
                    <span wire:loading.remove>Kirim Tautan Reset Password</span>
                    <span wire:loading>Memproses...</span>
                    <span wire:loading.remove class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-xs">↗</span>
                </button>
            </form>

            <!-- Info Alternatif Kantor Desa -->
            <div class="p-4 bg-[#F6F8FB] border border-slate-200/80 rounded-2xl space-y-1">
                <p class="text-xs font-bold text-[#0B1215]">Belum mendaftarkan email aktif?</p>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Silakan hubungi atau kunjungi pelayanan Kantor Desa dengan menunjukkan KTP asli. Perangkat desa dapat membantu mereset password akun Anda secara instan melalui panel admin.
                </p>
            </div>

            <div class="pt-2 text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-[#0B1215] transition">
                    &larr; Kembali ke Halaman Masuk
                </a>
            </div>
        </div>
    </div>
</div>
