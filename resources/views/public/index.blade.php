@extends('layouts.public', ['title' => 'Hunian Kos Modern & Nyaman'])

@section('content')
<!-- Hero Section -->
<section id="beranda" class="hero-pattern text-white py-20 lg:py-28 relative overflow-hidden border-b border-primary-light/40">
    <!-- Decorative Glow Effects -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-secondary/30 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-32 w-96 h-96 bg-accent/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Headline & CTA -->
            <div class="lg:col-span-7 space-y-7 text-center lg:text-left">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-bold bg-white/10 text-accent border border-accent/30 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem Reservasi & Pengelolaan Kos Modern</span>
                    <i class="fa-solid fa-arrow-trend-up text-[10px]"></i>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.15] text-white">
                    Temukan Kos Impian, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent via-blue-300 to-white">
                        Nyaman, Aman & Terpercaya.
                    </span>
                </h1>

                <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                    Pilih kamar favoritmu secara transparan, lakukan pemesanan cepat dengan bukti uang muka (DP), dan pantau konfirmasi resmi langsung via WhatsApp otomatis.
                </p>

                <!-- Action Button Group -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="#kamar" class="inline-flex items-center gap-2.5 px-7 py-4 bg-secondary hover:bg-secondary-dark active:scale-95 text-white text-sm font-bold rounded-2xl shadow-lg shadow-secondary/40 transition-all group">
                        <i class="fa-solid fa-magnifying-glass text-xs group-hover:rotate-12 transition-transform"></i>
                        <span>Pilih Kamar Sekarang</span>
                    </a>
                    
                    <a href="{{ route('public.cek_booking') }}" class="inline-flex items-center gap-2.5 px-6 py-4 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-semibold rounded-2xl backdrop-blur-md transition-all">
                        <i class="fa-solid fa-clock-rotate-left text-accent"></i>
                        <span>Cek Status DP</span>
                    </a>

                    @if(!Auth::guard('penyewa')->check() && !Auth::guard('web')->check())
                        <a href="{{ route('penyewa.register') }}" class="inline-flex items-center gap-2 px-5 py-4 text-xs font-semibold text-slate-300 hover:text-white transition-colors">
                            <i class="fa-solid fa-user-plus text-accent"></i>
                            <span>Daftar Akun Penghuni</span>
                        </a>
                    @endif
                </div>

                <!-- Trust Badges -->
                <div class="pt-6 border-t border-slate-700/60 grid grid-cols-3 gap-4 text-left">
                    <div>
                        <div class="text-2xl font-black text-white">100%</div>
                        <div class="text-[11px] text-slate-400">Verifikasi Resmi Admin</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-accent">24/7</div>
                        <div class="text-[11px] text-slate-400">Notifikasi WA Gateway</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-emerald-400">Online</div>
                        <div class="text-[11px] text-slate-400">Kwitansi Digital Sah</div>
                    </div>
                </div>
            </div>

            <!-- Right Live Unit Summary Card -->
            <div class="lg:col-span-5">
                <div class="bg-primary-dark/80 border border-primary-light/60 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-2xl relative overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-40 h-40 bg-secondary/20 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="flex items-center justify-between pb-5 border-b border-slate-700/80 mb-6">
                        <div>
                            <span class="text-[11px] uppercase tracking-wider font-extrabold text-accent block">Ketersediaan Unit</span>
                            <h3 class="text-base sm:text-lg font-bold text-white mt-0.5">Status Kamar Hari Ini</h3>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span> Realtime DB
                        </span>
                    </div>

                    @php
                        $kamarKosongCount = $allKamar->where('status_kamar', 'Kosong')->count();
                        $kamarTerisiCount = $allKamar->where('status_kamar', 'Terisi')->count();
                        $kamarBookingCount = $allKamar->where('status_kamar', 'Booking')->count();
                        $totalKamarCount = $allKamar->count();
                    @endphp

                    <div class="grid grid-cols-2 gap-3.5 mb-5">
                        <div class="bg-primary/90 p-4 rounded-2xl border border-primary-light/50 text-center">
                            <span class="text-3xl sm:text-4xl font-black text-emerald-400 block tracking-tight">
                                {{ $kamarKosongCount }}
                            </span>
                            <span class="text-xs font-semibold text-slate-300 block mt-1">Kamar Kosong</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Siap langsung huni</span>
                        </div>
                        <div class="bg-primary/90 p-4 rounded-2xl border border-primary-light/50 text-center">
                            <span class="text-3xl sm:text-4xl font-black text-accent block tracking-tight">
                                {{ $totalKamarCount }}
                            </span>
                            <span class="text-xs font-semibold text-slate-300 block mt-1">Total Kapasitas</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Seluruh unit kos</span>
                        </div>
                    </div>

                    <div class="space-y-2.5 mb-6 text-xs text-slate-300">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/60 border border-slate-800">
                            <span class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Kamar Terisi
                            </span>
                            <span class="font-bold text-white">{{ $kamarTerisiCount }} Unit</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/60 border border-slate-800">
                            <span class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Menunggu Konfirmasi DP
                            </span>
                            <span class="font-bold text-amber-300">{{ $kamarBookingCount }} Unit</span>
                        </div>
                    </div>

                    <!-- Highlight Message -->
                    <div class="p-3.5 rounded-2xl bg-secondary/15 border border-secondary/30 text-xs text-blue-200 flex items-start gap-3">
                        <i class="fa-solid fa-shield-halved text-accent text-base mt-0.5 flex-shrink-0"></i>
                        <p class="leading-relaxed">
                            Pemesanan kamar aman & tercatat resmi di database. Uang Muka (DP) langsung diverifikasi admin secara transparan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Success Booking Alert Dialog -->
@if (session('booking_success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'success',
                title: 'Pemesanan Berhasil Terkirim!',
                html: `
                    <div class="text-left space-y-3 text-xs text-slate-600 mt-2">
                        <p>Terima kasih <strong>{{ session('booking_success')['nama'] }}</strong>! Permohonan booking Kamar <strong>{{ session('booking_success')['kamar'] }}</strong> dengan bukti transfer DP <strong>{{ rupiah(session('booking_success')['dp']) }}</strong> telah berhasil didaftarkan ke sistem.</p>
                        <div class="p-3.5 bg-blue-50 border border-blue-200 rounded-xl text-blue-900">
                            <span class="text-[11px] text-blue-600 block font-medium">Nomor ID Booking Anda:</span>
                            <span class="text-lg font-black tracking-wider">#{{ session('booking_success')['id'] }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500">Simpan nomor ID booking di atas untuk melacak status verifikasi admin kapan saja melalui menu <strong>Cek Status Booking</strong>.</p>
                    </div>
                `,
                confirmButtonText: '<i class="fa-solid fa-magnifying-glass mr-1"></i> Cek Status Sekarang',
                confirmButtonColor: '#2563EB',
                showCancelButton: true,
                cancelButtonText: 'Tutup',
                cancelButtonColor: '#64748B'
            }).then((res) => {
                if (res.isConfirmed) {
                    window.location.href = "{{ route('public.cek_booking') }}?cari={{ session('booking_success')['id'] }}";
                }
            });
        });
    </script>
@endif

<!-- Keunggulan KosKu Section -->
<section id="keunggulan" class="py-16 bg-surface border-b border-lineborder">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                Mengapa Memilih KosKu?
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-textmain mt-3">Keunggulan Standar Hunian & Sistem</h2>
            <p class="text-xs sm:text-sm text-textmuted mt-2">Kombinasi hunian berkualitas premium dengan kemudahan pengelolaan berbasis teknologi modern.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Feature 1 -->
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder hover:border-secondary/40 hover:shadow-card transition-all group">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-secondary flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="font-bold text-base text-textmain mb-1.5">Booking Cepat & Transparan</h3>
                <p class="text-xs text-textmuted leading-relaxed">Pilih kamar yang tersedia dan kirim bukti transfer uang muka (DP) langsung secara online tanpa perantara.</p>
            </div>

            <!-- Feature 2 -->
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder hover:border-secondary/40 hover:shadow-card transition-all group">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h3 class="font-bold text-base text-textmain mb-1.5">Notifikasi WhatsApp Otomatis</h3>
                <p class="text-xs text-textmuted leading-relaxed">Pengingat jatuh tempo sewa dan konfirmasi pembayaran uang muka otomatis dikirimkan langsung ke nomor WA Anda.</p>
            </div>

            <!-- Feature 3 -->
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder hover:border-secondary/40 hover:shadow-card transition-all group">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="font-bold text-base text-textmain mb-1.5">Kwitansi Digital Sah & Cetak</h3>
                <p class="text-xs text-textmuted leading-relaxed">Setiap pembayaran tercatat resmi dan menghasilkan kwitansi digital bernomor referensi yang dapat dicetak kapan saja.</p>
            </div>

            <!-- Feature 4 -->
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder hover:border-secondary/40 hover:shadow-card transition-all group">
                <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="font-bold text-base text-textmain mb-1.5">Keamanan Terpantau 24/7</h3>
                <p class="text-xs text-textmuted leading-relaxed">Akses gerbang terkontrol dengan kamera pengawas CCTV 24 jam untuk menjamin kenyamanan dan keamanan penghuni.</p>
            </div>

            <!-- Feature 5 -->
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder hover:border-secondary/40 hover:shadow-card transition-all group">
                <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-wifi"></i>
                </div>
                <h3 class="font-bold text-base text-textmain mb-1.5">Internet Fiber Kecepatan Tinggi</h3>
                <p class="text-xs text-textmuted leading-relaxed">Koneksi WiFi berkecepatan tinggi tanpa kuota untuk menunjang aktivitas bekerja dari rumah (WFH) dan perkuliahan.</p>
            </div>

            <!-- Feature 6 -->
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder hover:border-secondary/40 hover:shadow-card transition-all group">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <h3 class="font-bold text-base text-textmain mb-1.5">Portal Penghuni Mandiri</h3>
                <p class="text-xs text-textmuted leading-relaxed">Penghuni kos memiliki akun pribadi untuk memantau masa sewa, konfirmasi transfer bulanan, dan histori transaksi.</p>
            </div>
        </div>
    </div>
</section>

<!-- Rooms Catalog Section (FR02, FR05) -->
<section id="kamar" class="py-20 bg-bglight">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Live Filter -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-10 gap-6">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                    Katalog Kamar
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-textmain mt-2">Daftar Pilihan Kamar KosKu</h2>
                <p class="text-xs sm:text-sm text-textmuted mt-1">Pilih kamar yang sesuai dengan preferensi, fasilitas, dan anggaran bulanan Anda.</p>
            </div>
            
            <!-- Search & Filters -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Search Box -->
                <div class="relative min-w-[240px]">
                    <input type="text" id="kamarSearchInput" onkeyup="filterKamar()" placeholder="Cari nomor kamar..." class="w-full text-xs pl-9 pr-4 py-2.5 rounded-xl border border-lineborder bg-surface text-textmain focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary shadow-sm transition-all">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-slate-400"></i>
                </div>

                <!-- Category Tabs -->
                <div class="flex items-center gap-1 bg-surface p-1 rounded-xl border border-lineborder shadow-sm text-xs font-bold overflow-x-auto">
                    <button type="button" onclick="setKamarFilter('all')" class="filter-tab-btn px-3 py-1.5 rounded-lg bg-secondary text-white transition-all whitespace-nowrap" data-type="all">Semua</button>
                    <button type="button" onclick="setKamarFilter('VIP')" class="filter-tab-btn px-3 py-1.5 rounded-lg text-textmuted hover:bg-bglight transition-all whitespace-nowrap" data-type="VIP">VIP</button>
                    <button type="button" onclick="setKamarFilter('Reguler')" class="filter-tab-btn px-3 py-1.5 rounded-lg text-textmuted hover:bg-bglight transition-all whitespace-nowrap" data-type="Reguler">Reguler</button>
                    <button type="button" onclick="setKamarFilter('Hemat')" class="filter-tab-btn px-3 py-1.5 rounded-lg text-textmuted hover:bg-bglight transition-all whitespace-nowrap" data-type="Hemat">Hemat</button>
                    <button type="button" onclick="setKamarFilter('kosong_only')" class="filter-tab-btn px-3 py-1.5 rounded-lg text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition-all whitespace-nowrap" data-type="kosong_only">Siap Huni</button>
                </div>
            </div>
        </div>

        <!-- Rooms Grid -->
        <div id="roomsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($allKamar as $km)
                @php 
                    $isAvailable = strtolower($km->status_kamar) === 'kosong';
                    $tipe = $km->tipe_kamar ?? 'Standar';
                @endphp
                <div class="kamar-card bg-surface rounded-3xl border border-lineborder shadow-soft hover:shadow-card hover:border-secondary/30 transition-all flex flex-col justify-between group overflow-hidden"
                     data-nomor="{{ strtolower($km->nomor_kamar) }}"
                     data-tipe="{{ $tipe }}"
                     data-status="{{ strtolower($km->status_kamar) }}"
                     data-harga="{{ $km->harga_kamar }}">
                    <div>
                        <!-- Room Photo / Hero -->
                        <div class="relative h-56 bg-slate-100 overflow-hidden">
                            @if ($km->foto && file_exists(public_path('storage/' . $km->foto)))
                                <img src="{{ asset('storage/' . $km->foto) }}" alt="Kamar {{ $km->nomor_kamar }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-slate-100 via-blue-50 to-slate-200 text-slate-400">
                                    <i class="fa-solid fa-bed text-5xl mb-2 text-slate-300"></i>
                                    <span class="text-xs font-semibold text-slate-400">KosKu Premium Room</span>
                                </div>
                            @endif

                            <!-- Badges Overlay -->
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 rounded-xl text-xs font-black bg-surface/95 text-primary shadow-sm border border-lineborder">
                                    Kamar {{ $km->nomor_kamar }}
                                </span>
                            </div>
                            <div class="absolute top-3 right-3">
                                {!! statusKamarBadge($km->status_kamar) !!}
                            </div>
                            <div class="absolute bottom-3 left-3">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-primary/85 backdrop-blur-md text-white border border-white/10">
                                    Tipe {{ $tipe }}
                                </span>
                            </div>
                        </div>

                        <!-- Room Description Content -->
                        <div class="p-6 space-y-4">
                            <div class="flex items-baseline justify-between border-b border-lineborder/80 pb-3.5">
                                <span class="text-xs text-textmuted font-medium">Tarif Sewa:</span>
                                <div>
                                    <span class="text-2xl font-black text-secondary">{{ rupiah($km->harga_kamar) }}</span>
                                    <span class="text-xs text-textmuted">/ bln</span>
                                </div>
                            </div>

                            <div>
                                <span class="text-[11px] font-bold text-textmuted uppercase tracking-wider block mb-1">Fasilitas Ruangan:</span>
                                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $km->fasilitas ?: 'Kasur springbed, lemari pakaian, meja belajar, WiFi internet gratis.' }}
                                </p>
                            </div>

                            @if ($km->keterangan)
                                <div class="p-2.5 bg-bglight rounded-xl border border-lineborder">
                                    <p class="text-[11px] text-textmuted italic">"{{ $km->keterangan }}"</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Room Actions -->
                    <div class="p-6 pt-0">
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" onclick='openDetailModal(@json($km))' class="w-full py-2.5 bg-bglight hover:bg-slate-200/80 text-textmain text-xs font-bold rounded-xl border border-lineborder transition-all flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-circle-info text-secondary"></i>
                                <span>Detail Kamar</span>
                            </button>
                            
                            @if ($isAvailable)
                                <button type="button" onclick='openBookingModal(@json($km))' class="w-full py-2.5 bg-secondary hover:bg-secondary-dark active:scale-[0.99] text-white text-xs font-bold rounded-xl shadow-md shadow-secondary/30 transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-calendar-check text-xs"></i>
                                    <span>Booking Unit</span>
                                </button>
                            @else
                                <button disabled class="w-full py-2.5 bg-slate-100 text-slate-400 text-xs font-semibold rounded-xl cursor-not-allowed flex items-center justify-center gap-1.5 border border-slate-200">
                                    <i class="fa-solid fa-lock text-[10px]"></i>
                                    <span>{{ $km->status_kamar }}</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- No rooms empty state -->
        <div id="noRoomsMessage" class="hidden text-center py-16 bg-surface rounded-3xl border border-lineborder shadow-sm mt-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-bglight text-slate-300 flex items-center justify-center text-3xl mb-3">
                <i class="fa-solid fa-bed"></i>
            </div>
            <p class="text-base font-bold text-textmain">Tidak ada kamar yang cocok</p>
            <p class="text-xs text-textmuted mt-1 max-w-sm mx-auto">Silakan coba nomor kamar lain atau reset tab kategori pilihan Anda.</p>
        </div>

    </div>
</section>

<!-- Facilities Highlight Section -->
<section id="fasilitas" class="py-20 bg-surface border-b border-lineborder">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                Fasilitas Hunian
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-textmain mt-2">Kenyamanan Maksimal Penghuni</h2>
            <p class="text-xs sm:text-sm text-textmuted mt-2">Disediakan fasilitas pendukung lengkap untuk kenyamanan belajar, istirahat, dan bersosialisasi.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-100 text-secondary flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-wifi"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">WiFi Fiber Optic</h4>
                <p class="text-xs text-textmuted mt-1">Akses internet stabil tanpa FUP 24 jam</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-shower"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">Kamar Mandi Bersih</h4>
                <p class="text-xs text-textmuted mt-1">Sanitasi terawat dengan opsi water heater</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-video"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">CCTV & Keamanan</h4>
                <p class="text-xs text-textmuted mt-1">Pengawasan 24 jam dan akses kunci gerbang</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">Parkir Luas</h4>
                <p class="text-xs text-textmuted mt-1">Area parkir motor & mobil beratap aman</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-kitchen-set"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">Dapur Bersama</h4>
                <p class="text-xs text-textmuted mt-1">Lengkap dengan kompor gas & kulkas umum</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-faucet-drip"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">Air Bersih Jernih</h4>
                <p class="text-xs text-textmuted mt-1">Pasokan air sumur bor dan filter higienis</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-teal-100 text-teal-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-shirt"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">Area Jemur Beratap</h4>
                <p class="text-xs text-textmuted mt-1">Pakaian aman dari hujan dengan sirkulasi udara baik</p>
            </div>

            <div class="p-6 rounded-2xl bg-bglight border border-lineborder text-center hover:shadow-soft transition-all">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-plug-circle-bolt"></i>
                </div>
                <h4 class="font-bold text-sm text-textmain">Listrik Stabil</h4>
                <p class="text-xs text-textmuted mt-1">Token mandiri per kamar / include fasilitas</p>
            </div>
        </div>
    </div>
</section>

<!-- How to Book Guide Section -->
<section id="cara-booking" class="py-20 bg-bglight border-b border-lineborder">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                Alur Praktis
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-textmain mt-2">Cara Booking Kamar di KosKu</h2>
            <p class="text-xs sm:text-sm text-textmuted mt-2">Hanya butuh 4 langkah mudah untuk memastikan kamar impian Anda siap dihuni.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
            <!-- Step 1 -->
            <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft relative text-center">
                <div class="w-12 h-12 rounded-2xl bg-primary text-white font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-md">
                    1
                </div>
                <h4 class="font-bold text-sm text-textmain mb-1.5">Pilih Kamar</h4>
                <p class="text-xs text-textmuted leading-relaxed">Cek katalog kamar kosong dan pilih tipe kamar yang Anda sukai.</p>
            </div>

            <!-- Step 2 -->
            <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft relative text-center">
                <div class="w-12 h-12 rounded-2xl bg-secondary text-white font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-md">
                    2
                </div>
                <h4 class="font-bold text-sm text-textmain mb-1.5">Isi Data & Kirim DP</h4>
                <p class="text-xs text-textmuted leading-relaxed">Lengkapi formulir booking dan upload bukti transfer uang muka (DP).</p>
            </div>

            <!-- Step 3 -->
            <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft relative text-center">
                <div class="w-12 h-12 rounded-2xl bg-accent text-primary font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-md">
                    3
                </div>
                <h4 class="font-bold text-sm text-textmain mb-1.5">Verifikasi Admin</h4>
                <p class="text-xs text-textmuted leading-relaxed">Pengelola memverifikasi DP dan Anda menerima notifikasi WhatsApp resmi.</p>
            </div>

            <!-- Step 4 -->
            <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft relative text-center">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white font-black text-lg flex items-center justify-center mx-auto mb-4 shadow-md">
                    4
                </div>
                <h4 class="font-bold text-sm text-textmain mb-1.5">Check-In Kamar</h4>
                <p class="text-xs text-textmuted leading-relaxed">Datang sesuai tanggal rencana masuk dan kunci kamar siap diserahkan.</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Accordion Section -->
<section id="faq" class="py-20 bg-surface border-b border-lineborder">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
                Bantuan & Informasi
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-textmain mt-2">Pertanyaan Umum (FAQ)</h2>
            <p class="text-xs sm:text-sm text-textmuted mt-2">Hal-hal yang sering ditanyakan oleh calon penghuni mengenai tata tertib dan sistem sewa.</p>
        </div>

        <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <div class="rounded-2xl border border-lineborder bg-bglight p-5 transition-all">
                <button type="button" onclick="toggleFaq(this)" class="w-full flex items-center justify-between text-left font-bold text-sm text-textmain">
                    <span>Berapa minimal uang muka (DP) untuk memesan kamar?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-secondary transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden mt-3 pt-3 border-t border-lineborder text-xs text-textmuted leading-relaxed">
                    Uang muka minimal adalah sebesar Rp 100.000 atau sesuai ketentuan yang tertera pada formulir pemesanan. Uang muka ini berfungsi sebagai pengikat kamar agar tidak dialihkan ke calon penghuni lain.
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="rounded-2xl border border-lineborder bg-bglight p-5 transition-all">
                <button type="button" onclick="toggleFaq(this)" class="w-full flex items-center justify-between text-left font-bold text-sm text-textmain">
                    <span>Apakah saya wajib memiliki akun sebelum melakukan booking?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-secondary transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden mt-3 pt-3 border-t border-lineborder text-xs text-textmuted leading-relaxed">
                    Ya, untuk kenyamanan verifikasi dan kemudahan memantau histori sewa, Anda dapat mendaftar dengan akun email atau login instan menggunakan akun Google dan Apple.
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="rounded-2xl border border-lineborder bg-bglight p-5 transition-all">
                <button type="button" onclick="toggleFaq(this)" class="w-full flex items-center justify-between text-left font-bold text-sm text-textmain">
                    <span>Bagaimana jika permohonan booking saya ditolak?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-secondary transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden mt-3 pt-3 border-t border-lineborder text-xs text-textmuted leading-relaxed">
                    Jika ditolak (misalnya karena bukti transfer buram atau tidak valid), admin akan mencantumkan catatan penolakan dan Anda akan mendapatkan pemberitahuan resmi via WhatsApp. Anda dapat menghubungi pengelola untuk klarifikasi.
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="rounded-2xl border border-lineborder bg-bglight p-5 transition-all">
                <button type="button" onclick="toggleFaq(this)" class="w-full flex items-center justify-between text-left font-bold text-sm text-textmain">
                    <span>Kapan batas jatuh tempo pembayaran sewa setiap bulannya?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-secondary transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden mt-3 pt-3 border-t border-lineborder text-xs text-textmuted leading-relaxed">
                    Jatuh tempo sewa dihitung berdasarkan tanggal masuk awal Anda. Sistem notifikasi WhatsApp kami akan mengirimkan pengingat otomatis 3 hari sebelum tanggal jatuh tempo.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Kamar Lengkap -->
<div id="detailModal" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4" onclick="closeDetailModal()">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3.5 border-b border-lineborder">
            <div>
                <h3 id="detail_nomor" class="text-xl font-black text-textmain">Kamar ...</h3>
                <span id="detail_tipe" class="text-xs font-bold text-secondary">Tipe ...</span>
            </div>
            <button onclick="closeDetailModal()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="mt-4 space-y-4">
            <div id="detail_imgContainer" class="h-60 rounded-2xl overflow-hidden bg-bglight shadow-inner">
                <img id="detail_img" src="" alt="Foto Kamar" class="w-full h-full object-cover">
            </div>

            <div class="flex items-baseline justify-between p-4 bg-bglight rounded-2xl border border-lineborder">
                <span class="text-xs text-textmuted font-semibold">Tarif Sewa Bulanan:</span>
                <span id="detail_harga" class="text-2xl font-black text-secondary">Rp ...</span>
            </div>

            <div>
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-textmain mb-2">Fasilitas Lengkap Kamar:</h4>
                <div id="detail_fasilitas" class="text-xs text-slate-700 bg-blue-50/70 border border-blue-100 rounded-2xl p-4 leading-relaxed">
                    ...
                </div>
            </div>

            <div id="detail_keteranganBox">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-textmain mb-1">Catatan Tambahan:</h4>
                <p id="detail_keterangan" class="text-xs text-textmuted italic">"..."</p>
            </div>

            <div class="pt-3 border-t border-lineborder flex items-center justify-between gap-3">
                <button type="button" onclick="closeDetailModal()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Tutup</button>
                <div id="detail_bookingBtnContainer"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Booking Kamar Online (FR05) -->
<div id="bookingModal" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-lg font-black text-textmain">Form Pemesanan Kamar (DP)</h3>
                <p class="text-xs text-textmuted mt-0.5">Konfirmasi identitas pemesan & lampirkan bukti transfer uang muka</p>
            </div>
            <button onclick="closeBookingModal()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('public.booking') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" id="modal_idKamar" name="kamar_id">

            <!-- Selected Room Banner -->
            <div class="p-4 bg-blue-50/80 rounded-2xl border border-blue-200/70 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold text-secondary uppercase tracking-wider block">Kamar Pilihan:</span>
                    <span id="modal_kamarLabel" class="text-base font-black text-primary">Kamar ...</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] text-textmuted font-medium block">Tarif per Bulan:</span>
                    <span id="modal_hargaLabel" class="text-base font-black text-secondary">Rp ...</span>
                </div>
            </div>

            @if (Auth::guard('penyewa')->check())
                @php $currentPenyewa = Auth::guard('penyewa')->user(); @endphp
                <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between text-xs text-emerald-900">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>Akun Masuk: <strong>{{ $currentPenyewa->nama_penyewa }}</strong></span>
                    </div>
                    <span class="text-[10px] bg-emerald-200 text-emerald-800 font-bold px-2 py-0.5 rounded-full">Penyewa Terverifikasi</span>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Nama Lengkap Pemesan <span class="text-rose-500">*</span></label>
                <input type="text" id="modal_namaPemesan" name="nama_pemesan" required value="{{ Auth::guard('penyewa')->user()->nama_penyewa ?? '' }}" placeholder="Contoh: Muhammad Ihsan" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">No. WhatsApp Aktif <span class="text-rose-500">*</span></label>
                    <input type="text" id="modal_noTelepon" name="no_telepon" required value="{{ Auth::guard('penyewa')->user()->no_telepon ?? '' }}" placeholder="081234567890" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    <span class="text-[10px] text-textmuted mt-1 block">Notifikasi persetujuan dikirim ke WA ini</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Rencana Tanggal Masuk <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_rencana_masuk" required value="{{ date('Y-m-d', strtotime('+3 days')) }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <!-- Transfer Info & Proof Upload -->
            <div class="p-4 bg-bglight rounded-2xl border border-lineborder space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-textmain">Rekening Pembayaran Uang Muka (DP)</span>
                    <span class="text-[11px] text-secondary font-bold">Min. Rp 100.000</span>
                </div>

                @php $rekeningKos = $settings['no_rekening'] ?? 'BCA 1234-567-890 a/n KosKu'; @endphp
                <div class="text-xs text-textmain bg-surface p-3.5 rounded-xl border border-lineborder flex items-center justify-between">
                    <div>
                        <p class="text-[10px] text-textmuted uppercase tracking-wider font-semibold">Tujuan Rekening Pengelola:</p>
                        <strong class="text-secondary font-bold text-xs" id="rekeningVal">{{ $rekeningKos }}</strong>
                    </div>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $rekeningKos }}'); Swal.fire({toast:true, position:'top-end', icon:'success', title:'Nomor rekening disalin!', showConfirmButton:false, timer:1500});" class="text-secondary hover:text-secondary-dark text-xs font-bold flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-blue-50 border border-blue-200">
                        <i class="fa-regular fa-copy"></i> Salin
                    </button>
                </div>

                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Jumlah DP Ditransfer (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="jumlah_dp" required placeholder="Contoh: 200000" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>

                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Unggah Bukti Transfer DP (Foto/Screenshot) <span class="text-rose-500">*</span></label>
                    <input type="file" name="bukti_bayar" required accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Pertanyaan atau kebutuhan khusus pemesan..." class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeBookingModal()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Kirim Permohonan Booking</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Floating WhatsApp Widget -->
@php
    $floatingWa = $settings['no_wa_admin'] ?? '6281234567890';
    $cleanFloatingWa = preg_replace('/[^0-9]/', '', $floatingWa);
    if (str_starts_with($cleanFloatingWa, '0')) $cleanFloatingWa = '62' . substr($cleanFloatingWa, 1);
@endphp
<div class="fixed bottom-6 right-6 z-40">
    <a href="https://api.whatsapp.com/send?phone={{ $cleanFloatingWa }}&text=Halo%20Admin%20KosKu,%20saya%20ingin%20bertanya%20mengenai%20ketersediaan%20kamar%20kos" target="_blank" class="flex items-center gap-2.5 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full shadow-2xl hover:scale-105 transition-all text-xs font-bold border-2 border-white/20" title="Hubungi Kami via WhatsApp">
        <i class="fa-brands fa-whatsapp text-xl"></i>
        <span class="hidden sm:inline">Tanya Admin KosKu</span>
    </a>
</div>

<script>
    const isPenyewaLoggedIn = @json(Auth::guard('penyewa')->check());
    const penyewaData = @json(Auth::guard('penyewa')->user());
    let currentFilterType = 'all';

    function setKamarFilter(type) {
        currentFilterType = type;
        document.querySelectorAll('.filter-tab-btn').forEach(btn => {
            if (btn.getAttribute('data-type') === type) {
                btn.classList.add('bg-secondary', 'text-white');
                btn.classList.remove('text-textmuted', 'text-emerald-700', 'bg-emerald-50');
            } else {
                btn.classList.remove('bg-secondary', 'text-white');
                if (btn.getAttribute('data-type') === 'kosong_only') {
                    btn.classList.add('text-emerald-700', 'bg-emerald-50');
                } else {
                    btn.classList.add('text-textmuted');
                }
            }
        });
        filterKamar();
    }

    function filterKamar() {
        const query = document.getElementById('kamarSearchInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.kamar-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const nomor = card.getAttribute('data-nomor') || '';
            const tipe = card.getAttribute('data-tipe') || '';
            const status = card.getAttribute('data-status') || '';

            const matchQuery = nomor.includes(query) || tipe.toLowerCase().includes(query);
            let matchType = true;

            if (currentFilterType === 'kosong_only') {
                matchType = status === 'kosong';
            } else if (currentFilterType !== 'all') {
                matchType = tipe.toLowerCase() === currentFilterType.toLowerCase();
            }

            if (matchQuery && matchType) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        const noMsg = document.getElementById('noRoomsMessage');
        if (noMsg) {
            if (visibleCount === 0) {
                noMsg.classList.remove('hidden');
            } else {
                noMsg.classList.add('hidden');
            }
        }
    }

    function toggleFaq(btn) {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('i');
        content.classList.toggle('hidden');
        if (content.classList.contains('hidden')) {
            icon.classList.remove('rotate-180');
        } else {
            icon.classList.add('rotate-180');
        }
    }

    function openDetailModal(km) {
        document.getElementById('detail_nomor').innerText = 'Kamar ' + km.nomor_kamar;
        document.getElementById('detail_tipe').innerText = 'Tipe: ' + (km.tipe_kamar || 'Standar') + ' • Status: ' + km.status_kamar;
        
        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        document.getElementById('detail_harga').innerText = formatter.format(km.harga_kamar) + ' / bulan';
        document.getElementById('detail_fasilitas').innerText = km.fasilitas || 'Kasur Springbed, Lemari pakaian, Meja belajar, WiFi gratis.';
        
        if (km.keterangan) {
            document.getElementById('detail_keteranganBox').classList.remove('hidden');
            document.getElementById('detail_keterangan').innerText = `"${km.keterangan}"`;
        } else {
            document.getElementById('detail_keteranganBox').classList.add('hidden');
        }

        const imgContainer = document.getElementById('detail_imgContainer');
        const img = document.getElementById('detail_img');
        if (km.foto) {
            img.src = '/storage/' + km.foto;
            imgContainer.classList.remove('hidden');
        } else {
            imgContainer.classList.add('hidden');
        }

        const btnContainer = document.getElementById('detail_bookingBtnContainer');
        if (km.status_kamar.toLowerCase() === 'kosong') {
            btnContainer.innerHTML = `
                <button type="button" onclick='closeDetailModal(); openBookingModal(${JSON.stringify(km)})' class="px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white rounded-xl text-xs font-bold shadow-md transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Booking Kamar Ini</span>
                </button>
            `;
        } else {
            btnContainer.innerHTML = `
                <button disabled class="px-4 py-2.5 bg-slate-100 text-slate-400 rounded-xl text-xs font-bold cursor-not-allowed border border-slate-200">
                    Kamar ${km.status_kamar}
                </button>
            `;
        }

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    function openBookingModal(kamar) {
        if (!isPenyewaLoggedIn) {
            Swal.fire({
                title: 'Masuk / Daftar Akun',
                text: 'Untuk menjamin keamanan pemesanan kamar dan pencatatan kwitansi, silakan masuk ke akun penyewa Anda atau daftar akun baru.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-right-to-bracket mr-1"></i> Masuk (Login)',
                cancelButtonText: '<i class="fa-solid fa-user-plus mr-1"></i> Buat Akun Baru',
                confirmButtonColor: '#2563EB',
                cancelButtonColor: '#142B4A',
                showCloseButton: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('penyewa.login') }}";
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.href = "{{ route('penyewa.register') }}";
                }
            });
            return;
        }

        document.getElementById('modal_idKamar').value = kamar.id;
        document.getElementById('modal_kamarLabel').innerText = 'Kamar ' + kamar.nomor_kamar + ' (Tipe ' + (kamar.tipe_kamar || 'Standar') + ')';
        
        if (penyewaData) {
            const namaInput = document.getElementById('modal_namaPemesan');
            const noTelpInput = document.getElementById('modal_noTelepon');
            if (namaInput && !namaInput.value) namaInput.value = penyewaData.nama_penyewa || '';
            if (noTelpInput && !noTelpInput.value) noTelpInput.value = penyewaData.no_telepon || '';
        }

        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        document.getElementById('modal_hargaLabel').innerText = formatter.format(kamar.harga_kamar);
        
        document.getElementById('bookingModal').classList.remove('hidden');
    }

    function closeBookingModal() {
        document.getElementById('bookingModal').classList.add('hidden');
    }
</script>
@endsection
