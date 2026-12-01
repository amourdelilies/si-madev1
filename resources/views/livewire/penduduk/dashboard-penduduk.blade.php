<div class="max-w-6xl mx-auto space-y-6">

    <!-- TOP BENTO HERO + QUICK METRICS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Left Sky Card -->
        <div class="lg:col-span-8 sky-atmosphere rounded-3xl p-6 sm:p-8 text-white flex flex-col justify-between relative overflow-hidden border border-sky-300/60">
            <div class="absolute -right-12 -top-12 w-48 h-48 bg-white/20 blur-2xl rounded-full pointer-events-none"></div>

            <div class="flex flex-wrap items-center justify-between gap-3 relative z-10">
                <span class="inline-flex items-center gap-2 bg-white text-[#0B1215] px-3.5 py-1 rounded-full text-[11px] font-bold shadow-xs">
                    <span class="w-2 h-2 rounded-full {{ $penduduk?->is_aktif ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $penduduk?->is_aktif ? 'Akun Warga Terverifikasi' : 'Menunggu Verifikasi Desa' }}
                </span>

                <span class="text-xs font-medium text-white/85">
                    Desa Badung · Kuta Selatan
                </span>
            </div>

            <div class="mt-6 relative z-10">
                <p class="text-xs text-white/85 font-medium">Selamat datang kembali,</p>
                <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-white mt-0.5">
                    {{ Auth::user()->name }}
                </h1>
            </div>
        </div>

        <!-- Right Quick Stats Bento -->
        <div class="lg:col-span-4 sky-bezel flex">
            <div class="sky-bezel-inner p-6 w-full flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400">/ Ringkasan Aktivitas /</span>
                    <span class="w-6 h-6 rounded-lg bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold">✦</span>
                </div>

                <div class="grid grid-cols-3 gap-2 pt-4 mt-2 border-t border-slate-100">
                    <div>
                        <p class="text-2xl font-extrabold font-mono text-[#0B1215]">{{ $riwayatSurat->count() }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-0.5">Surat</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold font-mono text-[#0B1215]">{{ $daftarPengaduan->count() }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-0.5">Aduan</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold font-mono text-[#0B1215]">{{ $riwayatPenerimaan->count() }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-0.5">Bantuan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($penduduk)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- SIDEBAR PILL RAIL -->
            <aside class="lg:col-span-3 bg-white p-3.5 rounded-3xl border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.03)] space-y-1">
                <p class="text-[11px] font-semibold text-slate-400 px-3.5 py-2">/ Menu Layanan /</p>

                @foreach([
                    'profil' => ['label' => 'Profil & Keamanan', 'icon' => 'user'],
                    'surat' => ['label' => 'Permohonan Surat', 'icon' => 'document-text'],
                    'pengaduan' => ['label' => 'Aspirasi & Aduan', 'icon' => 'chat-bubble-left-right'],
                    'lumbung' => ['label' => 'Lumbung Desa', 'icon' => 'building-storefront']
                ] as $tab => $data)
                    @php
                        $mustChangePw = (bool) Auth::user()->must_change_password;
                        $isLocked = ($tab !== 'profil' && $mustChangePw) || (in_array($tab, ['surat', 'lumbung']) && !$penduduk->is_aktif);
                        $isActive = $activeTab === $tab;
                    @endphp
                    <button wire:click="$set('activeTab', '{{ $tab }}')"
                        @if($isLocked) disabled @endif
                        @class([
                            'w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs sm:text-sm transition text-left cursor-pointer',
                            'bg-[#0B1215] text-white font-bold shadow-xs' => $isActive,
                            'text-slate-600 font-semibold hover:bg-[#F6F8FB] hover:text-[#0B1215]' => !$isActive && !$isLocked,
                            'opacity-40 cursor-not-allowed text-slate-400' => $isLocked,
                        ])>
                        <div class="flex items-center gap-3">
                            <x-dynamic-component :component="'heroicon-o-' . $data['icon']"
                                class="w-4 h-4 {{ $isActive ? 'text-[#C8F963]' : 'text-slate-400' }}" />
                            <span>{{ $data['label'] }}</span>
                        </div>
                        @if($isActive)
                            <span class="w-2 h-2 rounded-full bg-[#C8F963]"></span>
                        @elseif($tab === 'surat' && $penduduk->is_aktif && $riwayatSurat->count() > 0)
                            <span class="bg-slate-100 text-[#0B1215] text-[11px] px-2 py-0.5 rounded-full font-mono font-bold">{{ $riwayatSurat->count() }}</span>
                        @endif
                    </button>
                @endforeach
            </aside>

            <!-- KONTEN UTAMA KANAN -->
            <div class="lg:col-span-9 space-y-6">

                <!-- TAB 1: PROFIL WARGA & KEAMANAN -->
                @if($activeTab === 'profil')
                    @if(Auth::user()->must_change_password)
                        <div class="p-5 rounded-2xl bg-sky-50 border border-sky-200 text-[#0B1215] flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">!</span>
                            <div>
                                <p class="font-bold text-sm">Wajib Membuat Password Pribadi Baru</p>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                    Akun Anda menggunakan password sementara dari Perangkat Desa. Silakan buat password pribadi Anda pada formulir Keamanan Akun di bawah untuk membuka seluruh layanan.
                                </p>
                            </div>
                        </div>
                    @endif

                    @if(!$penduduk->is_aktif)
                        <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-amber-200 text-amber-900 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">!</span>
                            <div>
                                <p class="font-bold text-sm">Berkas Sedang Ditinjau Perangkat Desa</p>
                                <p class="text-xs text-amber-800/90 mt-0.5 leading-relaxed">
                                    Menu Permohonan Surat dan Lumbung Desa akan terbuka otomatis setelah KTP &amp; KK Anda selesai diverifikasi petugas.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- KARTU IDENTITAS DENGAN MASKING NOMOR KK -->
                    <div class="sky-bezel">
                        <div class="sky-bezel-inner p-6 sm:p-8 space-y-6">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                                <div>
                                    <span class="text-xs text-slate-400 font-medium block mb-0.5">/ Identitas Terdaftar /</span>
                                    <h2 class="text-xl font-extrabold text-[#0B1215] tracking-tight">
                                        Profil Kependudukan
                                    </h2>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $penduduk->is_aktif ? 'bg-[#C8F963] text-[#0B1215]' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $penduduk->is_aktif ? '✓ Terverifikasi Resmi' : 'Menunggu Verifikasi' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60">
                                    <p class="text-xs font-medium text-slate-400">Nama Lengkap</p>
                                    <p class="font-bold text-[#0B1215] text-sm mt-1">{{ $penduduk->nama_lengkap }}</p>
                                </div>

                                <div class="bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60">
                                    <p class="text-xs font-medium text-slate-400">Nomor Induk Kependudukan (NIK)</p>
                                    <p class="font-bold text-[#0B1215] text-sm mt-1 font-mono tracking-wider">{{ $penduduk->nik }}</p>
                                </div>

                                @php
                                    $rawKk = (string) ($penduduk->no_kk ?? '');
                                    $maskedKk = strlen($rawKk) >= 10
                                        ? substr($rawKk, 0, 6) . '••••••••' . substr($rawKk, -2)
                                        : '••••••••••••••••';
                                @endphp
                                <div class="bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60" x-data="{ showKk: false }">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-medium text-slate-400">Nomor Kartu Keluarga</p>
                                        @if($rawKk)
                                            <button type="button" @click="showKk = !showKk" class="text-[11px] font-bold text-[#0A7CFF] hover:underline cursor-pointer">
                                                <span x-text="showKk ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                                            </button>
                                        @endif
                                    </div>
                                    <p class="font-bold text-[#0B1215] text-sm mt-1 font-mono tracking-wider">
                                        <span x-show="!showKk">{{ $maskedKk }}</span>
                                        <span x-show="showKk" style="display: none;">{{ $rawKk ?: '-' }}</span>
                                    </p>
                                </div>

                                <div class="bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60">
                                    <p class="text-xs font-medium text-slate-400">Tempat, Tanggal Lahir</p>
                                    <p class="font-bold text-[#0B1215] text-sm mt-1">{{ $penduduk->tempat_lahir }}, {{ $penduduk->tanggal_lahir }}</p>
                                </div>

                                <div class="bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60">
                                    <p class="text-xs font-medium text-slate-400">Pekerjaan</p>
                                    <p class="font-bold text-[#0B1215] text-sm mt-1">{{ $penduduk->pekerjaan }}</p>
                                </div>

                                <div class="bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60">
                                    <p class="text-xs font-medium text-slate-400">Status Perkawinan</p>
                                    <p class="font-bold text-[#0B1215] text-sm mt-1">{{ $penduduk->status_perkawinan ?? '-' }}</p>
                                </div>

                                <div class="sm:col-span-2 bg-[#F6F8FB] p-4 rounded-2xl border border-slate-200/60">
                                    <p class="text-xs font-medium text-slate-400">Alamat Domisili</p>
                                    <p class="font-semibold text-[#0B1215] text-sm mt-1 leading-relaxed">{{ $penduduk->alamat }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU KEAMANAN AKUN: UBAH PASSWORD & EMAIL PEMULIHAN -->
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.03)] p-6 sm:p-8 space-y-6" x-data="{ showPw: false }">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <span class="text-xs text-slate-400 font-medium block mb-0.5">/ Pengaturan Kredensial /</span>
                                <h3 class="text-lg font-extrabold text-[#0B1215] tracking-tight">Keamanan Akun &amp; Pemulihan</h3>
                            </div>
                            <button type="button" @click="showPw = !showPw" class="text-xs font-bold text-slate-500 hover:text-[#0B1215] cursor-pointer">
                                <span x-text="showPw ? 'Sembunyikan' : 'Tampilkan Karakter'">Tampilkan Karakter</span>
                            </button>
                        </div>

                        @if (session()->has('message_keamanan'))
                            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm font-medium flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                                <span>{{ session('message_keamanan') }}</span>
                            </div>
                        @endif

                        <!-- Form Ubah Password -->
                        <form wire:submit.prevent="ubahPassword" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @if(!Auth::user()->must_change_password)
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Saat Ini <span class="text-rose-500">*</span></label>
                                        <input :type="showPw ? 'text' : 'password'" wire:model="password_saat_ini" required placeholder="Password lama"
                                            class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-3.5 py-2.5 text-sm">
                                        @error('password_saat_ini') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                                    <input :type="showPw ? 'text' : 'password'" wire:model="password_baru" required minlength="8" placeholder="Min. 8 karakter"
                                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-3.5 py-2.5 text-sm">
                                    @error('password_baru') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Password Baru <span class="text-rose-500">*</span></label>
                                    <input :type="showPw ? 'text' : 'password'" wire:model="password_baru_confirmation" required minlength="8" placeholder="Ketik ulang password baru"
                                        class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-5 py-2.5 bg-[#0B1215] hover:bg-slate-800 text-white rounded-full text-xs font-bold transition cursor-pointer inline-flex items-center gap-2">
                                    <span>Perbarui Password</span>
                                    <span class="w-4 h-4 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-[10px]">↗</span>
                                </button>
                            </div>
                        </form>

                        <!-- Form Email Pemulihan -->
                        <form wire:submit.prevent="simpanEmailPemulihan" class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-end gap-3">
                            <div class="flex-grow">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Pemulihan Mandiri <span class="text-slate-400 font-normal">(Digunakan saat Lupa Password)</span></label>
                                <input type="email" wire:model="email_pemulihan" required placeholder="Masukkan alamat email aktif Anda (misal: wayan@gmail.com)"
                                    class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-3.5 py-2.5 text-sm">
                                @error('email_pemulihan') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                            </div>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-5 py-2.5 bg-[#F6F8FB] hover:bg-[#C8F963] text-[#0B1215] border border-slate-200 rounded-full text-xs font-bold transition cursor-pointer shrink-0">
                                Simpan Email
                            </button>
                        </form>
                    </div>
                @endif

                <!-- TAB 2: LAYANAN SURAT -->
                @if($activeTab === 'surat' && $penduduk->is_aktif)
                    <div class="sky-bezel">
                        <div class="sky-bezel-inner p-6 sm:p-8 space-y-6">
                            <div class="border-b border-slate-100 pb-4">
                                <span class="text-xs text-slate-400 font-medium block mb-0.5">/ Pengajuan Daring /</span>
                                <h2 class="text-xl font-extrabold text-[#0B1215] tracking-tight">
                                    Formulir Permohonan Surat
                                </h2>
                            </div>

                            @if (session()->has('message'))
                                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-sm font-medium flex items-center gap-3">
                                    <span class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                                    <span>{{ session('message') }}</span>
                                </div>
                            @endif

                            <form wire:submit.prevent="ajukanSurat" class="space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                    <div class="md:col-span-5">
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Surat <span class="text-rose-500">*</span></label>
                                        <select wire:model.live="jenis_surat" required
                                            class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm">
                                            <option value="">-- Pilih Jenis Surat --</option>
                                            <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                                            <option value="Surat Keterangan Usaha (SKU)">Surat Keterangan Usaha (SKU)</option>
                                            <option value="Surat Keterangan Tidak Mampu (SKTM)">Surat Keterangan Tidak Mampu (SKTM)</option>
                                            <option value="Surat Pengantar SKCK">Surat Pengantar SKCK</option>
                                            <option value="Surat Pindah">Surat Pindah</option>
                                            <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                                            <option value="Surat Keterangan Ahli Waris">Surat Keterangan Ahli Waris</option>
                                            <option value="Surat Keterangan Kelahiran">Surat Keterangan Kelahiran</option>
                                        </select>
                                        @error('jenis_surat') <span class="text-xs text-rose-600 block font-medium mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="md:col-span-7">
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Keperluan Pengajuan <span class="text-rose-500">*</span></label>
                                        <input type="text" wire:model="keperluan" required placeholder="Contoh: Persyaratan pengajuan beasiswa / KUR"
                                            class="w-full rounded-xl border-slate-200 bg-[#F6F8FB] focus:bg-white px-4 py-2.5 text-sm placeholder:text-slate-400">
                                        @error('keperluan') <span class="text-xs text-rose-600 block font-medium mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                @if(!empty($dynamicFormFields))
                                    <div class="bg-[#F6F8FB] p-5 rounded-2xl border border-slate-200/80 space-y-4">
                                        <h3 class="text-xs font-bold text-[#0B1215] uppercase tracking-wider">Rincian Data Tambahan</h3>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            @foreach($dynamicFormFields as $field)
                                                <div class="{{ $field['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                                        {{ $field['label'] }} @if($field['required']) <span class="text-rose-500">*</span> @endif
                                                    </label>

                                                    @if($field['type'] === 'text' || $field['type'] === 'date')
                                                        <input type="{{ $field['type'] }}" wire:model="data_kustom.{{ $field['name'] }}" {{ $field['required'] ? 'required' : '' }} placeholder="{{ $field['placeholder'] ?? '' }}"
                                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm placeholder:text-slate-400">
                                                    @elseif($field['type'] === 'select')
                                                        <select wire:model="data_kustom.{{ $field['name'] }}" {{ $field['required'] ? 'required' : '' }}
                                                            class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-sm">
                                                            <option value="">-- Pilih {{ $field['label'] }} --</option>
                                                            @foreach($field['options'] as $opt)
                                                                <option value="{{ $opt }}">{{ $opt }}</option>
                                                            @endforeach
                                                        </select>
                                                    @endif
                                                    @error('data_kustom.' . $field['name']) <span class="text-xs text-rose-600 block font-medium mt-1">{{ $message }}</span> @enderror
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($dynamicUploadFields))
                                    <div class="bg-[#F6F8FB] p-5 rounded-2xl border border-slate-200/80 space-y-4">
                                        <div>
                                            <h3 class="text-xs font-bold text-[#0B1215] uppercase tracking-wider">Dokumen Persyaratan</h3>
                                            <p class="text-xs text-slate-500 mt-0.5">Unggah berkas pendukung yang sesuai (maksimal 2MB per file).</p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            @foreach($dynamicUploadFields as $upload)
                                                <div class="bg-white p-4 rounded-xl border border-slate-200/80 flex flex-col justify-between gap-2">
                                                    <div>
                                                        <label class="text-xs font-bold text-[#0B1215] flex items-center gap-1.5">
                                                            <span class="w-4 h-4 rounded-full {{ isset($bukti_pendukung[$upload['name']]) ? 'bg-[#C8F963] text-[#0B1215]' : 'bg-slate-100 text-slate-400' }} inline-flex items-center justify-center text-[10px] font-bold">
                                                                {{ isset($bukti_pendukung[$upload['name']]) ? '✓' : '•' }}
                                                            </span>
                                                            <span>{{ $upload['label'] }}</span>
                                                            @if($upload['required'])
                                                                <span class="text-rose-500">*</span>
                                                            @else
                                                                <span class="text-slate-400 font-normal">(Opsional)</span>
                                                            @endif
                                                        </label>
                                                        <span class="text-[11px] text-slate-400 block mt-0.5">Format: {{ strtoupper(str_replace('.', ' ', $upload['accept'])) }}</span>
                                                    </div>

                                                    <input type="file" wire:model="bukti_pendukung.{{ $upload['name'] }}" {{ $upload['required'] ? 'required' : '' }} accept="{{ $upload['accept'] }}"
                                                        class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#F6F8FB] file:text-[#0B1215] hover:file:bg-[#C8F963] mt-1 cursor-pointer transition">
                                                    @error('bukti_pendukung.' . $upload['name']) <span class="text-xs text-rose-600 block font-medium mt-1">{{ $message }}</span> @enderror
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="flex justify-end border-t border-slate-100 pt-4">
                                    <button type="submit" wire:loading.attr="disabled"
                                        class="px-6 py-3 bg-[#0B1215] hover:bg-slate-800 text-white rounded-full text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer inline-flex items-center gap-2 disabled:opacity-50">
                                        <span wire:loading.remove wire:target="ajukanSurat">Kirim Permohonan Surat</span>
                                        <span wire:loading wire:target="ajukanSurat">Mengirim Berkas...</span>
                                        <span wire:loading.remove wire:target="ajukanSurat" class="w-5 h-5 rounded-full bg-[#C8F963] text-[#0B1215] inline-flex items-center justify-center text-xs">↗</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- RIWAYAT SURAT -->
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.03)] overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-base font-bold text-[#0B1215]">Riwayat Permohonan Surat</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Unduh surat resmi setelah status selesai diterbitkan perangkat desa.</p>
                            </div>
                            <span class="text-xs font-mono font-bold bg-[#F6F8FB] text-[#0B1215] border border-slate-200/70 px-3 py-1 rounded-full">{{ $riwayatSurat->count() }} Data</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-[#F6F8FB] text-slate-500 font-semibold text-xs border-b border-slate-200/70">
                                    <tr>
                                        <th class="px-6 py-3.5">Tanggal</th>
                                        <th class="px-6 py-3.5">Jenis Surat</th>
                                        <th class="px-6 py-3.5">Keperluan</th>
                                        <th class="px-6 py-3.5 text-center">Status &amp; Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($riwayatSurat as $surat)
                                        <tr class="hover:bg-[#F6F8FB]/70 transition">
                                            <td class="px-6 py-4 text-xs font-mono text-slate-500 whitespace-nowrap">{{ $surat->created_at->format('d M Y') }}</td>
                                            <td class="px-6 py-4 font-bold text-[#0B1215]">
                                                {{ $surat->jenis_surat ?? $surat->jenisSurat?->nama_surat }}
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 max-w-xs truncate">{{ $surat->keperluan }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div>
                                                    <span @class([
                                                        'px-3 py-1 rounded-full text-xs font-bold inline-block',
                                                        'bg-rose-50 text-rose-700 border border-rose-200' => $surat->status === 'ditolak',
                                                        'bg-[#C8F963]/60 text-[#0B1215]' => in_array($surat->status, ['disetujui', 'selesai']),
                                                        'bg-sky-50 text-[#0A7CFF] border border-sky-200' => !in_array($surat->status, ['ditolak', 'disetujui', 'selesai']),
                                                    ])>
                                                        {{ $surat->status === 'disetujui' || $surat->status === 'selesai' ? '✓ Selesai Terbit' : ($surat->status === 'ditolak' ? 'Ditolak' : 'Diproses') }}
                                                    </span>
                                                </div>

                                                @if(in_array(strtolower($surat->status), ['disetujui', 'selesai']) && $surat->jalur_pdf)
                                                    <div class="flex items-center justify-center gap-2 mt-2.5">
                                                        <a href="{{ route('dokumen.pengajuan.surat', $surat->id) }}"
                                                           target="_blank" rel="noopener"
                                                           class="inline-flex items-center px-3 py-1 bg-[#F6F8FB] hover:bg-slate-200/70 text-[#0B1215] text-xs font-bold rounded-full border border-slate-200 transition">
                                                            Lihat
                                                        </a>
                                                        <a href="{{ route('dokumen.pengajuan.surat', ['pengajuan' => $surat->id, 'download' => 1]) }}"
                                                           class="inline-flex items-center px-3 py-1 bg-[#0B1215] hover:bg-slate-800 text-white text-xs font-bold rounded-full transition">
                                                            Unduh PDF ↗
                                                        </a>
                                                    </div>
                                                @elseif(strtolower($surat->status) === 'ditolak' && $surat->catatan_admin)
                                                    <p class="text-xs text-rose-600 mt-1.5 max-w-[180px] mx-auto leading-snug" title="{{ $surat->catatan_admin }}">
                                                        Catatan: {{ $surat->catatan_admin }}
                                                    </p>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">
                                                Belum ada permohonan surat yang diajukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- TAB 3: PENGADUAN WARGA -->
                @if($activeTab === 'pengaduan')
                    <livewire:pengaduan.riwayat-pengaduan-singkat />
                @endif

                <!-- TAB 4: LUMBUNG DESA -->
                @if($activeTab === 'lumbung' && $penduduk->is_aktif)
                    <div class="sky-bezel">
                        <div class="sky-bezel-inner overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="text-xs text-slate-400 font-medium block mb-0.5">/ Jaring Pengaman Pangan /</span>
                                    <h3 class="text-xl font-extrabold text-[#0B1215] tracking-tight">
                                        Bantuan Lumbung Desa
                                    </h3>
                                </div>
                                <span class="text-xs font-mono font-bold bg-[#C8F963] text-[#0B1215] px-3 py-1 rounded-full">{{ $riwayatPenerimaan->count() }} Paket</span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-[#F6F8FB] text-slate-500 font-semibold text-xs border-b border-slate-200/70">
                                        <tr>
                                            <th class="px-6 py-3.5">Tanggal Terima</th>
                                            <th class="px-6 py-3.5">Komoditas / Bantuan</th>
                                            <th class="px-6 py-3.5">Kuantitas</th>
                                            <th class="px-6 py-3.5">Sumber Program</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse($riwayatPenerimaan as $terima)
                                            <tr class="hover:bg-[#F6F8FB]/70 transition">
                                                <td class="px-6 py-4 text-xs font-mono text-slate-500 whitespace-nowrap">{{ $terima->created_at->format('d M Y') }}</td>
                                                <td class="px-6 py-4 font-bold text-[#0B1215]">{{ $terima->nama_barang }}</td>
                                                <td class="px-6 py-4 font-mono font-bold text-[#0A7CFF]">+{{ $terima->jumlah_bantuan }} Unit/Kg</td>
                                                <td class="px-6 py-4">
                                                    <span class="px-3 py-1 bg-[#F6F8FB] border border-slate-200/80 text-slate-700 rounded-full text-xs font-semibold">
                                                        {{ $terima->sumber_bantuan }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">
                                                    Belum ada riwayat penerimaan bantuan sosial lumbung desa pada periode ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    @else
        <div class="sky-bezel max-w-md mx-auto my-12">
            <div class="sky-bezel-inner p-8 text-center">
                <x-heroicon-o-exclamation-triangle class="w-10 h-10 text-amber-500 mx-auto mb-3" />
                <p class="text-base font-bold text-[#0B1215]">Profil Kependudukan Belum Terhubung</p>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Silakan hubungi perangkat desa untuk menyambungkan akun Anda dengan data kependudukan desa.</p>
            </div>
        </div>
    @endif
</div>
