<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Penghuni - {{ config('app.name', 'Kos Griya Putri Berkat Yakin') }}</title>
    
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
            overflow-x: clip;
        }
        html:not(.aos-ready) [data-aos] {
            opacity: 1 !important;
            transform: none !important;
        }
        @keyframes pageEnter {
            from { opacity: 0.85; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        main {
            animation: pageEnter 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-bglight text-textmain antialiased min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Header -->
    <header class="sticky top-0 z-40 bg-surface/95 backdrop-blur-md border-b border-lineborder shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-3.5 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('penyewa.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white shadow-md shadow-secondary/25">
                    <i class="fa-solid fa-house-chimney-user text-base text-accent"></i>
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-primary flex items-center gap-1">
                        Griya<span class="text-secondary">Putri</span>
                    </span>
                    <span class="text-[10px] font-bold text-textmuted block -mt-1 uppercase tracking-wider">Portal Penghuni Kos</span>
                </div>
            </a>

            <!-- Right Profile & Logout -->
            <div class="flex items-center gap-3 sm:gap-4">
                <button onclick="openModalProfil()" class="flex items-center gap-2.5 p-1.5 sm:px-3 sm:py-2 rounded-xl text-textmain hover:bg-bglight border border-transparent hover:border-lineborder transition-all">
                    <div class="w-8 h-8 rounded-full bg-secondary text-white flex items-center justify-center font-bold text-xs shadow-sm">
                        {{ strtoupper(substr($penyewa->nama_penyewa ?? 'P', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-xs font-bold text-textmain truncate max-w-[140px]">{{ $penyewa->nama_penyewa }}</p>
                        <p class="text-[10px] text-textmuted flex items-center gap-1">
                            <span>Pengaturan Akun</span>
                            <i class="fa-solid fa-gear text-[9px]"></i>
                        </p>
                    </div>
                </button>

                <form method="POST" action="{{ route('penyewa.logout') }}">
                    @csrf
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari portal penyewa?');" class="flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition-all" title="Logout">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-8">

        <!-- Flash Alert Messages -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-900 text-xs sm:text-sm flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-600 text-lg flex-shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-900 text-xs sm:text-sm flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg flex-shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-900 text-xs">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span>Terdapat kesalahan pada formulir:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-700 pl-1 mt-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Greeting & Quick Action Banner -->
        <div data-aos="fade-up" class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-surface p-7 sm:p-8 rounded-3xl border border-lineborder shadow-soft">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-secondary border border-blue-200">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    <span>Penghuni Resmi Kos Griya Putri Berkat Yakin</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-textmain tracking-tight">
                    Halo, <span class="text-secondary">{{ $penyewa->nama_penyewa }}</span> 👋
                </h1>
                <p class="text-xs sm:text-sm text-textmuted max-w-xl leading-relaxed">
                    Pantau informasi kamar, konfirmasi bukti bayar sewa bulanan, dan cetak kwitansi resmi digital kapan saja.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @if ($penyewa->kamar)
                    <button onclick="openModalKonfirmasiBayar()" class="inline-flex items-center gap-2 px-5 py-3 bg-secondary hover:bg-secondary-dark active:scale-95 text-white text-xs font-bold rounded-2xl shadow-lg shadow-secondary/30 transition-all">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Konfirmasi Pembayaran Sewa</span>
                    </button>
                @endif
                
                <button onclick="openModalProfil()" class="inline-flex items-center gap-2 px-4 py-3 bg-bglight hover:bg-slate-200 text-textmain border border-lineborder text-xs font-bold rounded-2xl transition-all">
                    <i class="fa-solid fa-user-gear text-secondary"></i>
                    <span>Ubah Profil & Sandi</span>
                </button>

                @php
                    $waAdmin = $settings['no_wa_admin'] ?? '6281234567890';
                    $cleanWa = preg_replace('/[^0-9]/', '', $waAdmin);
                    if (str_starts_with($cleanWa, '0')) $cleanWa = '62' . substr($cleanWa, 1);
                    $kamarNo = $penyewa->kamar->nomor_kamar ?? 'Calon Penghuni';
                    $laporMsg = "Halo Pengelola " . ($settings['nama_kos'] ?? 'Kos Griya Putri Berkat Yakin') . ", saya {$penyewa->nama_penyewa} penghuni Kamar {$kamarNo}. Saya ingin bertanya / konfirmasi:...";
                    $waHelpUrl = "https://api.whatsapp.com/send?phone={$cleanWa}&text=" . urlencode($laporMsg);
                @endphp
                <a href="{{ $waHelpUrl }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold rounded-2xl transition-all">
                    <i class="fa-brands fa-whatsapp text-sm text-emerald-600"></i>
                    <span>Bantuan Pengelola</span>
                </a>
            </div>
        </div>

        <!-- Metric Stat Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Room Info -->
            <div class="bg-surface rounded-2xl p-5 border border-lineborder shadow-soft hover:shadow-card transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Unit Kamar</span>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-sm">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                </div>
                <p class="text-2xl font-black text-textmain">
                    {{ $penyewa->kamar?->nomor_kamar ? 'Kamar ' . $penyewa->kamar->nomor_kamar : 'Belum Ditugaskan' }}
                </p>
                <p class="text-xs text-textmuted mt-1">Tipe: {{ $penyewa->kamar?->tipe_kamar ?? '—' }}</p>
            </div>

            <!-- Rental Status -->
            <div class="bg-surface rounded-2xl p-5 border border-lineborder shadow-soft hover:shadow-card transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Status Sewa</span>
                    <div class="w-9 h-9 rounded-xl {{ $penyewa->status_sewa === 'Aktif' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-sm">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <p class="text-2xl font-black {{ $penyewa->status_sewa === 'Aktif' ? 'text-emerald-600' : 'text-slate-500' }}">
                    {{ $penyewa->status_sewa }}
                </p>
                <p class="text-xs text-textmuted mt-1">
                    Mulai: {{ $penyewa->tanggal_masuk ? tanggalIndo($penyewa->tanggal_masuk) : '—' }}
                </p>
            </div>

            <!-- Monthly Rent Price -->
            <div class="bg-surface rounded-2xl p-5 border border-lineborder shadow-soft hover:shadow-card transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Tarif Bulanan</span>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-sm">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                </div>
                <p class="text-2xl font-black text-secondary">
                    {{ $penyewa->kamar ? rupiah($penyewa->kamar->harga_kamar) : '—' }}
                </p>
                <p class="text-xs text-textmuted mt-1">per bulan sewa</p>
            </div>

            <!-- Verification / Payment Status -->
            <div class="bg-surface rounded-2xl p-5 border border-lineborder shadow-soft hover:shadow-card transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Status Pembayaran</span>
                    <div class="w-9 h-9 rounded-xl {{ $belumLunas > 0 ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center text-sm">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                </div>
                <p class="text-2xl font-black {{ $belumLunas > 0 ? 'text-amber-500' : 'text-emerald-600' }}">
                    {{ $belumLunas > 0 ? $belumLunas . ' Menunggu' : 'Lunas Terverifikasi' }}
                </p>
                <p class="text-xs text-textmuted mt-1">{{ $belumLunas > 0 ? 'Sedang ditinjau admin kos' : 'Semua pembayaran beres' }}</p>
            </div>
        </div>

        <!-- Room Detail & Tenant Identity Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Room & Facilities Info -->
            <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-4 border-b border-lineborder flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-blue-50 text-secondary flex items-center justify-center">
                                <i class="fa-solid fa-house-user text-xs"></i>
                            </div>
                            <h3 class="font-bold text-textmain text-sm">Informasi Kamar Kos</h3>
                        </div>
                        @if ($penyewa->kamar)
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-secondary border border-blue-200">
                                Kamar {{ $penyewa->kamar->nomor_kamar }}
                            </span>
                        @endif
                    </div>

                    <div class="p-6">
                        @if ($penyewa->kamar)
                            @if ($penyewa->kamar->foto && file_exists(public_path('storage/' . $penyewa->kamar->foto)))
                                <div class="mb-4 h-48 rounded-2xl overflow-hidden shadow-inner bg-bglight">
                                    <img src="{{ asset('storage/' . $penyewa->kamar->foto) }}" alt="Kamar {{ $penyewa->kamar->nomor_kamar }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                            <dl class="space-y-3 text-xs sm:text-sm">
                                <div class="flex justify-between py-1.5 border-b border-lineborder">
                                    <dt class="text-textmuted">Nomor Kamar</dt>
                                    <dd class="font-black text-textmain">Kamar {{ $penyewa->kamar->nomor_kamar }}</dd>
                                </div>
                                <div class="flex justify-between py-1.5 border-b border-lineborder">
                                    <dt class="text-textmuted">Tipe Ruangan</dt>
                                    <dd class="font-bold text-textmain">{{ $penyewa->kamar->tipe_kamar ?? 'Standar' }}</dd>
                                </div>
                                <div class="flex justify-between py-1.5 border-b border-lineborder">
                                    <dt class="text-textmuted">Tarif Sewa</dt>
                                    <dd class="font-black text-secondary text-base">{{ rupiah($penyewa->kamar->harga_kamar) }} / bulan</dd>
                                </div>
                                @if ($penyewa->kamar->fasilitas)
                                    <div class="pt-2">
                                        <dt class="text-textmuted font-semibold mb-1.5">Fasilitas Kamar:</dt>
                                        <dd class="text-textmain bg-bglight rounded-2xl p-3.5 text-xs leading-relaxed border border-lineborder">
                                            <i class="fa-solid fa-circle-check text-secondary mr-1.5"></i>
                                            {{ $penyewa->kamar->fasilitas }}
                                        </dd>
                                    </div>
                                @endif
                                @if ($penyewa->kamar->keterangan)
                                    <div class="pt-1">
                                        <dt class="text-textmuted font-semibold mb-1">Catatan Ruangan:</dt>
                                        <dd class="text-textmuted italic text-xs">"{{ $penyewa->kamar->keterangan }}"</dd>
                                    </div>
                                @endif
                            </dl>
                        @else
                            <div class="text-center py-10 text-textmuted">
                                <div class="w-16 h-16 mx-auto rounded-2xl bg-bglight flex items-center justify-center text-slate-300 text-3xl mb-3">
                                    <i class="fa-solid fa-bed"></i>
                                </div>
                                <p class="text-sm font-bold text-textmain">Belum Ada Kamar Aktif</p>
                                
                                @if ($bookingAktif)
                                    <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-2xl text-left text-xs text-amber-900 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold flex items-center gap-1.5 text-amber-800">
                                                <i class="fa-solid fa-clock text-amber-600"></i>
                                                Permohonan Booking: Kamar {{ $bookingAktif->kamar->nomor_kamar ?? '-' }}
                                            </span>
                                            {!! statusBookingBadge($bookingAktif->status_booking) !!}
                                        </div>
                                        <p class="text-slate-600 text-[11px]">
                                            DP: <strong class="text-emerald-700">{{ rupiah($bookingAktif->jumlah_dp) }}</strong> • Rencana Masuk: <strong>{{ tanggalIndo($bookingAktif->tanggal_rencana_masuk) }}</strong>
                                        </p>
                                        @if ($bookingAktif->catatan_admin)
                                            <div class="p-2.5 bg-white rounded-xl border border-amber-200 text-amber-800 text-[11px]">
                                                <span class="font-bold block">Pesan Admin:</span>
                                                {{ $bookingAktif->catatan_admin }}
                                            </div>
                                        @endif
                                        <p class="text-[10px] text-slate-500">Admin sedang memverifikasi booking Anda. Anda akan menerima notifikasi WA resmi.</p>
                                    </div>
                                @else
                                    <p class="text-xs text-textmuted mt-1 max-w-sm mx-auto">
                                        Anda belum memiliki kamar kos yang aktif. Silakan pilih unit kamar yang tersedia di katalog.
                                    </p>
                                    <a href="{{ route('public.home') }}#kamar" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white text-xs font-bold rounded-xl shadow-md transition-all">
                                        <i class="fa-solid fa-door-open"></i>
                                        <span>Pilih Kamar Sekarang</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bank Account Info Card -->
                <div class="p-4 bg-bglight border-t border-lineborder text-xs">
                    <span class="text-[10px] font-bold text-textmuted uppercase tracking-wider block mb-1">Rekening Tujuan Pembayaran Sewa:</span>
                    <div class="flex items-center justify-between bg-surface p-3 rounded-xl border border-lineborder">
                        <span class="font-bold text-textmain">{{ $settings['no_rekening'] ?? 'BCA 1234-567-890 a/n Kos Griya Putri Berkat Yakin' }}</span>
                        <button onclick="navigator.clipboard.writeText('{{ $settings['no_rekening'] ?? '' }}'); Swal.fire({toast:true, position:'top-end', icon:'success', title:'Nomor rekening disalin!', showConfirmButton:false, timer:1500});" class="text-secondary hover:text-secondary-dark font-bold text-xs flex items-center gap-1 px-2 py-1 rounded-lg bg-blue-50 border border-blue-200">
                            <i class="fa-regular fa-copy"></i> Salin
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tenant Profile Identity Info -->
            <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-4 border-b border-lineborder flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-blue-50 text-secondary flex items-center justify-center">
                                <i class="fa-solid fa-id-card text-xs"></i>
                            </div>
                            <h3 class="font-bold text-textmain text-sm">Identitas Penghuni</h3>
                        </div>
                        <button onclick="openModalProfil()" class="text-xs font-bold text-secondary hover:underline flex items-center gap-1">
                            <i class="fa-solid fa-pen"></i> Ubah Data
                        </button>
                    </div>

                    <div class="p-6">
                        <dl class="space-y-3.5 text-xs sm:text-sm">
                            <div class="flex justify-between py-1.5 border-b border-lineborder">
                                <dt class="text-textmuted">Nama Lengkap</dt>
                                <dd class="font-bold text-textmain">{{ $penyewa->nama_penyewa }}</dd>
                            </div>
                            <div class="flex justify-between py-1.5 border-b border-lineborder">
                                <dt class="text-textmuted">Alamat Email</dt>
                                <dd class="font-bold text-textmain">{{ $penyewa->email ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between py-1.5 border-b border-lineborder">
                                <dt class="text-textmuted">No. WhatsApp</dt>
                                <dd class="font-bold text-textmain flex items-center gap-1.5">
                                    <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                                    {{ $penyewa->no_telepon }}
                                </dd>
                            </div>
                            <div class="flex justify-between py-1.5 border-b border-lineborder">
                                <dt class="text-textmuted">Tanggal Mulai Masuk</dt>
                                <dd class="font-bold text-textmain">{{ $penyewa->tanggal_masuk ? tanggalIndo($penyewa->tanggal_masuk) : 'Belum Ditentukan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-textmuted font-semibold mb-1">Alamat Asal / Kota Asal:</dt>
                                <dd class="text-textmain bg-bglight rounded-2xl p-3 text-xs leading-relaxed border border-lineborder">
                                    {{ $penyewa->alamat ?: 'Belum mengisi alamat asal' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Account Security Footer -->
                <div class="p-4 bg-bglight border-t border-lineborder flex items-center justify-between text-xs">
                    <span class="text-textmuted flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-secondary"></i>
                        Data Penghuni Terenkripsi
                    </span>
                    <button onclick="openModalProfil()" class="font-bold text-secondary hover:underline">
                        Ganti Password <i class="fa-solid fa-key ml-0.5 text-[10px]"></i>
                    </button>
                </div>
            </div>

        </div>

        <!-- Payment History & Official Digital Receipt -->
        <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden">
            <div class="px-6 py-5 border-b border-lineborder flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-secondary flex items-center justify-center">
                        <i class="fa-solid fa-receipt text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-textmain text-sm sm:text-base">Riwayat Pembayaran Sewa & Kwitansi Resmi</h3>
                        <p class="text-[11px] text-textmuted">Cetak dan unduh kwitansi resmi berstempel sah untuk setiap pembayaran yang lunas</p>
                    </div>
                </div>

                @if ($penyewa->kamar)
                    <button onclick="openModalKonfirmasiBayar()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary hover:bg-secondary-dark text-white rounded-xl text-xs font-bold shadow-md shadow-secondary/25 transition-all self-start sm:self-auto">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Upload Bukti Bayar</span>
                    </button>
                @endif
            </div>

            @if ($riwayatBayar->count() > 0)
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-bglight text-textmuted uppercase text-[10px] tracking-wider border-b border-lineborder">
                            <tr>
                                <th class="px-6 py-3.5 font-bold">Bulan Tagihan</th>
                                <th class="px-4 py-3.5 font-bold">Tanggal Bayar</th>
                                <th class="px-4 py-3.5 font-bold">Metode Bayar</th>
                                <th class="px-4 py-3.5 font-bold text-right">Nominal</th>
                                <th class="px-4 py-3.5 font-bold text-center">Struk Transfer</th>
                                <th class="px-4 py-3.5 font-bold text-center">Status</th>
                                <th class="px-6 py-3.5 font-bold text-center">Kwitansi Sah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-lineborder">
                            @foreach ($riwayatBayar as $bayar)
                                <tr class="hover:bg-bglight/60 transition-colors">
                                    <td class="px-6 py-4 font-black text-textmain">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full {{ $bayar->status_bayar === 'Lunas' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                            <span>{{ $bayar->bulan_tagihan }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-textmuted whitespace-nowrap">
                                        {{ tanggalIndo($bayar->tanggal_bayar) }}
                                    </td>
                                    <td class="px-4 py-4 text-textmain">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-bglight text-textmain text-[11px] font-semibold border border-lineborder">
                                            <i class="fa-solid fa-credit-card text-secondary text-[10px]"></i>
                                            {{ $bayar->metode_bayar }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-right font-black text-secondary text-sm">
                                        {{ rupiah($bayar->jumlah_bayar) }}
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @if ($bayar->bukti_pembayaran && file_exists(public_path('storage/' . $bayar->bukti_pembayaran)))
                                            <button onclick="previewBukti('{{ asset('storage/' . $bayar->bukti_pembayaran) }}')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-50 hover:bg-blue-100 text-secondary border border-blue-200 transition-colors">
                                                <i class="fa-solid fa-image text-xs"></i>
                                                <span>Lihat</span>
                                            </button>
                                        @else
                                            <span class="text-slate-400 italic text-[11px]">Tanpa struk</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        {!! statusBayarBadge($bayar->status_bayar) !!}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($bayar->status_bayar === 'Lunas')
                                            <a href="{{ route('penyewa.pembayaran.kwitansi', $bayar) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-primary hover:bg-primary-light text-white shadow-sm transition-all" title="Buka & Cetak Kwitansi Resmi">
                                                <i class="fa-solid fa-print text-accent"></i>
                                                <span>Kwitansi</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[11px] text-amber-700 font-semibold bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg">
                                                <i class="fa-solid fa-hourglass-half text-[10px]"></i> Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-14 text-textmuted">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-bglight flex items-center justify-center text-slate-300 text-3xl mb-3">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <p class="text-sm font-bold text-textmain">Belum Ada Riwayat Pembayaran</p>
                    <p class="text-xs text-textmuted mt-1 max-w-sm mx-auto">Setelah Anda melakukan transfer sewa kos, lampirkan bukti struk melalui tombol konfirmasi di atas.</p>
                </div>
            @endif
        </div>

    </main>

    <!-- Modal Konfirmasi Pembayaran Sewa -->
    @if ($penyewa->kamar)
        <div id="modalKonfirmasiBayar" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
            <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
                <div class="flex items-center justify-between pb-4 border-b border-lineborder">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-textmain">Konfirmasi Pembayaran Sewa</h3>
                        <p class="text-xs text-textmuted mt-0.5">Unggah bukti transfer untuk diverifikasi oleh pengelola kos</p>
                    </div>
                    <button onclick="closeModalKonfirmasiBayar()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('penyewa.pembayaran.konfirmasi') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div class="p-4 bg-blue-50/70 rounded-2xl border border-blue-200 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-primary">Kamar {{ $penyewa->kamar->nomor_kamar }} (Tipe {{ $penyewa->kamar->tipe_kamar ?? 'Standar' }})</span>
                            <span class="font-black text-secondary">{{ rupiah($penyewa->kamar->harga_kamar) }} / bulan</span>
                        </div>
                        <div class="pt-2 border-t border-blue-200/60 text-[11px] text-textmain">
                            <span class="text-textmuted">Rekening Tujuan Pengelola:</span>
                            <strong class="block text-secondary font-bold mt-0.5">{{ $settings['no_rekening'] ?? 'BCA 1234-567-890 a/n Kos Griya Putri Berkat Yakin' }}</strong>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Periode Bulan Tagihan <span class="text-rose-500">*</span></label>
                            <input type="text" name="bulan_tagihan" required value="{{ date('F Y') }}" placeholder="Contoh: November 2026" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Nominal Transfer (Rp) <span class="text-rose-500">*</span></label>
                            <input type="number" name="jumlah_bayar" required value="{{ (int)$penyewa->kamar->harga_kamar }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Transfer <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal_bayar" required value="{{ date('Y-m-d') }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-textmain mb-1.5">Metode Bayar <span class="text-rose-500">*</span></label>
                            <select name="metode_bayar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                                <option value="Transfer BCA">Transfer BCA</option>
                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                                <option value="Transfer BRI">Transfer BRI</option>
                                <option value="Transfer BNI">Transfer BNI</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Tunai">Tunai ke Admin</option>
                                <option value="Lainnya">Metode Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Unggah Bukti Transfer / Struk <span class="text-rose-500">*</span></label>
                        <input type="file" name="bukti_pembayaran" required accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
                        <span class="text-[10px] text-textmuted mt-1 block">Format: JPG, PNG, atau Screenshot struk transfer (Maks. 3 MB)</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Catatan Tambahan (Opsional)</label>
                        <textarea name="keterangan" rows="2" placeholder="Catatan untuk pengelola kos..." class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
                    </div>

                    <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                        <button type="button" onclick="closeModalKonfirmasiBayar()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                        <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                            <span>Kirim Bukti Pembayaran</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Pengaturan Profil & Ganti Password -->
    <div id="modalProfil" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
            <div class="flex items-center justify-between pb-4 border-b border-lineborder">
                <div>
                    <h3 class="text-base sm:text-lg font-black text-textmain">Pengaturan Profil & Keamanan</h3>
                    <p class="text-xs text-textmuted mt-0.5">Perbarui informasi kontak pribadi dan ganti kata sandi akun Anda</p>
                </div>
                <button onclick="closeModalProfil()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Form Edit Profil -->
            <form method="POST" action="{{ route('penyewa.profil.update') }}" class="mt-5 space-y-4">
                @csrf
                <h4 class="text-xs font-extrabold text-textmain uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-user-pen text-secondary"></i>
                    Informasi Data Diri
                </h4>

                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_penyewa" required value="{{ old('nama_penyewa', $penyewa->nama_penyewa) }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Email</label>
                        <input type="email" disabled value="{{ $penyewa->email }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-bglight text-textmuted cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">No. WhatsApp <span class="text-rose-500">*</span></label>
                        <input type="text" name="no_telepon" required value="{{ old('no_telepon', $penyewa->no_telepon) }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Asal / Kota Asal</label>
                    <textarea name="alamat" rows="2" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">{{ old('alamat', $penyewa->alamat) }}</textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md transition-all">
                        Simpan Data Diri
                    </button>
                </div>
            </form>

            <div class="my-6 border-t border-lineborder"></div>

            <!-- Form Update Password -->
            <form method="POST" action="{{ route('penyewa.password.update') }}" class="space-y-4">
                @csrf
                <h4 class="text-xs font-extrabold text-textmain uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-lock text-rose-500"></i>
                    Ganti Password Akun
                </h4>

                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Password Saat Ini (Lama) <span class="text-rose-500">*</span></label>
                    <input type="password" name="old_password" required placeholder="••••••••" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" required placeholder="Min. 8 karakter" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-textmain mb-1.5">Ulangi Password Baru <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi password baru" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-primary hover:bg-primary-light text-white rounded-xl shadow-md transition-all">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Preview Bukti Struk -->
    <div id="modalPreview" class="fixed inset-0 bg-primary/80 backdrop-blur-md z-50 hidden flex items-center justify-center p-4" onclick="closePreview()">
        <div class="relative max-w-lg w-full max-h-[85vh] bg-surface rounded-3xl overflow-hidden p-4 shadow-2xl border border-lineborder" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-lineborder">
                <h4 class="text-xs font-bold text-textmain">Bukti Pembayaran / Struk Transfer</h4>
                <button onclick="closePreview()" class="w-7 h-7 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <img id="previewImg" src="" alt="Bukti Transfer" class="w-full h-auto max-h-[70vh] object-contain rounded-2xl bg-bglight">
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-lineborder bg-surface mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between text-xs text-textmuted gap-3">
            <span>&copy; {{ date('Y') }} {{ $settings['nama_kos'] ?? 'Kos Griya Putri Berkat Yakin' }} — Portal Mandiri Penghuni Kos</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('public.home') }}" class="hover:text-secondary transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-globe text-secondary text-xs"></i>
                    <span>Halaman Publik</span>
                </a>
            </div>
        </div>
    </footer>

    <script>
        function openModalKonfirmasiBayar() {
            const modal = document.getElementById('modalKonfirmasiBayar');
            if (modal) modal.classList.remove('hidden');
        }
        function closeModalKonfirmasiBayar() {
            const modal = document.getElementById('modalKonfirmasiBayar');
            if (modal) modal.classList.add('hidden');
        }

        function openModalProfil() {
            document.getElementById('modalProfil').classList.remove('hidden');
        }
        function closeModalProfil() {
            document.getElementById('modalProfil').classList.add('hidden');
        }

        function previewBukti(url) {
            document.getElementById('previewImg').src = url;
            document.getElementById('modalPreview').classList.remove('hidden');
        }
        function closePreview() {
            document.getElementById('modalPreview').classList.add('hidden');
        }
    </script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof AOS !== 'undefined') {
                document.documentElement.classList.add('aos-ready');
                AOS.init({
                    duration: 550,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 10,
                });
            }
            document.querySelectorAll('[data-aos]').forEach((el) => el.classList.add('aos-animate'));
        });
    </script>
</body>
</html>
