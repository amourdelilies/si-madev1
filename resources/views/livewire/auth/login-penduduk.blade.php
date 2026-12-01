<div class="max-w-5xl mx-auto my-2">
    <div class="sky-bezel">
        <div class="sky-bezel-inner p-3 sm:p-4 grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

            <!-- PANEL KIRI: SKY ATMOSPHERE SHOWCASE -->
            <div class="lg:col-span-5 sky-atmosphere rounded-2xl p-7 sm:p-9 text-white flex flex-col justify-between relative overflow-hidden min-h-[430px]">
                <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/20 blur-2xl rounded-full pointer-events-none"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 bg-white text-[#0B1215] px-3.5 py-1 rounded-full text-[11px] font-bold shadow-xs mb-6">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#C8F963] flex items-center justify-center text-[9px]">✦</span>
                        Portal Mandiri Warga
                    </span>

                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-[1.2]">
                        Akses Layanan <span class="text-[#C8F963]">Desa dari Rumah,</span> Kapan Saja
                    </h2>
                    <p class="text-xs sm:text-sm text-white/90 mt-3 leading-relaxed">
                        Dilindungi dengan Password Pribadi terenkripsi agar dokumen kependudukan keluarga Anda tetap aman.
                    </p>
                </div>

                <!-- Floating White Mini Widget -->
                <div class="relative z-10 mt-8 bg-white text-[#0B1215] rounded-2xl p-4 shadow-lg space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold">Standar Keamanan Akun</span>
                        <span class="px-2 py-0.5 rounded-full bg-[#C8F963] text-[10px] font-bold">Aktif</span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-100">
                        <span class="text-slate-500">Kredensial Masuk</span>
                        <span class="font-mono font-semibold text-[#0A7CFF]">NIK + Password</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Pemulihan Akun</span>
                        <span class="font-mono font-semibold text-emerald-700">Email / Kantor Desa</span>
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: FORM AUTENTIKASI -->
            <div class="lg:col-span-7 p-5 sm:p-10 flex flex-col justify-center">
                <div class="mb-6">
                    <span class="text-xs text-slate-400 font-medium block mb-1.5">/ Autentikasi Warga /</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1215] tracking-tight">
                        Masuk ke Akun Warga
                    </h1>
                    <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                        Masukkan 16 digit NIK beserta Password pribadi akun Anda.
                    </p>
                </div>

                @if (app()->environment(['local', 'testing']) || config('app.seed_demo_hint', false))
                    <div class="mb-6 p-3.5 bg-[#F6F8FB] border border-sky-200/80 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold shrink-0">⚡</span>
                            <div>
                                <p class="text-xs font-bold text-[#0B1215]">Akun Dummy Warga (Mode Lokal)</p>
                                <p class="text-[11px] text-slate-500 font-mono">NIK: 5102021708997062 · Pass: Warga123!</p>
                            </div>
                        </div>
                        <button type="button" wire:click="isiDataOtomatis"
                            class="px-3.5 py-1.5 bg-[#0B1215] hover:bg-slate-800 text-white text-xs font-bold rounded-full transition cursor-pointer shrink-0 self-start sm:self-auto">
                            Isi Otomatis ↗
                        </button>
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm font-medium flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-medium flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">!</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form wire:submit.prevent="login" class="space-y-5">
                    <div>
                        <label for="nik" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nomor Induk Kependudukan (NIK)
                        </label>
                        <input id="nik" type="text" inputmode="numeric" wire:model.blur="nik" maxlength="16" placeholder="Masukkan 16 digit NIK sesuai KTP"
                            class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-3 text-sm font-mono tracking-wider text-[#0B1215] placeholder:font-sans placeholder:tracking-normal placeholder:text-slate-400 @error('nik') border-rose-400 @enderror">
                        @error('nik')
                            <span class="text-xs text-rose-600 mt-1.5 block font-medium">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-700">
                                Password Akun
                            </label>
                            <a href="{{ route('password.lupa') }}" class="text-xs font-bold text-[#0A7CFF] hover:underline">
                                Lupa Password?
                            </a>
                        </div>
                        <div class="relative">
                            <input id="password" :type="show ? 'text' : 'password'" wire:model.blur="password" placeholder="Masukkan password pribadi Anda"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white pl-4 pr-12 py-3 text-sm text-[#0B1215] placeholder:text-slate-400 @error('password') border-rose-400 @enderror">
                            <button type="button" @click="show = !show" tabindex="-1"
                                class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-slate-400 hover:text-[#0B1215] cursor-pointer">
                                <span x-text="show ? 'Tutup' : 'Lihat'">Lihat</span>
                            </button>
                        </div>
                        @error('password')
                            <span class="text-xs text-rose-600 mt-1.5 block font-medium">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full py-3.5 px-6 bg-[#0B1215] hover:bg-slate-800 text-white rounded-full text-sm font-bold shadow-sm transition duration-150 cursor-pointer mt-2 flex items-center justify-center gap-2.5 disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove>Masuk ke Dashboard Warga</span>
                        <span wire:loading>Memverifikasi Akun...</span>
                        <span wire:loading.remove class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                        </span>
                    </button>

                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                        <span>Belum memiliki akun warga digital?</span>
                        <a href="{{ route('registrasi') }}" class="font-bold text-[#0B1215] hover:text-[#0A7CFF] inline-flex items-center gap-1 transition">
                            <span>Daftar Mandiri Sekarang</span>
                            <span>↗</span>
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
