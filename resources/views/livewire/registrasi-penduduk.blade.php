<div class="max-w-4xl mx-auto my-2 space-y-6">

    <!-- HEADER HALAMAN -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 px-1">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F] mb-1">Pendaftaran Akun</p>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#16241B]">
                Pendaftaran Warga Baru
            </h1>
        </div>
        <p class="text-sm text-[#47584D] max-w-md leading-relaxed">
            Isi data diri sesuai KTP &amp; Kartu Keluarga asli, lalu buat password pribadi untuk mengamankan akun Anda.
        </p>
    </div>

    <div class="surface-card p-6 sm:p-9">

        @if (app()->environment(['local', 'testing']))
            <div class="mb-7 p-4 bg-[#F2F7F3] border border-[#CFE0D4] rounded-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center shrink-0 mt-0.5">
                        <x-heroicon-o-bolt class="w-4 h-4" />
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#1B4332]">Mode Simulasi Lokal</p>
                        <p class="text-xs text-[#47584D] mt-0.5">Isi otomatis contoh data warga dengan password standar <span class="font-semibold text-[#16241B]">Warga123!</span></p>
                    </div>
                </div>
                <button type="button" wire:click="isiDataOtomatis"
                    class="w-full sm:w-auto px-4 py-2 bg-[#1B4332] hover:bg-[#143325] text-white text-xs font-semibold rounded-lg transition cursor-pointer shrink-0 inline-flex items-center justify-center gap-1.5">
                    <x-heroicon-o-sparkles class="w-3.5 h-3.5" />
                    <span>Isi Data Otomatis</span>
                </button>
            </div>
        @endif

        @if (session()->has('message'))
            <div class="mb-6 p-4 bg-[#EAF3EC] border border-[#B7D3C0] text-[#1B4332] rounded-xl text-sm font-medium flex items-start gap-2.5">
                <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
                <span>{{ session('message') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="simpan" class="space-y-9">

            <!-- BAGIAN 1: IDENTITAS -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 border-b border-[#E6EEE8] pb-3">
                    <span class="w-9 h-9 rounded-lg bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center shrink-0">
                        <x-heroicon-o-identification class="w-5 h-5" />
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-[#16241B]">Nomor Identitas Kependudukan</h2>
                        <p class="text-xs sm:text-sm text-[#526558]">Nomor KK digunakan petugas desa untuk mencocokkan berkas pendaftaran Anda.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" wire:model="nik" required maxlength="16" placeholder="Masukkan 16 digit NIK"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('nik') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Nomor Kartu Keluarga (16 Digit) <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" wire:model="no_kk" required maxlength="16" placeholder="Masukkan 16 digit Nomor KK"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('no_kk') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- BAGIAN 2: DATA PRIBADI & DOMISILI -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 border-b border-[#E6EEE8] pb-3">
                    <span class="w-9 h-9 rounded-lg bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center shrink-0">
                        <x-heroicon-o-user class="w-5 h-5" />
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-[#16241B]">Data Pribadi, Kontak &amp; Alamat</h2>
                        <p class="text-xs sm:text-sm text-[#526558]">Alamat email disarankan diisi agar Anda dapat mengatur ulang password secara mandiri.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="nama_lengkap" required placeholder="Masukkan nama lengkap sesuai KTP"
                        class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                    @error('nama_lengkap') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Tempat Lahir <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="tempat_lahir" required placeholder="Contoh: Badung"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('tempat_lahir') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Tanggal Lahir <span class="text-rose-500">*</span></label>
                        <input type="date" wire:model="tanggal_lahir" required
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                        @error('tanggal_lahir') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                        <select wire:model="jenis_kelamin" required
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Status Perkawinan <span class="text-rose-500">*</span></label>
                        <select wire:model="status_perkawinan" required
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
                            <option value="">-- Pilih --</option>
                            <option value="Belum Kawin">Belum Kawin</option>
                            <option value="Kawin">Kawin</option>
                            <option value="Cerai Hidup">Cerai Hidup</option>
                            <option value="Cerai Mati">Cerai Mati</option>
                        </select>
                        @error('status_perkawinan') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Pekerjaan <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="pekerjaan" required placeholder="Contoh: Wiraswasta"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('pekerjaan') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Nomor HP / WhatsApp <span class="text-[#627568] font-normal">(Opsional)</span></label>
                        <input type="text" inputmode="tel" wire:model="nomor_telepon" placeholder="Contoh: 081234567890"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('nomor_telepon') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Email Pemulihan Akun <span class="text-[#627568] font-normal">(Opsional)</span></label>
                        <input type="email" wire:model="email" placeholder="Contoh: nama@email.com"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('email') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Alamat Lengkap Rumah <span class="text-rose-500">*</span></label>
                    <textarea wire:model="alamat" required rows="3" placeholder="Nama jalan, nomor rumah, Banjar/Dusun..."
                        class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400"></textarea>
                    @error('alamat') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- BAGIAN 3: KEAMANAN PASSWORD -->
            <div class="space-y-4" x-data="{ showPw: false }">
                <div class="flex items-center justify-between gap-3 border-b border-[#E6EEE8] pb-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center shrink-0">
                            <x-heroicon-o-lock-closed class="w-5 h-5" />
                        </span>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-[#16241B]">Buat Password Pribadi</h2>
                            <p class="text-xs sm:text-sm text-[#526558]">Minimal 8 karakter dan tidak boleh sama dengan NIK atau Nomor KK.</p>
                        </div>
                    </div>
                    <button type="button" @click="showPw = !showPw"
                        class="text-xs sm:text-sm font-semibold text-[#2D6A4F] hover:underline cursor-pointer shrink-0 inline-flex items-center gap-1">
                        <x-heroicon-o-eye x-show="!showPw" class="w-4 h-4" />
                        <x-heroicon-o-eye-slash x-show="showPw" style="display: none;" class="w-4 h-4" />
                        <span x-text="showPw ? 'Sembunyikan' : 'Lihat Password'">Lihat Password</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                        <input :type="showPw ? 'text' : 'password'" wire:model="password" required minlength="8" placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                        @error('password') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Ulangi Password Baru <span class="text-rose-500">*</span></label>
                        <input :type="showPw ? 'text' : 'password'" wire:model="password_confirmation" required minlength="8" placeholder="Ketik ulang password baru"
                            class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                    </div>
                </div>
            </div>

            <!-- BAGIAN 4: UNGGAH BERKAS -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 border-b border-[#E6EEE8] pb-3">
                    <span class="w-9 h-9 rounded-lg bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center shrink-0">
                        <x-heroicon-o-arrow-up-tray class="w-5 h-5" />
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-[#16241B]">Unggah Foto KTP &amp; Kartu Keluarga</h2>
                        <p class="text-xs sm:text-sm text-[#526558]">Format JPG atau PNG maksimal 2MB per berkas. Disimpan aman khusus untuk verifikasi petugas desa.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="p-4 bg-[#F7FAF8] rounded-xl border border-[#DCE7DF]">
                        <label class="text-sm font-semibold text-[#16241B] mb-2 flex items-center gap-1.5">
                            <x-heroicon-o-identification class="w-4 h-4 text-[#2D6A4F]" />
                            <span>Foto KTP Asli <span class="text-rose-500">*</span></span>
                        </label>
                        <input type="file" wire:model="foto_ktp" accept=".jpg,.jpeg,.png,.webp" required
                            class="block w-full text-sm text-[#47584D] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#C5D6CA] file:text-xs file:font-semibold file:bg-white file:text-[#1B4332] hover:file:bg-[#EAF3EC] cursor-pointer transition">
                        <span wire:loading wire:target="foto_ktp" class="text-xs text-[#2D6A4F] mt-1.5 block font-medium">Mengunggah foto KTP...</span>
                        @error('foto_ktp') <span class="text-rose-600 text-xs font-medium mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="p-4 bg-[#F7FAF8] rounded-xl border border-[#DCE7DF]">
                        <label class="text-sm font-semibold text-[#16241B] mb-2 flex items-center gap-1.5">
                            <x-heroicon-o-document-duplicate class="w-4 h-4 text-[#2D6A4F]" />
                            <span>Foto Kartu Keluarga (KK) <span class="text-rose-500">*</span></span>
                        </label>
                        <input type="file" wire:model="foto_kk" accept=".jpg,.jpeg,.png,.webp" required
                            class="block w-full text-sm text-[#47584D] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#C5D6CA] file:text-xs file:font-semibold file:bg-white file:text-[#1B4332] hover:file:bg-[#EAF3EC] cursor-pointer transition">
                        <span wire:loading wire:target="foto_kk" class="text-xs text-[#2D6A4F] mt-1.5 block font-medium">Mengunggah foto KK...</span>
                        @error('foto_kk') <span class="text-rose-600 text-xs font-medium mt-1.5 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- TOMBOL KIRIM -->
            <div class="pt-5 border-t border-[#E6EEE8] flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-[#47584D]">
                    Sudah memiliki akun warga?
                    <a href="{{ route('login') }}" class="font-semibold text-[#1B4332] hover:underline ml-1 inline-flex items-center gap-1">
                        <span>Masuk di Sini</span>
                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                    </a>
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="w-full sm:w-auto px-7 py-3.5 bg-[#1B4332] hover:bg-[#143325] text-white font-semibold rounded-xl text-[15px] shadow-sm transition cursor-pointer inline-flex items-center justify-center gap-2 disabled:opacity-60">
                    <span wire:loading.remove wire:target="simpan" class="inline-flex items-center gap-2">
                        <x-heroicon-o-paper-airplane class="w-4 h-4" />
                        <span>Kirim Pendaftaran Warga</span>
                    </span>
                    <span wire:loading wire:target="simpan">Menyimpan Pendaftaran...</span>
                </button>
            </div>
        </form>

    </div>
</div>
