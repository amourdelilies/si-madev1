<div class="max-w-6xl mx-auto space-y-6">

    <!-- HEADER SAMBUTAN + RINGKASAN AKTIVITAS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-8 forest-banner rounded-2xl p-6 sm:p-8 text-white flex flex-col justify-between">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 bg-white text-[#16241B] px-3.5 py-1 rounded-full text-xs font-semibold shadow-sm">
                    @if($penduduk?->is_aktif)
                        <x-heroicon-o-check-badge class="w-4 h-4 text-emerald-700" />
                    @else
                        <x-heroicon-o-clock class="w-4 h-4 text-amber-600" />
                    @endif
                    <span>{{ $penduduk?->is_aktif ? 'Akun Warga Terverifikasi' : 'Menunggu Verifikasi Desa' }}</span>
                </span>

                <span class="text-xs sm:text-sm font-medium text-white/85">
                    Pemerintah Desa Badung
                </span>
            </div>

            <div class="mt-6">
                <p class="text-sm text-white/85">Selamat datang kembali,</p>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white mt-0.5">
                    {{ Auth::user()->name }}
                </h1>
            </div>
        </div>

        <div class="lg:col-span-4 surface-card p-6 flex flex-col justify-between">
            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Ringkasan Aktivitas</p>

            <div class="grid grid-cols-3 gap-3 pt-4 mt-2 border-t border-[#E8EFEA]">
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#16241B] font-heading">{{ $riwayatSurat->count() }}</p>
                    <p class="text-xs sm:text-sm text-[#526558] font-medium mt-0.5">Surat</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#16241B] font-heading">{{ $daftarPengaduan->count() }}</p>
                    <p class="text-xs sm:text-sm text-[#526558] font-medium mt-0.5">Aduan</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#16241B] font-heading">{{ $riwayatPenerimaan->count() }}</p>
                    <p class="text-xs sm:text-sm text-[#526558] font-medium mt-0.5">Bantuan</p>
                </div>
            </div>
        </div>
    </div>

    @if($penduduk)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- MENU SAMPING -->
            <aside class="lg:col-span-3 surface-card p-3.5 space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider text-[#526558] px-3.5 py-2">Menu Layanan</p>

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
                            'w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm transition text-left cursor-pointer',
                            'bg-[#1B4332] text-white font-semibold shadow-sm' => $isActive,
                            'text-[#334438] font-medium hover:bg-[#EAF3EC] hover:text-[#1B4332]' => !$isActive && !$isLocked,
                            'opacity-45 cursor-not-allowed text-slate-400' => $isLocked,
                        ])>
                        <div class="flex items-center gap-3">
                            <x-dynamic-component :component="'heroicon-o-' . $data['icon']"
                                class="w-5 h-5 {{ $isActive ? 'text-[#B7E4C7]' : 'text-[#526558]' }}" />
                            <span>{{ $data['label'] }}</span>
                        </div>
                        @if($isLocked)
                            <x-heroicon-o-lock-closed class="w-4 h-4 text-slate-400" />
                        @elseif($isActive)
                            <span class="w-2 h-2 rounded-full bg-[#B7E4C7]"></span>
                        @elseif($tab === 'surat' && $penduduk->is_aktif && $riwayatSurat->count() > 0)
                            <span class="bg-[#EAF3EC] text-[#1B4332] text-xs px-2 py-0.5 rounded-full font-bold">{{ $riwayatSurat->count() }}</span>
                        @endif
                    </button>
                @endforeach
            </aside>

            <!-- KONTEN UTAMA KANAN -->
            <div class="lg:col-span-9 space-y-6">

                <!-- TAB 1: PROFIL WARGA & KEAMANAN -->
                @if($activeTab === 'profil')
                    @if(Auth::user()->must_change_password)
                        <div class="p-5 rounded-2xl bg-[#EAF3EC] border border-[#B7D3C0] text-[#16241B] flex items-start gap-3.5">
                            <x-heroicon-o-key class="w-6 h-6 text-[#1B4332] shrink-0 mt-0.5" />
                            <div class="space-y-1">
                                <p class="font-bold text-base text-[#1B4332]">Wajib Membuat Password Pribadi Baru</p>
                                <p class="text-sm text-[#3E5245] leading-relaxed">
                                    Akun Anda masih menggunakan password sementara dari Perangkat Desa. Silakan buat password pribadi Anda pada bagian Keamanan Akun di bawah untuk membuka seluruh layanan.
                                </p>
                            </div>
                        </div>
                    @endif

                    @if(!$penduduk->is_aktif)
                        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-3.5">
                            <x-heroicon-o-clock class="w-6 h-6 text-amber-700 shrink-0 mt-0.5" />
                            <div class="space-y-1">
                                <p class="font-bold text-base">Berkas Sedang Ditinjau Perangkat Desa</p>
                                <p class="text-sm text-amber-800 leading-relaxed">
                                    Menu Permohonan Surat dan Lumbung Desa akan terbuka otomatis setelah KTP &amp; KK Anda selesai diverifikasi petugas.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- KARTU IDENTITAS -->
                    <div class="surface-card p-6 sm:p-8 space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E6EEE8] pb-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Identitas Terdaftar</p>
                                <h2 class="text-xl font-extrabold text-[#16241B] mt-0.5">
                                    Profil Kependudukan
                                </h2>
                            </div>
                            <span class="px-3.5 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 {{ $penduduk->is_aktif ? 'bg-[#EAF3EC] text-[#1B4332]' : 'bg-amber-100 text-amber-800' }}">
                                @if($penduduk->is_aktif)
                                    <x-heroicon-o-check-badge class="w-4 h-4" />
                                @else
                                    <x-heroicon-o-clock class="w-4 h-4" />
                                @endif
                                <span>{{ $penduduk->is_aktif ? 'Terverifikasi Resmi' : 'Menunggu Verifikasi' }}</span>
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]">
                                <p class="text-xs font-medium text-[#526558]">Nama Lengkap</p>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1">{{ $penduduk->nama_lengkap }}</p>
                            </div>

                            <div class="bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]">
                                <p class="text-xs font-medium text-[#526558]">Nomor Induk Kependudukan (NIK)</p>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1 tracking-wide">{{ $penduduk->nik }}</p>
                            </div>

                            @php
                                $rawKk = (string) ($penduduk->no_kk ?? '');
                                $maskedKk = strlen($rawKk) >= 10
                                    ? substr($rawKk, 0, 6) . '••••••••' . substr($rawKk, -2)
                                    : '••••••••••••••••';
                            @endphp
                            <div class="bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]" x-data="{ showKk: false }">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-medium text-[#526558]">Nomor Kartu Keluarga</p>
                                    @if($rawKk)
                                        <button type="button" @click="showKk = !showKk" class="text-xs font-semibold text-[#2D6A4F] hover:underline cursor-pointer inline-flex items-center gap-1">
                                            <x-heroicon-o-eye x-show="!showKk" class="w-3.5 h-3.5" />
                                            <x-heroicon-o-eye-slash x-show="showKk" style="display: none;" class="w-3.5 h-3.5" />
                                            <span x-text="showKk ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                                        </button>
                                    @endif
                                </div>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1 tracking-wide">
                                    <span x-show="!showKk">{{ $maskedKk }}</span>
                                    <span x-show="showKk" style="display: none;">{{ $rawKk ?: '-' }}</span>
                                </p>
                            </div>

                            <div class="bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]">
                                <p class="text-xs font-medium text-[#526558]">Tempat, Tanggal Lahir</p>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1">{{ $penduduk->tempat_lahir }}, {{ $penduduk->tanggal_lahir }}</p>
                            </div>

                            <div class="bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]">
                                <p class="text-xs font-medium text-[#526558]">Pekerjaan</p>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1">{{ $penduduk->pekerjaan }}</p>
                            </div>

                            <div class="bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]">
                                <p class="text-xs font-medium text-[#526558]">Status Perkawinan</p>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1">{{ $penduduk->status_perkawinan ?? '-' }}</p>
                            </div>

                            <div class="sm:col-span-2 bg-[#F7FAF8] p-4 rounded-xl border border-[#E2ECE4]">
                                <p class="text-xs font-medium text-[#526558]">Alamat Domisili</p>
                                <p class="font-semibold text-[#16241B] text-[15px] mt-1 leading-relaxed">{{ $penduduk->alamat }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU KEAMANAN AKUN -->
                    <div class="surface-card p-6 sm:p-8 space-y-6" x-data="{ showPw: false }">
                        <div class="flex items-center justify-between border-b border-[#E6EEE8] pb-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Pengaturan Akun</p>
                                <h3 class="text-lg sm:text-xl font-extrabold text-[#16241B] mt-0.5">Keamanan &amp; Email Pemulihan</h3>
                            </div>
                            <button type="button" @click="showPw = !showPw" class="text-xs sm:text-sm font-semibold text-[#2D6A4F] hover:underline cursor-pointer inline-flex items-center gap-1">
                                <x-heroicon-o-eye x-show="!showPw" class="w-4 h-4" />
                                <x-heroicon-o-eye-slash x-show="showPw" style="display: none;" class="w-4 h-4" />
                                <span x-text="showPw ? 'Sembunyikan' : 'Lihat Password'">Lihat Password</span>
                            </button>
                        </div>

                        @if (session()->has('message_keamanan'))
                            <div class="p-4 bg-[#EAF3EC] border border-[#B7D3C0] text-[#1B4332] rounded-xl text-sm font-medium flex items-start gap-2.5">
                                <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
                                <span>{{ session('message_keamanan') }}</span>
                            </div>
                        @endif

                        <form wire:submit.prevent="ubahPassword" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @if(!Auth::user()->must_change_password)
                                    <div>
                                        <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Password Saat Ini <span class="text-rose-500">*</span></label>
                                        <input :type="showPw ? 'text' : 'password'" wire:model="password_saat_ini" required placeholder="Password lama"
                                            class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                                        @error('password_saat_ini') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                                    <input :type="showPw ? 'text' : 'password'" wire:model="password_baru" required minlength="8" placeholder="Minimal 8 karakter"
                                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                                    @error('password_baru') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Ulangi Password Baru <span class="text-rose-500">*</span></label>
                                    <input :type="showPw ? 'text' : 'password'" wire:model="password_baru_confirmation" required minlength="8" placeholder="Ketik ulang password baru"
                                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-5 py-2.5 bg-[#1B4332] hover:bg-[#143325] text-white rounded-xl text-sm font-semibold transition cursor-pointer inline-flex items-center gap-2">
                                    <x-heroicon-o-check class="w-4 h-4" />
                                    <span>Simpan Password Baru</span>
                                </button>
                            </div>
                        </form>

                        <form wire:submit.prevent="simpanEmailPemulihan" class="pt-5 border-t border-[#E6EEE8] flex flex-col sm:flex-row sm:items-end gap-3">
                            <div class="flex-grow">
                                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Email Pemulihan Mandiri <span class="text-[#627568] font-normal">(Digunakan saat lupa password)</span></label>
                                <input type="email" wire:model="email_pemulihan" required placeholder="Masukkan alamat email aktif Anda"
                                    class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
                                @error('email_pemulihan') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                            </div>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-5 py-2.5 bg-[#EAF3EC] hover:bg-[#DCEBDF] text-[#1B4332] border border-[#C5D6CA] rounded-xl text-sm font-semibold transition cursor-pointer shrink-0 inline-flex items-center justify-center gap-1.5">
                                <x-heroicon-o-envelope class="w-4 h-4" />
                                <span>Simpan Email</span>
                            </button>
                        </form>
                    </div>
                @endif

                <!-- TAB 2: LAYANAN SURAT -->
                @if($activeTab === 'surat' && $penduduk->is_aktif)
                    <div class="surface-card p-6 sm:p-8 space-y-6">
                        <div class="border-b border-[#E6EEE8] pb-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Pengajuan Surat</p>
                            <h2 class="text-xl font-extrabold text-[#16241B] mt-0.5">
                                Formulir Permohonan Surat Resmi
                            </h2>
                        </div>

                        @if (session()->has('message'))
                            <div class="p-4 bg-[#EAF3EC] border border-[#B7D3C0] text-[#1B4332] rounded-xl text-sm font-medium flex items-start gap-2.5">
                                <x-heroicon-o-check-circle class="w-5 h-5 text-[#1B4332] shrink-0 mt-0.5" />
                                <span>{{ session('message') }}</span>
                            </div>
                        @endif

                        <form wire:submit.prevent="ajukanSurat" class="space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                <div class="md:col-span-5">
                                    <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Jenis Surat <span class="text-rose-500">*</span></label>
                                    <select wire:model.live="jenis_surat" required
                                        class="w-full rounded-xl bg-white px-4 py-3 text-[15px]">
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
                                    <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">Keperluan Pengajuan <span class="text-rose-500">*</span></label>
                                    <input type="text" wire:model="keperluan" required placeholder="Contoh: Persyaratan pengajuan beasiswa / KUR"
                                        class="w-full rounded-xl bg-white px-4 py-3 text-[15px] placeholder:text-slate-400">
                                    @error('keperluan') <span class="text-xs text-rose-600 block font-medium mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            @if(!empty($dynamicFormFields))
                                <div class="bg-[#F7FAF8] p-5 rounded-xl border border-[#DCE7DF] space-y-4">
                                    <h3 class="text-sm font-bold text-[#1B4332]">Rincian Data Tambahan</h3>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        @foreach($dynamicFormFields as $field)
                                            <div class="{{ $field['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                                                <label class="block text-sm font-semibold text-[#1E2D24] mb-1.5">
                                                    {{ $field['label'] }} @if($field['required']) <span class="text-rose-500">*</span> @endif
                                                </label>

                                                @if($field['type'] === 'text' || $field['type'] === 'date')
                                                    <input type="{{ $field['type'] }}" wire:model="data_kustom.{{ $field['name'] }}" {{ $field['required'] ? 'required' : '' }} placeholder="{{ $field['placeholder'] ?? '' }}"
                                                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px] placeholder:text-slate-400">
                                                @elseif($field['type'] === 'select')
                                                    <select wire:model="data_kustom.{{ $field['name'] }}" {{ $field['required'] ? 'required' : '' }}
                                                        class="w-full rounded-xl bg-white px-3.5 py-2.5 text-[15px]">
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
                                <div class="bg-[#F7FAF8] p-5 rounded-xl border border-[#DCE7DF] space-y-4">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#1B4332] inline-flex items-center gap-1.5">
                                            <x-heroicon-o-paper-clip class="w-4 h-4 text-[#2D6A4F]" />
                                            <span>Dokumen Persyaratan</span>
                                        </h3>
                                        <p class="text-xs sm:text-sm text-[#526558] mt-0.5">Unggah berkas pendukung yang diminta (maksimal 2MB per berkas).</p>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        @foreach($dynamicUploadFields as $upload)
                                            <div class="bg-white p-4 rounded-xl border border-[#DCE7DF] flex flex-col justify-between gap-2">
                                                <div>
                                                    <label class="text-sm font-semibold text-[#16241B] flex items-center gap-2">
                                                        <span>{{ $upload['label'] }}</span>
                                                        @if($upload['required'])
                                                            <span class="text-rose-500">*</span>
                                                        @else
                                                            <span class="text-[#627568] font-normal text-xs">(Opsional)</span>
                                                        @endif
                                                    </label>
                                                    <span class="text-xs text-[#627568] block mt-0.5">Format: {{ strtoupper(str_replace('.', ' ', $upload['accept'])) }}</span>
                                                </div>

                                                <input type="file" wire:model="bukti_pendukung.{{ $upload['name'] }}" {{ $upload['required'] ? 'required' : '' }} accept="{{ $upload['accept'] }}"
                                                    class="block w-full text-sm text-[#47584D] file:mr-2.5 file:py-1.5 file:px-3.5 file:rounded-lg file:border file:border-[#C5D6CA] file:text-xs file:font-semibold file:bg-[#F7FAF8] file:text-[#1B4332] hover:file:bg-[#EAF3EC] mt-1 cursor-pointer transition">
                                                @error('bukti_pendukung.' . $upload['name']) <span class="text-xs text-rose-600 block font-medium mt-1">{{ $message }}</span> @enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="flex justify-end border-t border-[#E6EEE8] pt-4">
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-6 py-3 bg-[#1B4332] hover:bg-[#143325] text-white rounded-xl text-[15px] font-semibold shadow-sm transition cursor-pointer inline-flex items-center gap-2 disabled:opacity-50">
                                    <span wire:loading.remove wire:target="ajukanSurat" class="inline-flex items-center gap-2">
                                        <x-heroicon-o-paper-airplane class="w-4 h-4" />
                                        <span>Kirim Permohonan Surat</span>
                                    </span>
                                    <span wire:loading wire:target="ajukanSurat">Mengirim Berkas...</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- RIWAYAT SURAT -->
                    <div class="surface-card overflow-hidden">
                        <div class="px-6 py-5 border-b border-[#E6EEE8] flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-[#16241B]">Riwayat Permohonan Surat</h3>
                                <p class="text-xs sm:text-sm text-[#526558] mt-0.5">Unduh surat resmi setelah selesai diterbitkan oleh perangkat desa.</p>
                            </div>
                            <span class="text-xs font-semibold bg-[#EAF3EC] text-[#1B4332] px-3 py-1 rounded-full">{{ $riwayatSurat->count() }} Pengajuan</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-[#F7FAF8] text-[#47584D] font-semibold text-xs border-b border-[#E6EEE8]">
                                    <tr>
                                        <th class="px-6 py-3.5">Tanggal</th>
                                        <th class="px-6 py-3.5">Jenis Surat</th>
                                        <th class="px-6 py-3.5">Keperluan</th>
                                        <th class="px-6 py-3.5 text-center">Status &amp; Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#EDF2EE]">
                                    @forelse($riwayatSurat as $surat)
                                        <tr class="hover:bg-[#F8FAF8] transition">
                                            <td class="px-6 py-4 text-sm text-[#526558] whitespace-nowrap">{{ $surat->created_at->format('d M Y') }}</td>
                                            <td class="px-6 py-4 font-semibold text-[#16241B]">
                                                {{ $surat->jenis_surat ?? $surat->jenisSurat?->nama_surat }}
                                            </td>
                                            <td class="px-6 py-4 text-[#47584D] max-w-xs truncate">{{ $surat->keperluan }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div>
                                                    <span @class([
                                                        'px-3 py-1 rounded-full text-xs font-semibold inline-block',
                                                        'bg-rose-50 text-rose-700 border border-rose-200' => $surat->status === 'ditolak',
                                                        'bg-[#EAF3EC] text-[#1B4332]' => in_array($surat->status, ['disetujui', 'selesai']),
                                                        'bg-amber-50 text-amber-800 border border-amber-200' => !in_array($surat->status, ['ditolak', 'disetujui', 'selesai']),
                                                    ])>
                                                        {{ $surat->status === 'disetujui' || $surat->status === 'selesai' ? 'Selesai Terbit' : ($surat->status === 'ditolak' ? 'Ditolak' : 'Sedang Diproses') }}
                                                    </span>
                                                </div>

                                                @if(in_array(strtolower($surat->status), ['disetujui', 'selesai']) && $surat->jalur_pdf)
                                                    <div class="flex items-center justify-center gap-2 mt-2.5">
                                                        <a href="{{ route('dokumen.pengajuan.surat', $surat->id) }}"
                                                           target="_blank" rel="noopener"
                                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-[#F2F6F3] text-[#1B4332] text-xs font-semibold rounded-lg border border-[#C5D6CA] transition">
                                                            <x-heroicon-o-eye class="w-3.5 h-3.5" />
                                                            <span>Lihat</span>
                                                        </a>
                                                        <a href="{{ route('dokumen.pengajuan.surat', ['pengajuan' => $surat->id, 'download' => 1]) }}"
                                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1B4332] hover:bg-[#143325] text-white text-xs font-semibold rounded-lg transition">
                                                            <x-heroicon-o-arrow-down-tray class="w-3.5 h-3.5" />
                                                            <span>Unduh PDF</span>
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
                                            <td colspan="4" class="px-6 py-12 text-center text-sm text-[#526558]">
                                                <x-heroicon-o-document-text class="w-8 h-8 text-[#94A89A] mx-auto mb-2" />
                                                <span>Belum ada permohonan surat yang diajukan.</span>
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
                    <div class="surface-card overflow-hidden">
                        <div class="px-6 py-5 border-b border-[#E6EEE8] flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#2D6A4F]">Bantuan Sosial</p>
                                <h3 class="text-xl font-extrabold text-[#16241B] mt-0.5">
                                    Riwayat Bantuan Lumbung Desa
                                </h3>
                            </div>
                            <span class="text-xs font-semibold bg-[#EAF3EC] text-[#1B4332] px-3 py-1 rounded-full">{{ $riwayatPenerimaan->count() }} Paket</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-[#F7FAF8] text-[#47584D] font-semibold text-xs border-b border-[#E6EEE8]">
                                    <tr>
                                        <th class="px-6 py-3.5">Tanggal Terima</th>
                                        <th class="px-6 py-3.5">Komoditas / Bantuan</th>
                                        <th class="px-6 py-3.5">Jumlah</th>
                                        <th class="px-6 py-3.5">Sumber Program</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#EDF2EE]">
                                    @forelse($riwayatPenerimaan as $terima)
                                        <tr class="hover:bg-[#F8FAF8] transition">
                                            <td class="px-6 py-4 text-sm text-[#526558] whitespace-nowrap">{{ $terima->created_at->format('d M Y') }}</td>
                                            <td class="px-6 py-4 font-semibold text-[#16241B]">{{ $terima->nama_barang }}</td>
                                            <td class="px-6 py-4 font-bold text-[#2D6A4F]">+{{ $terima->jumlah_bantuan }} Unit/Kg</td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 bg-[#F2F7F3] border border-[#D6E5D9] text-[#1B4332] rounded-full text-xs font-medium">
                                                    {{ $terima->sumber_bantuan }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center text-sm text-[#526558]">
                                                <x-heroicon-o-archive-box class="w-8 h-8 text-[#94A89A] mx-auto mb-2" />
                                                <span>Belum ada riwayat penerimaan bantuan lumbung desa pada periode ini.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    @else
        <div class="surface-card max-w-md mx-auto my-12 p-8 text-center">
            <x-heroicon-o-exclamation-triangle class="w-10 h-10 text-amber-500 mx-auto mb-3" />
            <p class="text-base font-bold text-[#16241B]">Profil Kependudukan Belum Terhubung</p>
            <p class="text-sm text-[#47584D] mt-1.5 leading-relaxed">Silakan hubungi perangkat desa untuk menyambungkan akun Anda dengan data kependudukan desa.</p>
        </div>
    @endif
</div>
