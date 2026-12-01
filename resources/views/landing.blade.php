@component('welcome', ['title' => 'SI-MADE — Pelayanan Digital Desa Modern'])
<div class="max-w-6xl mx-auto space-y-20">

    <!-- 1. ATMOSPHERIC SKY HERO -->
    <section class="sky-atmosphere rounded-[32px] pt-12 sm:pt-16 px-5 sm:px-10 overflow-hidden relative border border-sky-300/60 shadow-[0_24px_60px_-20px_rgba(10,124,255,0.28)]">
        <!-- Subtle Daylight Cloud Glows -->
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[220px] bg-white/20 blur-3xl rounded-full pointer-events-none"></div>

        <div class="max-w-3xl mx-auto text-center relative z-10">
            <!-- Award / Civic Pill -->
            <div class="inline-flex items-center gap-2 bg-white text-[#0B1215] px-4 py-1.5 rounded-full text-xs font-bold shadow-sm mb-6">
                <span class="w-4 h-4 rounded-full bg-[#C8F963] flex items-center justify-center text-[10px]">✦</span>
                Transformasi Pelayanan Publik Desa Badung
            </div>

            <!-- Clean Geometric Sans Headline -->
            <h1 class="text-3xl sm:text-5xl md:text-[52px] font-extrabold text-white tracking-tight leading-[1.15]">
                Urus Administrasi <span class="text-[#C8F963]">Desa Lebih Cepat,</span><br class="hidden sm:block">
                Transparan dalam Satu Portal
            </h1>

            <p class="text-sm sm:text-base text-white/90 mt-5 max-w-xl mx-auto leading-relaxed font-normal">
                Ajukan surat keterangan resmi, laporkan aspirasi lingkungan, dan pantau penyaluran lumbung desa langsung dari rumah tanpa antre berulang.
            </p>

            <!-- Dual Pill CTAs -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? url('/admin') : route('penduduk.dashboard') }}"
                       class="px-6 py-3 rounded-full bg-[#C8F963] hover:bg-[#b8ee4b] text-[#0B1215] text-xs sm:text-sm font-bold shadow-md transition inline-flex items-center gap-2">
                        <span>Buka Dashboard Saya</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-full bg-[#C8F963] hover:bg-[#b8ee4b] text-[#0B1215] text-xs sm:text-sm font-bold shadow-md transition inline-flex items-center gap-2">
                        <span>Ajukan Surat Sekarang</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                    </a>
                    <a href="{{ route('registrasi') }}"
                       class="px-6 py-3 rounded-full bg-white hover:bg-slate-50 text-[#0B1215] text-xs sm:text-sm font-bold shadow-md transition inline-flex items-center gap-2">
                        <span>Registrasi Warga</span>
                        <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                    </a>
                @endauth
            </div>
        </div>

        <!-- FLOATING UI SHOWCASE TRIO (Anchored to Hero Bottom) -->
        <div class="mt-12 max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-5 items-end relative z-10">

            <!-- Left Floating Widget: Progres Verifikasi -->
            <div class="md:col-span-4 bg-white rounded-2xl p-5 shadow-xl border border-white/80 mb-5 hidden md:block">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold text-[#0B1215]">Tahapan Verifikasi</span>
                    <span class="text-[11px] font-mono text-slate-400">Otomatis</span>
                </div>
                <div class="space-y-3.5">
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-semibold text-slate-700 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md bg-[#C8F963] text-[#0B1215] flex items-center justify-center text-[10px] font-bold">✓</span>
                                Validasi KTP &amp; KK
                            </span>
                            <span class="font-mono font-semibold text-[#0B1215]">100%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#0A7CFF] rounded-full w-full"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-semibold text-slate-700 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md bg-sky-100 text-[#0A7CFF] flex items-center justify-center text-[10px] font-bold">✦</span>
                                TTE Kepala Desa
                            </span>
                            <span class="font-mono font-semibold text-[#0B1215]">Siap PDF</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#92E336] rounded-full w-4/5"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Device Mockup: Portal Warga -->
            <div class="md:col-span-4 bg-[#0B1215] rounded-t-[32px] p-2.5 pb-0 shadow-2xl mx-auto w-full max-w-[310px]">
                <div class="bg-gradient-to-b from-[#0A7CFF] to-[#EFF8FF] rounded-t-[24px] p-5 text-white">
                    <div class="w-16 h-1 bg-black/30 rounded-full mx-auto mb-4"></div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-[10px] text-sky-100">Portal Mandiri Warga</p>
                            <p class="text-xs font-bold">Desa Badung, Bali</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-[#C8F963] text-[#0B1215] text-[10px] font-bold">Aktif</span>
                    </div>

                    <div class="my-3">
                        <p class="text-[11px] text-sky-100">Layanan Tersedia</p>
                        <p class="text-3xl font-extrabold tracking-tight font-mono">{{ $totalJenisSurat }} Surat</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mt-4">
                        <a href="{{ route('login') }}" class="bg-white text-[#0B1215] rounded-full py-2 px-3 text-[11px] font-bold text-center shadow-xs">
                            + Buat Surat
                        </a>
                        <a href="{{ route('registrasi') }}" class="bg-white/90 text-[#0B1215] rounded-full py-2 px-3 text-[11px] font-bold text-center shadow-xs">
                            ↗ Daftar NIK
                        </a>
                    </div>

                    <div class="mt-4 bg-white rounded-2xl p-3 text-[#0B1215] shadow-sm">
                        <div class="flex items-center justify-between text-[11px] font-bold mb-2">
                            <span>Dokumen Populer</span>
                            <span class="text-[#0A7CFF]">Instan</span>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2 py-0.5 bg-slate-100 rounded-md text-[10px] font-semibold">SKU Usaha</span>
                            <span class="px-2 py-0.5 bg-slate-100 rounded-md text-[10px] font-semibold">SKTM</span>
                            <span class="px-2 py-0.5 bg-slate-100 rounded-md text-[10px] font-semibold">Domisili</span>
                            <span class="px-2 py-0.5 bg-slate-100 rounded-md text-[10px] font-semibold">SKCK</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Floating Widget: Riwayat Real-Time -->
            <div class="md:col-span-4 bg-white rounded-2xl p-5 shadow-xl border border-white/80 mb-5 hidden md:block">
                <div class="flex items-center justify-between mb-3.5">
                    <span class="text-xs font-bold text-[#0B1215]">Status Layanan Terkini</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
                <div class="space-y-2.5 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="font-semibold text-slate-700">Surat Ket. Usaha</span>
                        <span class="font-mono text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Terbit PDF</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="font-semibold text-slate-700">Pengantar SKCK</span>
                        <span class="font-mono text-[11px] px-2 py-0.5 rounded-full bg-sky-50 text-[#0A7CFF] font-semibold">Diverifikasi</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="font-semibold text-slate-700">Lumbung Pangan</span>
                        <span class="font-mono text-[11px] px-2 py-0.5 rounded-full bg-[#C8F963]/50 text-[#0B1215] font-semibold">Tersalurkan</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. EDITORIAL TWO-TONE STATEMENT + BENTO GRID -->
    <section id="layanan" class="space-y-10 pt-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-400 font-medium">
            <span>/ Tentang SI-MADE /</span>
            <span>✦ Pelayanan Administrasi &amp; Sosial Desa Terintegrasi</span>
        </div>

        <p class="text-2xl sm:text-3xl md:text-[34px] font-semibold leading-[1.32] tracking-tight text-[#0B1215]">
            SI-MADE
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-[#C8F963] align-middle mx-1">
                <svg class="w-4 h-4 text-[#0B1215]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
            </span>
            adalah portal layanan mandiri desa yang mempermudah warga mengurus surat resmi, menyampaikan aspirasi, dan memantau bantuan sosial.
            <span class="text-slate-400 font-normal">
                Dari pengajuan SKU hingga pelaporan fasilitas banjar, seluruh berkas diproses transparan secara digital dan dapat diunduh langsung dari rumah.
            </span>
        </p>

        <!-- 3-Column Bento Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Bento 1: Sky Accent -->
            <div class="sky-atmosphere rounded-3xl p-7 text-white flex flex-col justify-between min-h-[240px] border border-sky-200">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur-xs text-xs font-semibold">Administrasi</span>
                    <span class="w-8 h-8 rounded-full bg-white text-[#0B1215] flex items-center justify-center text-xs font-bold">↗</span>
                </div>
                <div class="mt-8 bg-white text-[#0B1215] rounded-2xl p-4 shadow-sm">
                    <p class="text-3xl font-extrabold font-mono tracking-tight">{{ $totalJenisSurat }}+</p>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Jenis surat keterangan desa siap diajukan daring dengan arsip PDF resmi.</p>
                </div>
            </div>

            <!-- Bento 2: Neutral Mist -->
            <div class="bg-[#F6F8FB] rounded-3xl p-7 border border-slate-200/70 flex flex-col justify-between min-h-[240px]">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Transparansi Layanan</p>
                    <p class="text-4xl font-extrabold font-mono tracking-tight text-[#0B1215] mt-1">100%</p>
                </div>
                <div class="space-y-3 mt-6">
                    <div class="flex -space-x-2">
                        <span class="w-8 h-8 rounded-full bg-sky-100 border-2 border-white text-[#0A7CFF] text-xs font-bold flex items-center justify-center">WS</span>
                        <span class="w-8 h-8 rounded-full bg-[#C8F963] border-2 border-white text-[#0B1215] text-xs font-bold flex items-center justify-center">KA</span>
                        <span class="w-8 h-8 rounded-full bg-slate-900 border-2 border-white text-white text-xs font-bold flex items-center justify-center">MP</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Status berkas, alasan revisi, hingga <span class="font-semibold text-[#0B1215]">tanggapan resmi perangkat desa</span> tercatat jelas di akun masing-masing warga.
                    </p>
                </div>
            </div>

            <!-- Bento 3: Lumbung & Pengaduan -->
            <div class="bg-[#F6F8FB] rounded-3xl p-7 border border-slate-200/70 flex flex-col justify-between min-h-[240px] relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-base font-bold text-[#0B1215]">Aspirasi &amp; Lumbung</span>
                    <a href="{{ route('login') }}" class="w-8 h-8 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-[#0B1215] hover:bg-[#C8F963] transition">
                        ↗
                    </a>
                </div>
                <div class="mt-8">
                    <span class="inline-block px-2.5 py-1 rounded-full bg-[#0B1215] text-[#C8F963] text-[11px] font-mono font-semibold mb-2">24/7 Daring</span>
                    <p class="text-2xl font-extrabold text-[#0B1215] tracking-tight">Lapor &amp; Pantau</p>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Sampaikan pengaduan infrastruktur, kebersihan, atau pantau penyaluran bantuan lumbung pangan keluarga.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. THREE SIMPLE STEPS WITH DOUBLE-BEZEL SKY FRAMES -->
    <section id="alur" class="space-y-8 pt-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs text-slate-400 font-medium block mb-2">/ Cara Kerja /</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-[#0B1215]">
                    Tiga Langkah Mudah <span class="text-[#0A7CFF]">Layanan Mandiri</span>
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md leading-relaxed">
                Dirancang sesederhana mungkin agar seluruh warga desa dapat mengurus dokumen kependudukan tanpa kebingungan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Step 1 -->
            <div class="space-y-4">
                <div class="sky-bezel">
                    <div class="sky-bezel-inner p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-400">Langkah 01</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#C8F963] text-[#0B1215] text-[10px] font-bold">Sekali Daftar</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#F6F8FB] border border-slate-200/70 space-y-2">
                            <p class="text-[11px] text-slate-400 font-medium">Identitas Kependudukan</p>
                            <p class="font-mono text-sm font-bold text-[#0B1215] tracking-wider">510202 •••••• 0001</p>
                            <div class="flex gap-1.5 pt-1">
                                <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-semibold text-slate-600">Foto KTP</span>
                                <span class="px-2 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-semibold text-slate-600">Foto KK</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-1">
                    <h3 class="text-base font-bold text-[#0B1215]">Registrasi &amp; Verifikasi NIK</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Daftarkan 16 digit NIK &amp; Nomor KK beserta unggahan KTP/KK untuk diverifikasi perangkat desa.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="space-y-4">
                <div class="sky-bezel">
                    <div class="sky-bezel-inner p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-400">Langkah 02</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-[#0A7CFF] text-[10px] font-bold">Formulir Pintar</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#F6F8FB] border border-slate-200/70 space-y-2">
                            <div class="flex items-center justify-between text-xs font-semibold text-[#0B1215]">
                                <span>Surat Keterangan Usaha</span>
                                <span class="text-[#0A7CFF]">✓</span>
                            </div>
                            <div class="h-1.5 w-full bg-white rounded-full overflow-hidden border border-slate-200/60">
                                <div class="h-full w-2/3 bg-[#0A7CFF] rounded-full"></div>
                            </div>
                            <p class="text-[10px] text-slate-400">Kolom persyaratan menyesuaikan jenis surat otomatis</p>
                        </div>
                    </div>
                </div>
                <div class="px-1">
                    <h3 class="text-base font-bold text-[#0B1215]">Pilih Jenis Surat &amp; Keperluan</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pilih satu dari {{ $totalJenisSurat }} layanan surat resmi, isi kolom yang relevan, lalu kirim dari rumah.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="space-y-4">
                <div class="sky-bezel">
                    <div class="sky-bezel-inner p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-400">Langkah 03</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">Siap Cetak</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#F6F8FB] border border-slate-200/70 space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">470/001/SKU/XII/{{ date('Y') }}</span>
                                <span class="text-[10px] font-bold text-emerald-700">Disetujui</span>
                            </div>
                            <div class="w-full py-1.5 rounded-full bg-[#0B1215] text-white text-[11px] font-semibold text-center">
                                Unduh Dokumen PDF ↗
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-1">
                    <h3 class="text-base font-bold text-[#0B1215]">Unduh Dokumen PDF Resmi</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Begitu disetujui admin desa, dokumen PDF ber-TTE langsung siap diunduh di dashboard Anda.</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endcomponent
