<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Penyewa - {{ config('app.name', 'Kos Griya Putri Berkat Yakin') }}</title>
    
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
                        <span class="text-2xl font-black tracking-tight text-white">Griya<span class="text-accent">Putri</span></span>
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
                    Mulai Pengalaman Tinggal Nyaman di Kos Griya Putri Berkat Yakin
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
                <span>&copy; {{ date('Y') }} Kos Griya Putri Berkat Yakin</span>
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
                        <span class="text-xl font-black text-primary">Griya<span class="text-secondary">Putri</span></span>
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

                <!-- Registration Form with KTP Upload -->
                <form method="POST" action="{{ route('penyewa.register.post') }}" enctype="multipart/form-data" class="space-y-4">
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

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Upload Foto KTP <span class="text-rose-500">*</span></label>
                        <div class="p-3.5 rounded-2xl border-2 border-dashed border-lineborder bg-bglight/60 hover:border-secondary/60 transition-colors">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <div class="flex-1">
                                    <input type="file" id="fotoKtpInput" name="foto_ktp" accept="image/jpeg,image/png,image/webp" required onchange="previewKtp(this)" class="block w-full text-xs text-textmuted file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-secondary file:text-white hover:file:bg-secondary-dark cursor-pointer">
                                    <p class="text-[11px] text-textmuted mt-1.5">Format JPG/PNG/WEBP, maksimal 3 MB. Foto KTP hanya digunakan untuk verifikasi identitas penghuni.</p>
                                </div>
                                <div id="ktpPreviewWrap" class="hidden flex-shrink-0">
                                    <img id="ktpPreviewImg" src="" alt="Preview KTP" class="w-24 h-16 object-cover rounded-xl border border-lineborder shadow-sm">
                                </div>
                            </div>
                        </div>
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
                    Kembali ke Beranda Kos Griya Putri Berkat Yakin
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

        function previewKtp(input) {
            const wrap = document.getElementById('ktpPreviewWrap');
            const img = document.getElementById('ktpPreviewImg');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    img.src = e.target.result;
                    wrap.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrap.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
