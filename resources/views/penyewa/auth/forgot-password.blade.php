<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi Penyewa - {{ config('app.name', 'Kos Griya Putri Berkat Yakin') }}</title>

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
    <div class="w-full max-w-5xl bg-surface sm:rounded-3xl shadow-2xl border border-lineborder overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[600px]">

        <!-- Left Banner -->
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
                    <i class="fa-solid fa-key text-xs"></i>
                    <span>Pemulihan Akun Penyewa</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-black leading-snug text-white">
                    Lupa Kata Sandi? Tenang, Kami Bantu Pulihkan
                </h2>

                <div class="space-y-3.5 text-xs text-slate-300">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-400 flex-shrink-0">
                            <i class="fa-solid fa-envelope-circle-check text-xs"></i>
                        </div>
                        <span>Tautan reset dikirim aman ke email terdaftar Anda</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-400 flex-shrink-0">
                            <i class="fa-solid fa-clock text-xs"></i>
                        </div>
                        <span>Token terenkripsi berlaku selama 60 menit</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-400 flex-shrink-0">
                            <i class="fa-solid fa-shield-halved text-xs"></i>
                        </div>
                        <span>Data kamar dan riwayat pembayaran Anda tetap aman</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-4 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} Kos Griya Putri Berkat Yakin</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-lock text-emerald-400"></i> Enkripsi Aman</span>
            </div>
        </div>

        <!-- Right Column: Forgot Password Form -->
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
                    <a href="{{ route('penyewa.login') }}" class="text-xs text-textmuted hover:text-textmain font-semibold">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Login
                    </a>
                </div>

                <div class="mb-6">
                    <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                        Lupa Kata Sandi
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-textmain mt-2.5">Atur Ulang Kata Sandi</h1>
                    <p class="text-xs sm:text-sm text-textmuted mt-1">Masukkan alamat email akun penyewa Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>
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

                @if (session('dev_reset_link'))
                    <div class="mb-5 p-4 rounded-2xl bg-sky-50 border border-sky-200 text-primary text-xs space-y-2">
                        <div class="font-bold flex items-center gap-2">
                            <i class="fa-solid fa-flask text-secondary"></i>
                            <span>Mode Uji Lokal (MAIL_MAILER=log):</span>
                        </div>
                        <p class="text-textmuted">Karena email lokal belum memakai SMTP, klik tombol di bawah untuk langsung membuka halaman reset sandi:</p>
                        <a href="{{ session('dev_reset_link') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-secondary hover:bg-secondary-dark text-white font-bold rounded-xl transition">
                            <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                            Buka Halaman Reset Kata Sandi
                        </a>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm mt-0.5 flex-shrink-0"></i>
                        <div>
                            <span class="font-bold block">Permintaan Gagal:</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('penyewa.password.email') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Email Terdaftar</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-envelope text-xs"></i>
                            </span>
                            <input type="email" name="email" required autocomplete="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full pl-10 pr-4 py-3 text-xs rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 bg-secondary hover:bg-secondary-dark active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-lg shadow-secondary/25 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Kirim Tautan Reset Kata Sandi</span>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-lineborder text-center">
                    <p class="text-xs text-textmuted">
                        Ingat kata sandi Anda?
                        <a href="{{ route('penyewa.login') }}" class="font-bold text-secondary hover:underline">
                            Kembali ke Halaman Login
                        </a>
                    </p>
                </div>
            </div>

            <div class="pt-6 text-center text-xs text-textmuted flex items-center justify-center gap-4">
                <a href="{{ route('public.home') }}" class="hover:text-textmain transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    Beranda Kos Griya Putri Berkat Yakin
                </a>
            </div>
        </div>

    </div>
</body>
</html>
