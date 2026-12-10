<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Hunian Modern' }} - {{ config('app.name', 'Kos Griya Putri Berkat Yakin') }}</title>
    <meta name="description" content="Kos Griya Putri Berkat Yakin - Solusi manajemen dan pemesanan rumah kos modern, terverifikasi, aman, dan nyaman.">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

    <!-- Tailwind CSS with Custom Brand Theme -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#142B4A',
                        'primary-dark': '#0d1d33',
                        'primary-light': '#1e3e6b',
                        secondary: '#2563EB',
                        'secondary-dark': '#1d4ed8',
                        'secondary-light': '#3b82f6',
                        accent: '#38BDF8',
                        surface: '#FFFFFF',
                        bglight: '#F5F8FC',
                        textmain: '#172B4D',
                        textmuted: '#64748B',
                        lineborder: '#E2E8F0',
                    },
                    fontFamily: {
                        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(20, 43, 74, 0.06)',
                        'card': '0 10px 30px -4px rgba(20, 43, 74, 0.08)',
                        'glow': '0 0 25px rgba(37, 99, 235, 0.25)',
                    }
                }
            }
        }
        // Navbar scroll shadow & Scroll-to-Top visibility
        const mainNavbar = document.getElementById('mainNavbar');
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 30) {
                mainNavbar?.classList.add('shadow-lg');
                scrollTopBtn?.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
            } else {
                mainNavbar?.classList.remove('shadow-lg');
                scrollTopBtn?.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
            }
        }, { passive: true });
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F8FC;
            color: #172B4D;
            overflow-x: clip;
        }
        html:not(.aos-ready) [data-aos] {
            opacity: 1 !important;
            transform: none !important;
        }
        @keyframes pageEnter {
            from {
                opacity: 0.85;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        main {
            animation: pageEnter 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes slowKenBurns {
            0% { transform: scale(1); }
            100% { transform: scale(1.08); }
        }
        .animate-ken-burns {
            animation: slowKenBurns 22s ease-in-out infinite alternate;
        }
        .hero-pattern {
            background-color: #142B4A;
            background-image: radial-gradient(rgba(56, 189, 248, 0.12) 1.5px, transparent 1.5px), radial-gradient(rgba(37, 99, 235, 0.1) 1.5px, transparent 1.5px);
            background-size: 32px 32px;
            background-position: 0 0, 16px 16px;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-bglight text-textmain antialiased min-h-screen flex flex-col justify-between selection:bg-secondary selection:text-white">

    <!-- Top Announcement Bar -->
    <div class="bg-primary-dark text-slate-300 text-[11px] sm:text-xs py-2 px-4 border-b border-primary-light/40">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-accent/20 text-accent border border-accent/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse mr-1"></span> Resmi
                </span>
                <span class="hidden sm:inline">Kos Griya Putri Berkat Yakin — Hunian Nyaman, Aman & Strategis Khusus Putri</span>
                <span class="sm:hidden">Kos Griya Putri Berkat Yakin</span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <a href="{{ route('public.cek_booking') }}" class="hover:text-accent font-medium transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                    <span>Cek Booking</span>
                </a>
                <span class="text-slate-600">|</span>
                <a href="#kontak" class="hover:text-accent font-medium transition-colors">Bantuan 24/7</a>
            </div>
        </div>
    </div>

    <!-- Main Header Navbar -->
    <header class="sticky top-0 z-40 bg-surface/90 backdrop-blur-xl border-b border-lineborder shadow-sm transition-all duration-300" id="mainNavbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white shadow-md shadow-secondary/25 group-hover:scale-105 transition-all duration-300">
                    <i class="fa-solid fa-house-chimney-user text-lg text-accent"></i>
                </div>
                <div>
                    <div class="flex items-center">
                        <span class="text-xl sm:text-2xl font-black tracking-tight text-primary whitespace-nowrap">
                            Griya<span class="text-secondary">Putri</span>
                        </span>
                    </div>
                    <span class="text-[10px] font-bold text-textmuted block -mt-1 tracking-wider uppercase whitespace-nowrap">Berkat Yakin</span>
                </div>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden lg:flex items-center gap-5 xl:gap-7 text-sm font-semibold text-textmuted whitespace-nowrap">
                <a href="{{ route('public.home') }}#beranda" class="hover:text-secondary transition-colors py-1">Beranda</a>
                <a href="{{ route('public.home') }}#kamar" class="hover:text-secondary transition-colors py-1">Katalog Kamar</a>
                <a href="{{ route('public.home') }}#fasilitas" class="hover:text-secondary transition-colors py-1">Fasilitas</a>
                <a href="{{ route('public.home') }}#keunggulan" class="hover:text-secondary transition-colors py-1">Keunggulan</a>
                <a href="{{ route('public.home') }}#cara-booking" class="hover:text-secondary transition-colors py-1">Cara Pesan</a>
                <a href="{{ route('public.home') }}#faq" class="hover:text-secondary transition-colors py-1">FAQ</a>
            </nav>

            <!-- Actions Buttons -->
            <div class="hidden sm:flex items-center gap-2.5 whitespace-nowrap">
                @if (Auth::guard('web')->check())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-primary hover:bg-primary-light rounded-xl shadow-md transition-all">
                        <i class="fa-solid fa-gauge-high text-accent"></i>
                        <span>Panel Pengelola</span>
                    </a>
                @elseif (Auth::guard('penyewa')->check())
                    @php $pUser = Auth::guard('penyewa')->user(); @endphp
                    <a href="{{ route('penyewa.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-secondary hover:bg-secondary-dark rounded-xl shadow-md transition-all">
                        <i class="fa-solid fa-user-circle"></i>
                        <span>Portal Penyewa ({{ \Illuminate\Support\Str::limit($pUser->nama_penyewa, 12) }})</span>
                    </a>
                @else
                    <a href="{{ route('penyewa.login') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold text-secondary bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-xl transition-all">
                        <i class="fa-solid fa-user"></i>
                        <span>Login Penyewa</span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold text-white bg-primary hover:bg-primary-light rounded-xl shadow-sm transition-all">
                        <i class="fa-solid fa-lock"></i>
                        <span>Login Pengelola</span>
                    </a>
                @endif
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="flex items-center gap-2 lg:hidden">
                <button type="button" id="mobileMenuBtn" class="p-2.5 rounded-xl bg-bglight border border-lineborder text-textmain hover:bg-slate-200 transition-colors">
                    <i class="fa-solid fa-bars text-lg" id="menuIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileDrawer" class="hidden lg:hidden border-t border-lineborder bg-surface px-4 py-5 space-y-4 shadow-xl">
            <nav class="flex flex-col space-y-2 text-sm font-semibold text-textmain">
                <a href="{{ route('public.home') }}#beranda" class="px-3 py-2 rounded-xl hover:bg-bglight hover:text-secondary transition-colors">Beranda</a>
                <a href="{{ route('public.home') }}#kamar" class="px-3 py-2 rounded-xl hover:bg-bglight hover:text-secondary transition-colors">Katalog Kamar</a>
                <a href="{{ route('public.home') }}#fasilitas" class="px-3 py-2 rounded-xl hover:bg-bglight hover:text-secondary transition-colors">Fasilitas Kos</a>
                <a href="{{ route('public.home') }}#keunggulan" class="px-3 py-2 rounded-xl hover:bg-bglight hover:text-secondary transition-colors">Keunggulan Layanan</a>
                <a href="{{ route('public.home') }}#cara-booking" class="px-3 py-2 rounded-xl hover:bg-bglight hover:text-secondary transition-colors">Panduan Booking</a>
                <a href="{{ route('public.home') }}#faq" class="px-3 py-2 rounded-xl hover:bg-bglight hover:text-secondary transition-colors">Pertanyaan (FAQ)</a>
                <a href="{{ route('public.cek_booking') }}" class="px-3 py-2 rounded-xl bg-blue-50 text-secondary font-bold flex items-center justify-between">
                    <span>Lacak Permohonan Booking</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </nav>

            <div class="pt-3 border-t border-lineborder flex flex-col gap-2">
                @if (Auth::guard('web')->check())
                    <a href="{{ route('admin.dashboard') }}" class="w-full text-center py-2.5 px-4 text-xs font-bold text-white bg-primary rounded-xl shadow">
                        Buka Panel Pengelola
                    </a>
                @elseif (Auth::guard('penyewa')->check())
                    <a href="{{ route('penyewa.dashboard') }}" class="w-full text-center py-2.5 px-4 text-xs font-bold text-white bg-secondary rounded-xl shadow">
                        Buka Dashboard Penyewa
                    </a>
                @else
                    <a href="{{ route('penyewa.login') }}" class="w-full text-center py-2.5 px-4 text-xs font-bold text-secondary bg-blue-50 border border-blue-200 rounded-xl">
                        Masuk Portal Penyewa
                    </a>
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 px-4 text-xs font-bold text-white bg-primary rounded-xl shadow">
                        Masuk Panel Pengelola Kos
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Dynamic Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Section -->
    <footer id="kontak" class="bg-primary text-slate-300 pt-16 pb-10 border-t border-primary-light/40 relative overflow-hidden">
        <!-- Background decorative wave -->
        <div class="absolute inset-0 opacity-5 pointer-events-none">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <path fill="#ffffff" fill-opacity="1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,218.7C672,235,768,245,864,229.3C960,213,1056,171,1152,160C1248,149,1344,171,1392,181.3L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-700/60">
                
                <!-- Col 1: Brand Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-secondary to-accent flex items-center justify-center text-primary font-bold shadow-lg shadow-secondary/30">
                            <i class="fa-solid fa-house-chimney-user text-lg text-white"></i>
                        </div>
                        <span class="text-2xl font-black text-white tracking-tight">Griya<span class="text-accent">Putri</span> <span class="text-base font-bold text-slate-300">Berkat Yakin</span></span>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed max-w-sm">
                        Kos Griya Putri Berkat Yakin — Hunian eksklusif khusus putri dengan kamar bersih, fasilitas lengkap, pemesanan online cepat, kwitansi digital resmi, dan notifikasi WhatsApp otomatis.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-slate-200 border border-white/10">
                            <i class="fa-solid fa-shield-halved text-accent text-xs"></i> Terenkripsi & Aman
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <i class="fa-brands fa-whatsapp text-xs"></i> Notifikasi Otomatis
                        </span>
                    </div>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded bg-secondary"></span> Navigasi
                    </h4>
                    <ul class="text-xs space-y-2.5 text-slate-300">
                        <li><a href="{{ route('public.home') }}#kamar" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i> Katalog Kamar</a></li>
                        <li><a href="{{ route('public.home') }}#fasilitas" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i> Fasilitas Hunian</a></li>
                        <li><a href="{{ route('public.home') }}#cara-booking" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i> Alur Pemesanan</a></li>
                        <li><a href="{{ route('public.cek_booking') }}" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i> Lacak Status DP</a></li>
                        <li><a href="{{ route('public.home') }}#faq" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i> Pertanyaan Umum</a></li>
                    </ul>
                </div>

                <!-- Col 3: Portal Akun -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded bg-accent"></span> Akses Akun
                    </h4>
                    <ul class="text-xs space-y-2.5 text-slate-300">
                        <li><a href="{{ route('penyewa.login') }}" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-user text-secondary"></i> Login Penghuni</a></li>
                        <li><a href="{{ route('penyewa.register') }}" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-user-plus text-secondary"></i> Daftar Akun Baru</a></li>
                        <li><a href="{{ route('penyewa.password.request') }}" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-key text-sky-400"></i> Lupa Kata Sandi</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-accent transition-colors flex items-center gap-1.5"><i class="fa-solid fa-user-shield text-accent"></i> Login Pengelola Kos</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Lokasi -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded bg-emerald-400"></span> Hubungi Kami
                    </h4>
                    <div class="space-y-3 text-xs text-slate-300">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot mt-1 text-accent flex-shrink-0"></i>
                            <span>{{ \App\Models\Pengaturan::getVal('alamat_kos', 'Jl. Utama Bengkalis No. 45, Riau') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-brands fa-whatsapp text-emerald-400 text-sm flex-shrink-0"></i>
                            <span>{{ \App\Models\Pengaturan::getVal('no_wa_admin', '0812-3456-7890') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-building-columns text-accent text-xs flex-shrink-0"></i>
                            <span class="truncate">{{ \App\Models\Pengaturan::getVal('no_rekening', 'BCA 1234567890') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Badges -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <p>&copy; {{ date('Y') }} {{ \App\Models\Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin') }}. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4 text-xs">
                    <span class="text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-house-circle-check text-accent"></i> Hunian Eksklusif Khusus Putri
                    </span>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('public.home') }}" class="hover:text-white transition-colors">Privasi</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('public.home') }}" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button type="button" id="scrollTopBtn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="fixed bottom-6 left-6 z-40 w-11 h-11 rounded-full bg-primary/90 hover:bg-secondary text-white shadow-xl border border-white/20 backdrop-blur-md flex items-center justify-center opacity-0 pointer-events-none translate-y-3 transition-all duration-300" title="Kembali ke Atas">
        <i class="fa-solid fa-arrow-up text-sm"></i>
    </button>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        // Initialize AOS (Animate On Scroll) safely with IntersectionObserver fallback
        function initKosAOS() {
            if (typeof AOS !== 'undefined') {
                document.documentElement.classList.add('aos-ready');
                AOS.init({
                    duration: 600,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 10,
                });
                AOS.refresh();
            }
            // Pastikan elemen di viewport selalu muncul (anti blank-white)
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('aos-animate');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05 });
                document.querySelectorAll('[data-aos]').forEach((el) => observer.observe(el));
            } else {
                document.querySelectorAll('[data-aos]').forEach((el) => el.classList.add('aos-animate'));
            }
        }
        document.addEventListener('DOMContentLoaded', initKosAOS);
        window.addEventListener('load', initKosAOS);
        window.addEventListener('hashchange', () => {
            if (typeof AOS !== 'undefined') setTimeout(() => AOS.refresh(), 150);
        });

        // Toggle mobile drawer menu
        const menuBtn = document.getElementById('mobileMenuBtn');
        const drawer = document.getElementById('mobileDrawer');
        const menuIcon = document.getElementById('menuIcon');

        if (menuBtn && drawer) {
            menuBtn.addEventListener('click', () => {
                drawer.classList.toggle('hidden');
                if (drawer.classList.contains('hidden')) {
                    menuIcon.classList.replace('fa-xmark', 'fa-bars');
                } else {
                    menuIcon.classList.replace('fa-bars', 'fa-xmark');
                }
            });
        }

        // Smooth scroll untuk link anchor & tutup mobile drawer otomatis
        document.querySelectorAll('a[href*="#"]').forEach((anchor) => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href) return;
                const hashIndex = href.indexOf('#');
                if (hashIndex === -1) return;

                const targetPath = href.substring(0, hashIndex);
                const currentFull = window.location.origin + window.location.pathname;
                if (targetPath === '' || targetPath === window.location.pathname || targetPath === currentFull || targetPath === currentFull.replace(/\/$/, '')) {
                    const targetId = href.substring(hashIndex + 1);
                    const targetEl = document.getElementById(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        if (drawer && !drawer.classList.contains('hidden')) {
                            drawer.classList.add('hidden');
                            menuIcon?.classList.replace('fa-xmark', 'fa-bars');
                        }
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        history.replaceState(null, '', '#' + targetId);
                        if (typeof AOS !== 'undefined') setTimeout(() => AOS.refresh(), 300);
                    }
                }
            });
        });
        // Navbar scroll shadow & Scroll-to-Top visibility
        const mainNavbar = document.getElementById('mainNavbar');
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 30) {
                mainNavbar?.classList.add('shadow-lg');
                scrollTopBtn?.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
            } else {
                mainNavbar?.classList.remove('shadow-lg');
                scrollTopBtn?.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
            }
        }, { passive: true });
    </script>

    @stack('scripts')
</body>
</html>
