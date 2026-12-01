<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SI-MADE — Layanan Digital Desa Modern' }}</title>

    <!-- Modern Sans + Monospace Font Pairing: Plus Jakarta Sans + Inter + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            ink: '#0B1215',
                            limepunch: '#C8F963',
                            limepunchHover: '#B8EE4B',
                            skybrand: '#0A7CFF',
                            mist: '#F6F8FB',
                        },
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
            color: #0B1215;
            background-color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
        }
        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }
        /* Atmospheric Daylight Sky Canvas */
        .sky-atmosphere {
            background:
                radial-gradient(circle at 82% 14%, rgba(255, 255, 255, 0.72) 0%, rgba(255, 255, 255, 0) 38%),
                radial-gradient(circle at 16% 85%, rgba(186, 230, 253, 0.75) 0%, rgba(186, 230, 253, 0) 45%),
                linear-gradient(180deg, #0870E8 0%, #1E90FF 48%, #7CC4FA 84%, #DDF2FD 100%);
        }
        /* Soft Sky Double-Bezel Card Frame (Finexa Signature) */
        .sky-bezel {
            background: linear-gradient(180deg, rgba(186, 230, 253, 0.65) 0%, rgba(224, 242, 254, 0.35) 100%);
            border: 1px solid rgba(125, 211, 252, 0.55);
            padding: 7px;
            border-radius: 26px;
            box-shadow: 0 18px 45px -24px rgba(10, 124, 255, 0.18);
        }
        .sky-bezel-inner {
            background: #FFFFFF;
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col justify-between bg-[#FAFCFF] text-[#0B1215] selection:bg-[#C8F963] selection:text-[#0B1215]">

    <!-- FLOATING PILL NAVBAR -->
    <header class="sticky top-0 z-50 pt-4 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-6xl mx-auto pointer-events-auto">
            <nav class="bg-white/90 backdrop-blur-xl border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-3.5 sm:px-5 py-2.5 flex items-center justify-between gap-4">
                <!-- Brand Mark (Lime Badge + Crisp Wordmark) -->
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 group focus:outline-none pl-1">
                    <span class="w-8 h-8 rounded-xl bg-[#C8F963] border border-[#b3e84c] flex items-center justify-center text-[#0B1215] shadow-xs group-hover:rotate-6 transition duration-200">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                        </svg>
                    </span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-base font-extrabold tracking-tight text-[#0B1215]">SI-MADE</span>
                        <span class="hidden lg:inline-block text-[11px] font-medium text-slate-400">/ Desa Badung</span>
                    </div>
                </a>

                <!-- Center Links -->
                <div class="hidden md:flex items-center gap-1 text-xs font-semibold text-slate-600">
                    <a href="{{ route('beranda') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('beranda') ? 'bg-slate-100 text-[#0B1215]' : 'hover:text-[#0B1215] hover:bg-slate-50' }}">
                        Beranda
                    </a>
                    <a href="{{ route('beranda') }}#layanan"
                       class="px-3.5 py-1.5 rounded-full hover:text-[#0B1215] hover:bg-slate-50 transition">
                        Layanan Surat
                    </a>
                    <a href="{{ route('beranda') }}#alur"
                       class="px-3.5 py-1.5 rounded-full hover:text-[#0B1215] hover:bg-slate-50 transition">
                        Cara Kerja
                    </a>
                    @auth
                        @if(!auth()->user()->isAdmin())
                            <a href="{{ route('pengaduan.buat') }}"
                               class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('pengaduan.*') ? 'bg-slate-100 text-[#0B1215]' : 'hover:text-[#0B1215] hover:bg-slate-50' }}">
                                Aspirasi Warga
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Right Pill CTAs (Top-Right UCD Account & Logout Zone) -->
                <div class="flex items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-full text-xs font-semibold transition {{ request()->routeIs('login') ? 'bg-slate-100 text-[#0B1215]' : 'text-slate-700 hover:text-[#0B1215] hover:bg-slate-100/70' }}">
                            Masuk
                        </a>
                        <a href="{{ route('registrasi') }}"
                           class="px-4 py-2 rounded-full text-xs font-semibold bg-[#0B1215] hover:bg-slate-800 text-white transition inline-flex items-center gap-1.5 shadow-xs">
                            <span>Daftar Warga</span>
                            <svg class="w-3 h-3 text-[#C8F963]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                        </a>
                    @else
                        @if(auth()->user()->isAdmin())
                            <a href="/admin"
                               class="px-3.5 py-2 rounded-full text-xs font-semibold bg-[#0B1215] hover:bg-slate-800 text-white transition inline-flex items-center gap-1.5">
                                <span>Panel Admin</span>
                            </a>
                        @else
                            @if(!request()->routeIs('penduduk.dashboard'))
                                <a href="{{ route('penduduk.dashboard') }}"
                                   class="px-3.5 py-2 rounded-full text-xs font-semibold bg-[#F6F8FB] hover:bg-slate-200/70 text-[#0B1215] border border-slate-200/80 transition">
                                    Dashboard
                                </a>
                            @else
                                <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F6F8FB] border border-slate-200/80 text-xs font-semibold text-slate-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="max-w-[130px] truncate">{{ auth()->user()->name }}</span>
                                </span>
                            @endif
                        @endif

                        <!-- Tombol Keluar Akun di Pojok Kanan Atas (Konsisten, Kontras & Mudah Ditemukan) -->
                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun?');" class="inline">
                            @csrf
                            <button type="submit"
                                title="Keluar dari sesi akun saat ini"
                                class="px-4 py-2 rounded-full text-xs font-bold bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 transition duration-150 inline-flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                <svg class="w-3.5 h-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                <span>Keluar Akun</span>
                            </button>
                        </form>
                    @endguest
                </div>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow py-6 sm:py-8 px-4 sm:px-6">
        {{ $slot ?? '' }}
    </main>

    <!-- EDITORIAL MINIMAL FOOTER -->
    <footer class="border-t border-slate-200/70 bg-white py-8 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-lg bg-[#C8F963] border border-[#b3e84c] flex items-center justify-center text-[#0B1215]">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                </span>
                <span class="text-sm font-bold tracking-tight text-[#0B1215]">SI-MADE</span>
                <span class="text-xs text-slate-400">· Sistem Informasi Manajemen Desa Terpadu</span>
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-400 font-medium">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span>&copy; {{ date('Y') }} Pemerintah Desa Badung</span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
