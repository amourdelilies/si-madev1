<div class="max-w-4xl mx-auto my-2 space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 px-1">
        <div>
            <span class="text-xs text-slate-400 font-medium block mb-1.5">/ Registrasi Warga Baru /</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0B1215] tracking-tight">
                Pendaftaran Penduduk <span class="text-[#0A7CFF]">Mandiri</span>
            </h1>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 max-w-sm leading-relaxed">
            Lengkapi identitas sesuai KTP &amp; KK asli serta buat password pribadi untuk mengamankan akun Anda.
        </p>
    </div>

    <div class="sky-bezel">
        <div class="sky-bezel-inner p-6 sm:p-9">

            @if (app()->environment(['local', 'testing']))
                <div class="mb-7 p-4 bg-[#F6F8FB] border border-sky-200/80 rounded-2xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-sm font-bold shrink-0">⚡</span>
                        <div>
                            <p class="text-xs font-bold text-[#0B1215]">Mode Simulasi Lokal</p>
                            <p class="text-xs text-slate-500">Isi otomatis contoh data warga beserta password default <span class="font-mono font-semibold text-[#0B1215]">Warga123!</span></p>
                        </div>
                    </div>
                    <button type="button" wire:click="isiDataOtomatis"
                        class="w-full sm:w-auto px-4 py-2 bg-[#0B1215] hover:bg-slate-800 text-white text-xs font-bold rounded-full transition cursor-pointer shrink-0">
                        Isi Data Otomatis ↗
                    </button>
                </div>
            @endif

            @if (session()->has('message'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm font-medium">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit.prevent="simpan" class="space-y-9">

                <!-- STEP 01: IDENTITAS -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <span class="px-2.5 py-1 rounded-lg bg-[#C8F963] text-[#0B1215] font-mono text-xs font-bold">01</span>
                        <div>
                            <h2 class="text-base font-bold text-[#0B1215]">Nomor Identitas Kependudukan</h2>
                            <p class="text-xs text-slate-400">Nomor KK hanya digunakan untuk verifikasi kecocokan berkas oleh perangkat desa.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="numeric" wire:model="nik" required maxlength="16" placeholder="16 digit Nomor Induk Kependudukan"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm font-mono tracking-wider placeholder:font-sans placeholder:tracking-normal placeholder:text-slate-400">
                            @error('nik') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Kartu Keluarga (16 Digit) <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="numeric" wire:model="no_kk" required maxlength="16" placeholder="16 digit Nomor Kartu Keluarga"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm font-mono tracking-wider placeholder:font-sans placeholder:tracking-normal placeholder:text-slate-400">
                            @error('no_kk') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- STEP 02: DATA DIRI & KONTAK -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-[#0A7CFF] font-mono text-xs font-bold">02</span>
                        <div>
                            <h2 class="text-base font-bold text-[#0B1215]">Data Pribadi, Kontak &amp; Domisili</h2>
                            <p class="text-xs text-slate-400">Email aktif bersifat opsional namun disarankan agar Anda bisa mereset password secara mandiri.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="nama_lengkap" required placeholder="Masukkan nama lengkap beserta gelar jika ada"
                            class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                        @error('nama_lengkap') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="tempat_lahir" required placeholder="Contoh: Badung"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                            @error('tempat_lahir') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir <span class="text-rose-500">*</span></label>
                            <input type="date" wire:model="tanggal_lahir" required
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm">
                            @error('tanggal_lahir') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                            <select wire:model="jenis_kelamin" required
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm">
                                <option value="">-- Pilih --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Perkawinan <span class="text-rose-500">*</span></label>
                            <select wire:model="status_perkawinan" required
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm">
                                <option value="">-- Pilih --</option>
                                <option value="Belum Kawin">Belum Kawin</option>
                                <option value="Kawin">Kawin</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                            @error('status_perkawinan') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="pekerjaan" required placeholder="Contoh: Wiraswasta"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                            @error('pekerjaan') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <input type="text" inputmode="tel" wire:model="nomor_telepon" placeholder="Contoh: 081234567890"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm font-mono placeholder:font-sans placeholder:text-slate-400">
                            @error('nomor_telepon') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Pemulihan Akun <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <input type="email" wire:model="email" placeholder="Contoh: nama@email.com"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                            @error('email') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap Rumah <span class="text-rose-500">*</span></label>
                        <textarea wire:model="alamat" required rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, Banjar/Dusun..."
                            class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400"></textarea>
                        @error('alamat') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- STEP 03: KEAMANAN PASSWORD -->
                <div class="space-y-4" x-data="{ showPw: false }">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 rounded-lg bg-[#0A7CFF] text-white font-mono text-xs font-bold">03</span>
                            <div>
                                <h2 class="text-base font-bold text-[#0B1215]">Buat Password Pribadi</h2>
                                <p class="text-xs text-slate-400">Minimal 8 karakter dan dilarang menggunakan NIK atau Nomor KK.</p>
                            </div>
                        </div>
                        <button type="button" @click="showPw = !showPw"
                            class="text-xs font-bold text-slate-500 hover:text-[#0B1215] cursor-pointer shrink-0">
                            <span x-text="showPw ? 'Sembunyikan' : 'Tampilkan Password'">Tampilkan Password</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                            <input :type="showPw ? 'text' : 'password'" wire:model="password" required minlength="8" placeholder="Minimal 8 karakter kombinasi"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                            @error('password') <span class="text-rose-600 text-xs font-medium mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Password Baru <span class="text-rose-500">*</span></label>
                            <input :type="showPw ? 'text' : 'password'" wire:model="password_confirmation" required minlength="8" placeholder="Ketik ulang password Anda"
                                class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                        </div>
                    </div>
                </div>

                <!-- STEP 04: UNGGAH DOKUMEN -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <span class="px-2.5 py-1 rounded-lg bg-[#0B1215] text-[#C8F963] font-mono text-xs font-bold">04</span>
                        <div>
                            <h2 class="text-base font-bold text-[#0B1215]">Unggah Berkas Verifikasi</h2>
                            <p class="text-xs text-slate-400">Format JPG/PNG maks. 2MB per file. Disimpan privat hanya untuk verifikasi petugas desa.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="p-4 bg-[#F6F8FB] rounded-2xl border border-slate-200/80">
                            <label class="block text-xs font-bold text-[#0B1215] mb-2">Foto KTP Asli <span class="text-rose-500">*</span></label>
                            <input type="file" wire:model="foto_ktp" accept=".jpg,.jpeg,.png,.webp" required
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-white file:text-[#0B1215] file:shadow-xs hover:file:bg-[#C8F963] cursor-pointer transition">
                            <span wire:loading wire:target="foto_ktp" class="text-xs text-[#0A7CFF] mt-1.5 block font-medium">Mengunggah KTP...</span>
                            @error('foto_ktp') <span class="text-rose-600 text-xs font-medium mt-1.5 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="p-4 bg-[#F6F8FB] rounded-2xl border border-slate-200/80">
                            <label class="block text-xs font-bold text-[#0B1215] mb-2">Foto Kartu Keluarga (KK) <span class="text-rose-500">*</span></label>
                            <input type="file" wire:model="foto_kk" accept=".jpg,.jpeg,.png,.webp" required
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-white file:text-[#0B1215] file:shadow-xs hover:file:bg-[#C8F963] cursor-pointer transition">
                            <span wire:loading wire:target="foto_kk" class="text-xs text-[#0A7CFF] mt-1.5 block font-medium">Mengunggah KK...</span>
                            @error('foto_kk') <span class="text-rose-600 text-xs font-medium mt-1.5 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- FOOTER SUBMIT -->
                <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs sm:text-sm text-slate-500">
                        Sudah memiliki akun warga?
                        <a href="{{ route('login') }}" class="font-bold text-[#0B1215] hover:text-[#0A7CFF] ml-1 transition">
                            Masuk di Sini ↗
                        </a>
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full sm:w-auto px-7 py-3.5 bg-[#0B1215] hover:bg-slate-800 text-white font-bold rounded-full text-sm shadow-sm transition duration-150 cursor-pointer inline-flex items-center justify-center gap-2.5 disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpan">Kirim Data Registrasi</span>
                        <span wire:loading wire:target="simpan">Menyimpan Pendaftaran...</span>
                        <span wire:loading.remove wire:target="simpan" class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
