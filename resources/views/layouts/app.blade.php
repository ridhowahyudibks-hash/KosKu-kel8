<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Pengelola' }} - {{ config('app.name', 'Kos Griya Putri Berkat Yakin') }}</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(20, 43, 74, 0.05)',
                        'card': '0 10px 25px -4px rgba(20, 43, 74, 0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
        }
        html:not(.aos-ready) [data-aos] {
            opacity: 1 !important;
            transform: none !important;
        }
        @keyframes contentFadeIn {
            from { opacity: 0.85; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        main {
            scroll-behavior: smooth;
            animation: contentFadeIn 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        @media print {
            aside#sidebar, header, .no-print, #sidebarBackdrop { display: none !important; }
            main { padding: 0 !important; background: white !important; }
            body, .flex { overflow: visible !important; height: auto !important; }
        }
    </style>
</head>
<body class="bg-bglight text-textmain antialiased min-h-screen flex flex-col">
    <div class="flex h-screen overflow-hidden relative">

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-primary/60 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity duration-300" onclick="closeSidebarMobile()"></div>

        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-primary text-slate-300 flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:z-auto shadow-2xl lg:shadow-none border-r border-primary-light/30">
            <div>
                <!-- Brand Header -->
                <div class="h-20 flex items-center justify-between px-6 bg-primary-dark/80 border-b border-primary-light/40">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-secondary to-accent flex items-center justify-center text-white shadow-md shadow-secondary/30">
                            <i class="fa-solid fa-house-chimney-user text-base"></i>
                        </div>
                        <div>
                            <span class="text-xl font-black tracking-tight text-white flex items-center gap-1">
                                Griya<span class="text-accent">Putri</span>
                            </span>
                            <span class="text-[10px] font-bold text-slate-400 block -mt-1 tracking-wider uppercase">Panel Pengelola</span>
                        </div>
                    </a>
                    
                    <!-- Close button on mobile -->
                    <button type="button" onclick="closeSidebarMobile()" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-1.5 custom-scrollbar overflow-y-auto max-h-[calc(100vh-170px)]">
                    <div class="px-3 pt-2 pb-1 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Ringkasan</div>

                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Dashboard Utama</span>
                    </a>

                    <!-- Kamar (FR02) -->
                    <a href="{{ route('admin.kamar.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.kamar.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-solid fa-bed w-5 text-center text-sm {{ request()->routeIs('admin.kamar.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Data Kamar</span>
                    </a>

                    <!-- Penyewa (FR03) -->
                    <a href="{{ route('admin.penyewa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.penyewa.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-solid fa-users w-5 text-center text-sm {{ request()->routeIs('admin.penyewa.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Data Penghuni</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Transaksi & Booking</div>

                    <!-- Booking & DP (FR05) -->
                    @php
                        $pendingBookingCount = \App\Models\Booking::where('status_booking', 'Menunggu Verifikasi')->count();
                    @endphp
                    <a href="{{ route('admin.booking.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.booking.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-calendar-check w-5 text-center text-sm {{ request()->routeIs('admin.booking.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Booking & Uang Muka</span>
                        </div>
                        @if ($pendingBookingCount > 0)
                            <span class="bg-amber-400 text-slate-900 font-extrabold text-[10px] px-2 py-0.5 rounded-full animate-pulse shadow-sm">
                                {{ $pendingBookingCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Pembayaran (FR04) -->
                    <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.pembayaran.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-solid fa-money-bill-wave w-5 text-center text-sm {{ request()->routeIs('admin.pembayaran.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Pembayaran Sewa</span>
                    </a>

                    <!-- Transaksi Keuangan (FR07) -->
                    <a href="{{ route('admin.transaksi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.transaksi.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-solid fa-receipt w-5 text-center text-sm {{ request()->routeIs('admin.transaksi.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Laporan Keuangan</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Komunikasi & Sistem</div>

                    <!-- Notifikasi WhatsApp (FR06) -->
                    <a href="{{ route('admin.notifikasi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.notifikasi.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-brands fa-whatsapp w-5 text-center text-base text-emerald-400"></i>
                        <span>WhatsApp Gateway</span>
                    </a>

                    <!-- Pengaturan -->
                    <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-xs transition-all {{ request()->routeIs('admin.pengaturan.*') ? 'bg-secondary text-white shadow-md shadow-secondary/30' : 'hover:bg-primary-light text-slate-300 hover:text-white' }}">
                        <i class="fa-solid fa-gear w-5 text-center text-sm {{ request()->routeIs('admin.pengaturan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Pengaturan Sistem</span>
                    </a>
                </nav>
            </div>

            <!-- Profile & Public Web Footer Link -->
            <div class="p-4 bg-primary-dark/90 border-t border-primary-light/40 space-y-3">
                <a href="{{ route('public.home') }}" target="_blank" class="flex items-center justify-between w-full py-2 px-3 text-xs font-semibold text-slate-300 bg-primary-light/40 hover:bg-primary-light rounded-xl transition-colors border border-primary-light/50">
                    <span class="flex items-center gap-2">
                        <i class="fa-solid fa-globe text-accent"></i>
                        <span>Buka Web Publik</span>
                    </span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>

                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div class="w-8 h-8 rounded-full bg-secondary/20 text-accent border border-secondary/40 flex items-center justify-center font-bold text-xs flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] text-slate-400 truncate">Pengelola Properti</p>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari panel pengelola?');" title="Logout" class="p-1.5 text-slate-400 hover:text-rose-400 transition-colors">
                            <i class="fa-solid fa-right-from-bracket text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Body Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navbar -->
            <header class="h-16 bg-surface border-b border-lineborder flex items-center justify-between px-4 sm:px-6 z-20 shadow-sm">
                <div class="flex items-center gap-3">
                    <button type="button" id="toggleSidebar" onclick="toggleSidebarMobile()" class="p-2 text-textmuted hover:text-textmain rounded-xl lg:hidden hover:bg-bglight transition-colors">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div class="flex items-center gap-2">
                        <h1 class="text-base sm:text-lg font-black text-textmain">{{ $title ?? 'Dashboard' }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <span class="text-xs text-textmuted font-medium hidden sm:inline flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar text-secondary"></i> {{ tanggalIndo(now()->toDateString()) }}
                    </span>
                    
                    <div class="h-4 w-px bg-lineborder hidden sm:block"></div>

                    <!-- WhatsApp Gateway status shortcut -->
                    <a href="{{ route('admin.notifikasi.index') }}" title="WhatsApp Gateway" class="relative p-2 rounded-xl text-textmuted hover:text-emerald-600 hover:bg-emerald-50 transition-all">
                        <i class="fa-brands fa-whatsapp text-lg text-emerald-500"></i>
                    </a>

                    <!-- Profile quick dropdown/avatar -->
                    <div class="flex items-center gap-2.5 pl-2 border-l border-lineborder">
                        <div class="w-8 h-8 rounded-full bg-secondary text-white flex items-center justify-center font-bold text-xs shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="text-xs font-bold text-textmain hidden md:inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Dynamic Content Container -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 custom-scrollbar bg-bglight">
                @yield('content')
            </main>
        </div>

    </div>

    <script>
        // Mobile Sidebar Controls
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebarMobile() {
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                closeSidebarMobile();
            }
        }

        function closeSidebarMobile() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }

        // SweetAlert2 Flash Notification System
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ addslashes(session('success')) }}',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Perhatian!',
                text: '{{ addslashes(session('error')) }}',
                confirmButtonColor: '#2563EB',
                confirmButtonText: 'Tutup'
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Tidak Berhasil!',
                html: '<ul class="text-left text-xs text-rose-600 list-disc list-inside space-y-1">@foreach ($errors->all() as $error)<li>{{ addslashes($error) }}</li>@endforeach</ul>',
                confirmButtonColor: '#2563EB',
                confirmButtonText: 'Periksa Kembali'
            });
        @endif
    </script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof AOS !== 'undefined') {
                document.documentElement.classList.add('aos-ready');
                AOS.init({
                    duration: 500,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 10,
                });
            }
            document.querySelectorAll('[data-aos]').forEach((el) => el.classList.add('aos-animate'));
        });
    </script>

    @stack('scripts')
</body>
</html>
