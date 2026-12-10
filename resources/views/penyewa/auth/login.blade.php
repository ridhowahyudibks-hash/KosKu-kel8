<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penyewa - {{ config('app.name', 'Kos Griya Putri Berkat Yakin') }}</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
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
                        accent: '#38BDF8',
                        surface: '#FFFFFF',
                        bglight: '#F5F8FC',
                        textmain: '#172B4D',
                        textmuted: '#64748B',
                        lineborder: '#E2E8F0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-bglight text-textmain min-h-screen flex items-center justify-center p-0 lg:p-6">
    <div class="w-full max-w-5xl bg-surface sm:rounded-3xl shadow-2xl border border-lineborder overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[660px]">
        
        <!-- Left Banner: Visual & Benefits -->
        <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-br from-primary via-primary-dark to-slate-950 p-10 text-white flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-secondary/30 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-accent/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-secondary to-accent flex items-center justify-center text-white shadow-lg shadow-secondary/30">
                        <i class="fa-solid fa-house-chimney-user text-lg"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-black tracking-tight text-white">Griya<span class="text-accent">Putri</span></span>
                        <span class="text-[10px] font-bold text-slate-400 block -mt-1 tracking-wider uppercase">Portal Penghuni</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 my-auto py-8 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold bg-white/10 text-accent border border-white/15">
                    <i class="fa-solid fa-user-circle text-xs"></i>
                    <span>Portal Khusus Penyewa Kos</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-black leading-snug text-white">
                    Akses Mudah Tagihan, Kwitansi & Pemesanan
                </h2>

                <div class="space-y-3.5 text-xs text-slate-300">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-400 flex-shrink-0">
                            <i class="fa-solid fa-receipt text-xs"></i>
                        </div>
                        <span>Unduh kwitansi pembayaran resmi kapan pun</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-400 flex-shrink-0">
                            <i class="fa-solid fa-upload text-xs"></i>
                        </div>
                        <span>Konfirmasi bukti transfer sewa bulanan langsung</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-400 flex-shrink-0">
                            <i class="fa-solid fa-bell text-xs"></i>
                        </div>
                        <span>Notifikasi otomatis jatuh tempo dan status DP</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-4 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} Kos Griya Putri Berkat Yakin</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-lock text-emerald-400"></i> Akun Terproteksi</span>
            </div>
        </div>

        <!-- Right Column: Login Form & OAuth Buttons -->
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 flex flex-col justify-between">
            <div>
                <!-- Mobile Logo Header -->
                <div class="flex items-center justify-between lg:hidden mb-6">
                    <a href="{{ route('public.home') }}" class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white">
                            <i class="fa-solid fa-house-chimney-user text-base"></i>
                        </div>
                        <span class="text-xl font-black text-primary">Griya<span class="text-secondary">Putri</span></span>
                    </a>
                    <a href="{{ route('public.home') }}" class="text-xs text-textmuted hover:text-textmain font-semibold">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Beranda
                    </a>
                </div>

                <div class="mb-6">
                    <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                        Masuk Penyewa
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-textmain mt-2.5">Selamat Datang Kembali</h1>
                    <p class="text-xs sm:text-sm text-textmuted mt-1">Masuk menggunakan alamat email dan kata sandi akun penyewa Anda.</p>
                </div>

                <!-- Flash Alert Messages -->
                @if (session('error'))
                    <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm flex-shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-sm flex-shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm mt-0.5 flex-shrink-0"></i>
                        <div>
                            <span class="font-bold block">Kesalahan Autentikasi:</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <!-- Traditional Email & Password Form -->
                <form method="POST" action="{{ route('penyewa.login.post') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Email Penyewa</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-envelope text-xs"></i>
                            </span>
                            <input type="email" name="email" required autocomplete="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full pl-10 pr-4 py-3 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-bold text-textmain">Kata Sandi (Password)</label>
                            <a href="{{ route('penyewa.password.request') }}" class="text-xs font-bold text-secondary hover:underline">
                                Lupa Kata Sandi?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </span>
                            <input type="password" id="tenantPasswordInput" name="password" required placeholder="••••••••" class="w-full pl-10 pr-11 py-3 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            <button type="button" onclick="toggleTenantPassword()" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-textmain transition-colors">
                                <i id="tenantEyeIcon" class="fa-solid fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-secondary rounded border-slate-300 focus:ring-secondary">
                            <span class="text-xs text-textmuted select-none">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-4 bg-secondary hover:bg-secondary-dark active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-lg shadow-secondary/25 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-to-bracket text-xs"></i>
                            <span>Masuk ke Portal Penyewa</span>
                        </button>
                    </div>
                </form>

                <!-- Link to Register -->
                <div class="mt-8 pt-6 border-t border-lineborder text-center space-y-2">
                    <p class="text-xs text-textmuted">
                        Belum memiliki akun penghuni kos? 
                        <a href="{{ route('penyewa.register') }}" class="font-bold text-secondary hover:underline">
                            Daftar Akun Baru Sekarang
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer Link -->
            <div class="pt-6 text-center text-xs text-textmuted flex items-center justify-center gap-4">
                <a href="{{ route('public.home') }}" class="hover:text-textmain transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    Beranda Kos Griya Putri Berkat Yakin
                </a>
                <span>•</span>
                <a href="{{ route('login') }}" class="hover:text-textmain transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-user-shield text-[10px]"></i>
                    Login Pengelola
                </a>
            </div>
        </div>

    </div>

    <script>
        function toggleTenantPassword() {
            const input = document.getElementById('tenantPasswordInput');
            const icon = document.getElementById('tenantEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
