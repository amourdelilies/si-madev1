<div class="max-w-5xl mx-auto my-2">
    <div class="surface-card p-3 sm:p-4 grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

        <!-- PANEL KIRI: INFORMASI PORTAL WARGA -->
        <div class="lg:col-span-5 forest-banner rounded-2xl p-7 sm:p-9 text-white flex flex-col justify-between min-h-[420px]">
            <div>
                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/25 text-white px-3.5 py-1 rounded-full text-xs font-semibold mb-6">
                    <x-heroicon-o-shield-check class="w-4 h-4 text-[#B7E4C7]" />
                    <span>Portal Mandiri Warga</span>
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold leading-snug">
                    Akses Layanan Desa dari Rumah, Kapan Saja
                </h2>
                <p class="text-sm text-white/90 mt-3 leading-relaxed">
                    Akun warga dilindungi dengan password pribadi agar data kependudukan dan dokumen keluarga Anda tetap aman.
                </p>
            </div>

            <div class="mt-8 bg-white text-[#16241B] rounded-xl p-4 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold inline-flex items-center gap-1.5">
                        <x-heroicon-o-lock-closed class="w-4 h-4 text-[#2D6A4F]" />
                        <span>Informasi Keamanan Akun</span>
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EAF3EC] text-[#1B4332] text-xs font-semibold inline-flex items-center gap-1">
                        <x-heroicon-o-check-circle class="w-3.5 h-3.5" />
                        <span>Aktif</span>
                    </span>
                </div>
                <div class="flex items-center justify-between text-xs pt-2 border-t border-[#E8EFEA]">
                    <span class="text-[#526558]">Masuk Menggunakan</span>
                    <span class="font-semibold text-[#1B4332]">16 Digit NIK + Password</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-[#526558]">Bantuan Lupa Password</span>
                    <span class="font-semibold text-[#2D6A4F]">Email / Kantor Desa</span>
                </div>
            </div>
        </div>

        <!-- PANEL KANAN: FORMULIR MASUK -->
        <div class="lg:col-span-7 p-5 sm:p-9 flex flex-col justify-center">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Akses Akun</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#16241B]">
                    Masuk ke Akun Warga
                </h1>
                <p class="text-sm sm:text-[15px] text-[#47584D] mt-1.5">
                    Masukkan 16 digit NIK sesuai KTP beserta password akun Anda.
                </p>
            </div>

            @if (app()->environment(['local', 'testing']) || config('app.seed_demo_hint', false))
                <div class="mb-6 p-4 bg-[#F2F7F3] border border-[#CFE0D4] rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center shrink-0 mt-0.5">
                            <x-heroicon-o-bolt class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#1B4332]">Contoh Akun Warga (Mode Lokal)</p>
                            <p class="text-xs text-[#47584D] mt-0.5">NIK: 5102021708997062 &middot; Password: Warga123!</p>
                        </div>
                    </div>
                    <button type="button" wire:click="isiDataOtomatis"
                        class="px-4 py-2 bg-[#1B4332] hover:bg-[#143325] text-white text-xs font-semibold rounded-lg transition cursor-pointer shrink-0 self-start sm:self-auto inline-flex items-center gap-1.5">
                        <x-heroicon-o-sparkles class="w-3.5 h-3.5" />
                        <span>Isi Otomatis</span>
                    </button>
                </div>
            @endif

            @if (session()->has('success'))
                <div class="mb-6 p-4 bg-[#EAF3EC] border border-[#B7D3C0] text-[#1B4332] rounded-xl text-sm font-medium flex items-start gap-2.5">
                    <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-start gap-2.5">
                    <x-heroicon-o-exclamation-circle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-5">
                <div>
                    <label for="nik" class="block text-sm font-semibold text-[#1E2D24] mb-1.5">
                        Nomor Induk Kependudukan (NIK)
                    </label>
                    <input id="nik" type="text" inputmode="numeric" wire:model.blur="nik" maxlength="16" placeholder="Masukkan 16 digit NIK sesuai KTP"
                        class="w-full rounded-xl bg-white px-4 py-3 text-[15px] text-[#16241B] placeholder:text-slate-400 @error('nik') border-rose-400 @enderror">
                    @error('nik')
                        <span class="text-xs text-rose-600 mt-1.5 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div x-data="{ show: false }">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-[#1E2D24]">
                            Password Akun
                        </label>
                        <a href="{{ route('password.lupa') }}" class="text-xs sm:text-sm font-semibold text-[#2D6A4F] hover:underline">
                            Lupa Password?
                        </a>
                    </div>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" wire:model.blur="password" placeholder="Masukkan password pribadi Anda"
                            class="w-full rounded-xl bg-white pl-4 pr-20 py-3 text-[15px] text-[#16241B] placeholder:text-slate-400 @error('password') border-rose-400 @enderror">
                        <button type="button" @click="show = !show" tabindex="-1"
                            class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-[#47584D] hover:text-[#16241B] cursor-pointer inline-flex items-center gap-1">
                            <x-heroicon-o-eye x-show="!show" class="w-4 h-4" />
                            <x-heroicon-o-eye-slash x-show="show" style="display: none;" class="w-4 h-4" />
                            <span x-text="show ? 'Tutup' : 'Lihat'">Lihat</span>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-xs text-rose-600 mt-1.5 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="w-full py-3.5 px-6 bg-[#1B4332] hover:bg-[#143325] text-white rounded-xl text-[15px] font-semibold shadow-sm transition cursor-pointer mt-2 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                    <span wire:loading.remove class="inline-flex items-center gap-2">
                        <span>Masuk ke Dashboard Warga</span>
                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                    </span>
                    <span wire:loading>Memverifikasi Akun...</span>
                </button>

                <div class="pt-4 border-t border-[#E6EEE8] flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-[#47584D]">
                    <span>Belum memiliki akun warga?</span>
                    <a href="{{ route('registrasi') }}" class="font-semibold text-[#1B4332] hover:underline inline-flex items-center gap-1.5">
                        <span>Daftar Akun Baru</span>
                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
