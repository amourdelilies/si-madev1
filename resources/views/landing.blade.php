@component('welcome', ['title' => 'SI-MADE — Portal Layanan Desa Badung'])
<div class="max-w-6xl mx-auto space-y-20">

    <!-- 1. HERO SECTION -->
    <section class="rounded-3xl border border-[#DCE8DF] overflow-hidden relative" style="background: linear-gradient(135deg, #EAF3EC 0%, #F4F8F4 55%, #FFFFFF 100%);">
        <div class="max-w-3xl mx-auto text-center py-12 sm:py-16 lg:py-20 px-6 sm:px-10 space-y-6">
            <div class="inline-flex items-center gap-2 bg-white border border-[#CFE0D4] text-[#1B4332] px-4 py-1.5 rounded-full text-sm font-medium shadow-sm">
                <x-heroicon-o-building-library class="w-4 h-4 text-[#2D6A4F] shrink-0" />
                <span>Pelayanan Resmi Pemerintah Desa Badung</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-[48px] font-extrabold text-[#16241B] leading-[1.18]">
                Urus Administrasi Desa,<br>
                <span class="text-[#2D6A4F]">Lebih Mudah dari Rumah.</span>
            </h1>

            <p class="text-base sm:text-[17px] text-[#47584D] max-w-2xl mx-auto leading-relaxed">
                Ajukan surat keterangan resmi, sampaikan aspirasi lingkungan, dan pantau bantuan lumbung desa dengan langkah yang jelas tanpa perlu antre berulang di kantor desa.
            </p>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-3.5">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? url('/admin') : route('penduduk.dashboard') }}"
                       class="px-6 py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#143325] text-white text-base font-semibold inline-flex items-center gap-2.5 shadow-sm transition">
                        <span>Buka Dashboard Saya</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#143325] text-white text-base font-semibold inline-flex items-center gap-2.5 shadow-sm transition">
                        <span>Ajukan Surat Sekarang</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('registrasi') }}"
                       class="px-6 py-3.5 rounded-xl bg-white hover:bg-[#F3F7F4] border border-[#C5D6CA] text-[#1B4332] text-base font-semibold inline-flex items-center gap-2 transition">
                        <x-heroicon-o-user-plus class="w-5 h-5 text-[#2D6A4F]" />
                        <span>Daftar Akun Warga</span>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- 2. LAYANAN DESA (4 KARTU BERSIH) -->
    <section id="layanan" class="space-y-10 scroll-mt-24">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <p class="text-xs font-bold uppercase tracking-widest text-[#2D6A4F]">Layanan Kami</p>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#16241B]">
                Solusi Pelayanan Desa dalam Satu Portal
            </h2>
            <p class="text-base text-[#47584D]">
                Dirancang dengan tampilan yang tenang dan jelas agar mudah digunakan oleh seluruh kalangan usia.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Kartu 1 -->
            <div class="surface-card surface-card-hover p-6 sm:p-7 flex flex-col">
                <div class="w-12 h-12 rounded-full bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Permohonan Surat</h3>
                <p class="text-[15px] text-[#47584D] mt-2 leading-relaxed">
                    Tersedia {{ $totalJenisSurat }} jenis surat keterangan resmi yang dapat diajukan daring dan diunduh dalam format PDF.
                </p>
            </div>

            <!-- Kartu 2 -->
            <div class="surface-card surface-card-hover p-6 sm:p-7 flex flex-col">
                <div class="w-12 h-12 rounded-full bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.17 48.17 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Aspirasi &amp; Pengaduan</h3>
                <p class="text-[15px] text-[#47584D] mt-2 leading-relaxed">
                    Laporkan kondisi jalan, lampu penerangan, atau kebersihan lingkungan banjar langsung kepada petugas desa.
                </p>
            </div>

            <!-- Kartu 3 -->
            <div class="surface-card surface-card-hover p-6 sm:p-7 flex flex-col">
                <div class="w-12 h-12 rounded-full bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Lumbung Pangan Desa</h3>
                <p class="text-[15px] text-[#47584D] mt-2 leading-relaxed">
                    Periksa catatan penerimaan bantuan sosial dan penyaluran lumbung desa untuk keluarga secara terbuka.
                </p>
            </div>

            <!-- Kartu 4 -->
            <div class="surface-card surface-card-hover p-6 sm:p-7 flex flex-col">
                <div class="w-12 h-12 rounded-full bg-[#EAF3EC] text-[#1B4332] flex items-center justify-center mb-5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Pantau Status Berkas</h3>
                <p class="text-[15px] text-[#47584D] mt-2 leading-relaxed">
                    Ketahui perkembangan pengajuan surat maupun tanggapan resmi perangkat desa langsung dari akun Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- 3. PITA SOROTAN HIJAU TUA -->
    <section class="forest-banner text-white rounded-2xl py-9 px-6 sm:px-10 shadow-sm">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-4 lg:divide-x lg:divide-white/15 text-center">
            <div class="flex flex-col items-center justify-center px-2">
                <svg class="w-7 h-7 text-[#B7E4C7] mb-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                </svg>
                <p class="text-3xl font-extrabold font-heading">{{ $totalJenisSurat }}+</p>
                <p class="text-sm text-white/85 mt-1">Jenis Surat Resmi</p>
            </div>

            <div class="flex flex-col items-center justify-center px-2">
                <svg class="w-7 h-7 text-[#B7E4C7] mb-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <p class="text-3xl font-extrabold font-heading">24 Jam</p>
                <p class="text-sm text-white/85 mt-1">Pengajuan dari Rumah</p>
            </div>

            <div class="flex flex-col items-center justify-center px-2">
                <svg class="w-7 h-7 text-[#B7E4C7] mb-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                </svg>
                <p class="text-3xl font-extrabold font-heading">100%</p>
                <p class="text-sm text-white/85 mt-1">Status Jelas &amp; Terbuka</p>
            </div>

            <div class="flex flex-col items-center justify-center px-2">
                <svg class="w-7 h-7 text-[#B7E4C7] mb-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                <p class="text-3xl font-extrabold font-heading">PDF</p>
                <p class="text-sm text-white/85 mt-1">Siap Unduh &amp; Cetak</p>
            </div>
        </div>
    </section>

    <!-- 4. CARA KERJA (3 LANGKAH MUDAH) -->
    <section id="alur" class="space-y-10 scroll-mt-24">
        <div class="max-w-2xl space-y-2">
            <p class="text-xs font-bold uppercase tracking-widest text-[#2D6A4F]">Cara Kerja</p>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#16241B]">
                Tiga Langkah Mudah Mengurus Dokumen
            </h2>
            <p class="text-base text-[#47584D]">
                Panduan ringkas agar seluruh warga dapat menggunakan layanan mandiri tanpa kebingungan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="surface-card p-6 sm:p-7 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl bg-[#1B4332] text-white flex items-center justify-center">
                        <x-heroicon-o-identification class="w-5 h-5" />
                    </span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#EAF3EC] text-[#1B4332]">Langkah 1 &middot; Cukup Sekali</span>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Daftar &amp; Verifikasi NIK</h3>
                <p class="text-[15px] text-[#47584D] leading-relaxed">
                    Daftarkan 16 digit NIK dan Nomor KK sesuai KTP beserta foto KTP/KK untuk diverifikasi oleh petugas desa.
                </p>
            </div>

            <div class="surface-card p-6 sm:p-7 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl bg-[#1B4332] text-white flex items-center justify-center">
                        <x-heroicon-o-document-plus class="w-5 h-5" />
                    </span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#EAF3EC] text-[#1B4332]">Langkah 2 &middot; Formulir Ringkas</span>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Pilih Surat &amp; Isi Keperluan</h3>
                <p class="text-[15px] text-[#47584D] leading-relaxed">
                    Masuk ke akun Anda, pilih jenis surat yang dibutuhkan, lalu isi kolom keperluan yang tampil otomatis.
                </p>
            </div>

            <div class="surface-card p-6 sm:p-7 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 rounded-xl bg-[#1B4332] text-white flex items-center justify-center">
                        <x-heroicon-o-arrow-down-tray class="w-5 h-5" />
                    </span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#EAF3EC] text-[#1B4332]">Langkah 3 &middot; Siap Cetak</span>
                </div>
                <h3 class="text-lg font-bold text-[#16241B]">Unduh Surat PDF Resmi</h3>
                <p class="text-[15px] text-[#47584D] leading-relaxed">
                    Setelah disetujui perangkat desa, dokumen PDF resmi langsung tersedia untuk diunduh dari dashboard Anda.
                </p>
            </div>
        </div>

        <!-- Pita Ajakan Bawah -->
        <div class="bg-[#EDF4EE] border border-[#D6E5D9] rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <h3 class="text-xl font-bold text-[#16241B]">Siap menggunakan layanan mandiri Desa Badung?</h3>
                <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-[#3E5245] font-medium">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2D6A4F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Data KTP &amp; KK terlindungi
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2D6A4F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Tanpa biaya administrasi
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2D6A4F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Mudah diakses lewat HP &amp; komputer
                    </span>
                </div>
            </div>

            <div class="shrink-0">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? url('/admin') : route('penduduk.dashboard') }}"
                       class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#143325] text-white text-[15px] font-semibold inline-flex items-center justify-center gap-2 transition">
                        <span>Ke Dashboard Warga</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('registrasi') }}"
                       class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-[#1B4332] hover:bg-[#143325] text-white text-[15px] font-semibold inline-flex items-center justify-center gap-2 transition">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </section>

</div>
@endcomponent
