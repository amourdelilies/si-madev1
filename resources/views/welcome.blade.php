<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SI-MADE — Portal Layanan Desa Badung' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            ink: '#16241B',
                            forest: '#1B4332',
                            forestHover: '#143325',
                            leaf: '#2D6A4F',
                            sage: '#EAF3EC',
                            canvas: '#F8F9F6',
                        },
                        fontFamily: {
                            sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            heading: ['"Plus Jakarta Sans"', 'Poppins', 'ui-sans-serif', 'sans-serif'],
                            mono: ['Poppins', 'ui-sans-serif', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        html { font-size: 16px; scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            color: #16241B;
            background-color: #F8F9F6;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, .font-heading {
            font-family: 'Plus Jakarta Sans', 'Poppins', ui-sans-serif, sans-serif;
            letter-spacing: -0.015em;
        }
        input[type='text'], input[type='password'], input[type='email'],
        input[type='number'], input[type='date'], input[type='tel'],
        select, textarea {
            border: 1.5px solid #CBD7CE;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            background-color: #FFFFFF;
            color: #16241B;
            font-size: 0.95rem;
            line-height: 1.5;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2D6A4F !important;
            box-shadow: 0 0 0 4px rgba(45, 106, 79, 0.14) !important;
        }
        a:focus-visible, button:focus-visible {
            outline: 3px solid #2D6A4F;
            outline-offset: 2px;
        }
        .surface-card {
            background: #FFFFFF;
            border: 1px solid #E4ECE6;
            border-radius: 1.25rem;
            box-shadow: 0 8px 28px -12px rgba(22, 36, 27, 0.08);
        }
        .surface-card-hover {
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }
        .surface-card-hover:hover {
            transform: translateY(-2px);
            border-color: #B7D3C0;
            box-shadow: 0 16px 36px -14px rgba(22, 36, 27, 0.13);
        }
        .forest-banner {
            background: linear-gradient(135deg, #1B4332 0%, #245740 55%, #2D6A4F 100%);
        }
        .nav-link {
            padding-top: 0.375rem;
            padding-bottom: 0.375rem;
            border-bottom: 2.5px solid transparent;
            color: #47584D;
            font-weight: 500;
            transition: color 150ms ease, border-color 150ms ease;
        }
        .nav-link:hover {
            color: #1B4332;
        }
        .nav-link.is-active {
            border-bottom-color: #1B4332;
            color: #16241B;
            font-weight: 700;
        }
        .mobile-nav-link {
            display: block;
            padding: 0.625rem 0.75rem;
            border-radius: 0.75rem;
            font-size: 15px;
            font-weight: 500;
            color: #16241B;
        }
        .mobile-nav-link:hover {
            background-color: #EAF3EC;
        }
        .mobile-nav-link.is-active {
            background-color: #EAF3EC;
            color: #1B4332;
            font-weight: 700;
        }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col justify-between bg-[#F8F9F6] text-[#16241B] selection:bg-[#D8ECE0] selection:text-[#16241B]">

    <!-- NAVBAR BERSIH & MUDAH DIAKSES -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E4ECE6]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <nav class="h-[72px] flex items-center justify-between gap-4">
                <!-- Identitas Portal (Tanpa Ikon Panah) -->
                <a href="{{ route('beranda') }}" data-nav-top class="flex flex-col justify-center focus:outline-none">
                    <span class="text-xl font-extrabold text-[#1B4332] font-heading leading-none tracking-tight">SI-MADE</span>
                    <span class="text-xs font-medium text-[#526558] mt-1">Pemerintah Desa Badung</span>
                </a>

                <!-- Menu Tengah (Desktop) -->
                <div class="hidden md:flex items-center gap-7 text-[15px]">
                    <a href="{{ route('beranda') }}" data-nav-key="beranda"
                       class="nav-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('beranda') }}#layanan" data-nav-key="layanan"
                       class="nav-link">
                        Layanan Desa
                    </a>
                    <a href="{{ route('beranda') }}#alur" data-nav-key="alur"
                       class="nav-link">
                        Cara Kerja
                    </a>
                    @auth
                        @if(!auth()->user()->isAdmin())
                            <a href="{{ route('pengaduan.buat') }}" data-nav-key="pengaduan"
                               class="nav-link {{ request()->routeIs('pengaduan.*') ? 'is-active' : '' }}">
                                Aspirasi Warga
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Tombol Aksi Kanan -->
                <div class="hidden sm:flex items-center gap-2.5">
                    @guest
                        <a href="{{ route('login') }}"
                           class="px-4 py-2.5 rounded-xl text-[15px] font-semibold transition inline-flex items-center gap-2 {{ request()->routeIs('login') ? 'bg-[#EAF3EC] text-[#1B4332]' : 'text-[#2C3E32] hover:bg-[#F1F5F2]' }}">
                            <x-heroicon-o-arrow-right-end-on-rectangle class="w-4 h-4 shrink-0" />
                            <span>Masuk</span>
                        </a>
                        <a href="{{ route('registrasi') }}"
                           class="px-5 py-2.5 rounded-xl text-[15px] font-semibold bg-[#1B4332] hover:bg-[#143325] text-white transition shadow-sm inline-flex items-center gap-2">
                            <x-heroicon-o-user-plus class="w-4 h-4 shrink-0" />
                            <span>Daftar Warga</span>
                        </a>
                    @else
                        @if(auth()->user()->isAdmin())
                            <a href="/admin"
                               class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#1B4332] hover:bg-[#143325] text-white transition inline-flex items-center gap-2">
                                <x-heroicon-o-squares-2x2 class="w-4 h-4 shrink-0" />
                                <span>Panel Admin</span>
                            </a>
                        @else
                            @if(!request()->routeIs('penduduk.dashboard'))
                                <a href="{{ route('penduduk.dashboard') }}"
                                   class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#EAF3EC] hover:bg-[#DCEBDF] text-[#1B4332] transition inline-flex items-center gap-2">
                                    <x-heroicon-o-squares-2x2 class="w-4 h-4 shrink-0" />
                                    <span>Dashboard Saya</span>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#F2F6F3] border border-[#DCE6DE] text-sm font-semibold text-[#1B4332]">
                                    <x-heroicon-o-user-circle class="w-4 h-4 text-emerald-700 shrink-0" />
                                    <span class="max-w-[150px] truncate">{{ auth()->user()->name }}</span>
                                </span>
                            @endif
                        @endif

                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun?');" class="inline">
                            @csrf
                            <button type="submit"
                                title="Keluar dari sesi akun saat ini"
                                class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 transition inline-flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    @endguest
                </div>

                <!-- Tombol Menu Layar Kecil (HP) -->
                <button type="button" id="mobile-menu-btn"
                    class="sm:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-[#D8E2DA] text-[#16241B] hover:bg-[#F1F5F2] cursor-pointer"
                    aria-label="Buka menu navigasi" aria-expanded="false">
                    <svg id="mobile-icon-open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                    <svg id="mobile-icon-close" style="display: none;" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </nav>

            <!-- Dropdown Menu HP -->
            <div id="mobile-menu" style="display: none;" class="sm:hidden pb-4 pt-2 border-t border-[#E4ECE6] space-y-1.5">
                <a href="{{ route('beranda') }}" data-nav-key="beranda" class="mobile-nav-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ route('beranda') }}#layanan" data-nav-key="layanan" class="mobile-nav-link">Layanan Desa</a>
                <a href="{{ route('beranda') }}#alur" data-nav-key="alur" class="mobile-nav-link">Cara Kerja</a>
                @guest
                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                        <a href="{{ route('login') }}" class="py-2.5 px-4 rounded-xl border border-[#CBD7CE] text-center text-[15px] font-semibold text-[#16241B] bg-white">Masuk</a>
                        <a href="{{ route('registrasi') }}" class="py-2.5 px-4 rounded-xl bg-[#1B4332] text-center text-[15px] font-semibold text-white">Daftar Warga</a>
                    </div>
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="/admin" class="block py-2.5 px-4 rounded-xl bg-[#1B4332] text-center text-[15px] font-semibold text-white">Panel Admin</a>
                    @else
                        <a href="{{ route('penduduk.dashboard') }}" class="block px-3 py-2.5 rounded-xl text-[15px] font-semibold text-[#1B4332] bg-[#EAF3EC]">Dashboard Saya</a>
                        <a href="{{ route('pengaduan.buat') }}" data-nav-key="pengaduan" class="mobile-nav-link {{ request()->routeIs('pengaduan.*') ? 'is-active' : '' }}">Aspirasi Warga</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun?');" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[15px] font-semibold inline-flex items-center justify-center gap-2 cursor-pointer">
                            <x-heroicon-o-arrow-right-start-on-rectangle class="w-4 h-4 shrink-0" />
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow py-7 sm:py-10 px-4 sm:px-6">
        {{ $slot ?? '' }}
    </main>

    <!-- FOOTER BERSIH -->
    <footer class="border-t border-[#E4ECE6] bg-white py-8 mt-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="text-base font-extrabold text-[#1B4332] font-heading">SI-MADE</span>
                <span class="text-sm text-[#526558] ml-2">Sistem Informasi Manajemen Desa Terpadu</span>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm text-[#526558]">
                <span class="inline-flex items-center gap-1.5">
                    <x-heroicon-o-calendar-days class="w-4 h-4 text-[#2D6A4F]" />
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                </span>
                <span>&copy; {{ date('Y') }} Pemerintah Desa Badung</span>
            </div>
        </div>
    </footer>

    @livewireScripts
    <script>
        (function () {
            const isBeranda = @json(request()->routeIs('beranda'));
            const navLinks = document.querySelectorAll('[data-nav-key]');
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('mobile-icon-open');
            const iconClose = document.getElementById('mobile-icon-close');
            let lockUntil = 0;

            function closeMobileMenu() {
                if (!mobileMenu) return;
                mobileMenu.style.display = 'none';
                if (iconOpen) iconOpen.style.display = '';
                if (iconClose) iconClose.style.display = 'none';
                if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
            }

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const isHidden = mobileMenu.style.display === 'none';
                    mobileMenu.style.display = isHidden ? 'block' : 'none';
                    if (iconOpen) iconOpen.style.display = isHidden ? 'none' : '';
                    if (iconClose) iconClose.style.display = isHidden ? '' : 'none';
                    mobileBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                });
            }

            function setActive(key) {
                navLinks.forEach(function (el) {
                    el.classList.toggle('is-active', el.getAttribute('data-nav-key') === key);
                });
            }

            if (!isBeranda) return;

            function syncFromHash() {
                const h = window.location.hash;
                if (h === '#layanan') setActive('layanan');
                else if (h === '#alur') setActive('alur');
                else setActive('beranda');
            }

            syncFromHash();

            navLinks.forEach(function (el) {
                const key = el.getAttribute('data-nav-key');
                if (key !== 'beranda' && key !== 'layanan' && key !== 'alur') return;

                el.addEventListener('click', function (e) {
                    closeMobileMenu();
                    lockUntil = Date.now() + 850;
                    setActive(key);

                    if (key === 'beranda') {
                        e.preventDefault();
                        history.replaceState(null, '', window.location.pathname);
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            });

            document.querySelectorAll('[data-nav-top]').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    closeMobileMenu();
                    lockUntil = Date.now() + 850;
                    setActive('beranda');
                    history.replaceState(null, '', window.location.pathname);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });

            window.addEventListener('hashchange', function () {
                lockUntil = Date.now() + 850;
                syncFromHash();
            });

            window.addEventListener('scroll', function () {
                if (Date.now() < lockUntil) return;
                const layanan = document.getElementById('layanan');
                const alur = document.getElementById('alur');
                if (!layanan || !alur) return;

                const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 70;
                if (window.scrollY < 160) {
                    setActive('beranda');
                } else if (nearBottom || alur.getBoundingClientRect().top <= 200) {
                    setActive('alur');
                } else if (layanan.getBoundingClientRect().top <= 200) {
                    setActive('layanan');
                } else {
                    setActive('beranda');
                }
            }, { passive: true });
        })();
    </script>
</body>
</html>
