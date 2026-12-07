<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Penyewa - {{ config('app.name', 'KosKu') }}</title>
    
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
<body class="bg-bglight text-textmain min-h-screen flex items-center justify-center p-0 lg:p-6 py-6 sm:py-10">
    <div class="w-full max-w-5xl bg-surface sm:rounded-3xl shadow-2xl border border-lineborder overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[720px]">
        
        <!-- Left Banner: Visual & Registration Perks -->
        <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-br from-primary via-primary-dark to-slate-950 p-10 text-white flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-secondary/30 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-accent/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-secondary to-accent flex items-center justify-center text-white shadow-lg shadow-secondary/30">
                        <i class="fa-solid fa-house-chimney-user text-lg"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-black tracking-tight text-white">Kos<span class="text-accent">Ku</span></span>
                        <span class="text-[10px] font-bold text-slate-400 block -mt-1 tracking-wider uppercase">Registrasi Akun</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 my-auto py-8 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold bg-white/10 text-accent border border-white/15">
                    <i class="fa-solid fa-sparkles text-xs"></i>
                    <span>Daftar Akun Penghuni Mudah</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-black leading-snug text-white">
                    Mulai Pengalaman Tinggal Nyaman di KosKu
                </h2>

                <div class="space-y-3.5 text-xs text-slate-300">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-accent flex-shrink-0">
                            <i class="fa-solid fa-bolt text-xs"></i>
                        </div>
                        <span>Proses booking cepat langsung terikat ke akun Anda</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-accent flex-shrink-0">
                            <i class="fa-solid fa-receipt text-xs"></i>
                        </div>
                        <span>Arsip kwitansi sewa digital tersimpan aman</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-accent flex-shrink-0">
                            <i class="fa-solid fa-headset text-xs"></i>
                        </div>
                        <span>Layanan bantuan responsif via pengelola kos</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-4 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} KosKu Residence</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-accent"></i> Data Terjamin</span>
            </div>
        </div>

        <!-- Right Column: Registration Form & Social OAuth -->
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 flex flex-col justify-between">
            <div>
                <!-- Mobile Logo Header -->
                <div class="flex items-center justify-between lg:hidden mb-6">
                    <a href="{{ route('public.home') }}" class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white">
                            <i class="fa-solid fa-house-chimney-user text-base"></i>
                        </div>
                        <span class="text-xl font-black text-primary">Kos<span class="text-secondary">Ku</span></span>
                    </a>
                    <a href="{{ route('public.home') }}" class="text-xs text-textmuted hover:text-textmain font-semibold">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Beranda
                    </a>
                </div>

                <div class="mb-6">
                    <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                        Registrasi Penyewa
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-textmain mt-2.5">Buat Akun Penghuni</h1>
                    <p class="text-xs sm:text-sm text-textmuted mt-1">Lengkapi identitas Anda untuk memesan kamar dan memantau status sewa.</p>
                </div>

                <!-- Validation Error Summary -->
                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm"></i>
                            <span>Mohon periksa data berikut:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-600 pl-1 mt-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Fast Social Registration (Google & Apple) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <a href="{{ route('penyewa.auth.google') }}" class="flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-xl border border-lineborder bg-surface hover:bg-slate-50 text-textmain text-xs font-bold transition-all shadow-sm hover:shadow active:scale-95">
                        <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                        </svg>
                        <span>Daftar via Google</span>
                    </a>

                    <a href="{{ route('penyewa.auth.apple') }}" class="flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-xl bg-black hover:bg-slate-900 text-white text-xs font-bold transition-all shadow-sm hover:shadow active:scale-95">
                        <svg class="w-4 h-4 flex-shrink-0 fill-current" viewBox="0 0 170 170">
                            <path d="M150.37 130.25c-2.45 5.66-5.35 10.87-8.71 15.66-4.58 6.53-8.33 11.05-11.22 13.56-4.48 4.12-9.28 6.23-14.42 6.35-3.69 0-8.14-1.05-13.32-3.18-5.19-2.12-9.97-3.17-14.34-3.17-4.58 0-9.49 1.05-14.75 3.17-5.26 2.13-9.5 3.24-12.74 3.35-4.35.13-9.16-1.9-14.42-6.08-3.7-3.05-7.7-7.85-12.01-14.41-6.1-9.35-10.85-19.5-14.25-30.47-3.41-10.96-5.11-21.43-5.11-31.41 0-14.07 3.5-25.77 10.5-35.1 7-9.33 15.82-14.1 26.46-14.3 4.88 0 10.28 1.25 16.2 3.76 5.92 2.5 9.77 3.82 11.55 3.96 1.55-.14 5.66-1.5 12.33-4.09 6.67-2.59 12.28-3.79 16.83-3.6 12.63.76 22.75 5.25 30.36 13.48-11.03 6.67-16.42 15.83-16.18 27.48.24 9.17 3.73 16.92 10.47 23.25 6.74 6.33 14.86 9.87 24.36 10.63-2.12 6.52-4.73 13.23-7.83 20.13zM119.22 31.84c0-7.39 2.65-14.34 7.95-20.85 5.3-6.52 11.83-10.51 19.59-11.99.36 1.4.54 2.8.54 4.2 0 7.39-2.82 14.43-8.47 21.12-5.65 6.69-12.44 10.63-20.37 11.82-.48-1.4-.7-2.84-.7-4.3z"/>
                        </svg>
                        <span>Daftar via Apple</span>
                    </a>
                </div>

                <!-- Divider -->
                <div class="relative flex py-2 items-center mb-6">
                    <div class="flex-grow border-t border-lineborder"></div>
                    <span class="flex-shrink mx-4 text-xs font-semibold text-textmuted uppercase tracking-wider">Atau Lengkapi Formulir</span>
                    <div class="flex-grow border-t border-lineborder"></div>
                </div>

                <!-- Manual Form -->
                <form method="POST" action="{{ route('penyewa.register.post') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Nama Lengkap Anda <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-user text-xs"></i>
                            </span>
                            <input type="text" name="nama_penyewa" required value="{{ old('nama_penyewa') }}" placeholder="Contoh: Rian Pratama" class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-solid fa-envelope text-xs"></i>
                                </span>
                                <input type="email" name="email" required value="{{ old('email') }}" placeholder="email@contoh.com" class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">No. WhatsApp <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-brands fa-whatsapp text-xs text-emerald-500"></i>
                                </span>
                                <input type="text" name="no_telepon" required value="{{ old('no_telepon') }}" placeholder="081234567890" class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Password <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-solid fa-lock text-xs"></i>
                                </span>
                                <input type="password" id="regPasswordInput" name="password" required placeholder="Min. 8 karakter" class="w-full pl-10 pr-10 py-2.5 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                                <button type="button" onclick="toggleRegPassword()" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-textmain">
                                    <i id="regEyeIcon" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Ulangi Password <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-solid fa-lock-open text-xs"></i>
                                </span>
                                <input type="password" name="password_confirmation" required placeholder="Ulangi password" class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Asal / Kota Asal <span class="text-textmuted font-normal">(opsional)</span></label>
                        <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Ahmad Yani No. 12, Pekanbaru" class="w-full p-2.5 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-4 bg-secondary hover:bg-secondary-dark active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-lg shadow-secondary/25 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-user-plus text-xs"></i>
                            <span>Daftar Akun Penghuni Baru</span>
                        </button>
                    </div>
                </form>

                <!-- Link to Login -->
                <div class="mt-8 pt-6 border-t border-lineborder text-center">
                    <p class="text-xs text-textmuted">
                        Sudah memiliki akun penghuni kos? 
                        <a href="{{ route('penyewa.login') }}" class="font-bold text-secondary hover:underline">
                            Masuk di Sini
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer Link -->
            <div class="pt-6 text-center text-xs text-textmuted">
                <a href="{{ route('public.home') }}" class="hover:text-textmain transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    Kembali ke Beranda KosKu
                </a>
            </div>
        </div>

    </div>

    <script>
        function toggleRegPassword() {
            const input = document.getElementById('regPasswordInput');
            const icon = document.getElementById('regEyeIcon');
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
