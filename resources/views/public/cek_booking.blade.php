@extends('layouts.public', ['title' => 'Lacak Status Pemesanan Kamar'])

@section('content')
<div class="max-w-4xl w-full mx-auto px-4 py-16">
    <div class="text-center mb-10">
        <span class="text-xs font-black uppercase tracking-widest text-secondary bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200">
            Pengecekan Permohonan
        </span>
        <h1 class="text-2xl sm:text-4xl font-black text-textmain mt-3">Lacak Status Pemesanan Kamar (DP)</h1>
        <p class="text-xs sm:text-sm text-textmuted mt-2 max-w-lg mx-auto leading-relaxed">
            Masukkan nomor WhatsApp, nama lengkap, atau ID booking yang Anda gunakan saat mengajukan permohonan reservasi kamar kos.
        </p>
    </div>

    <!-- Search Bar Card -->
    <form method="GET" action="{{ route('public.cek_booking') }}" class="bg-surface p-3 sm:p-4 rounded-3xl shadow-card border border-lineborder flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-10">
        <div class="flex items-center gap-3 flex-1 px-3">
            <i class="fa-solid fa-magnifying-glass text-secondary text-base"></i>
            <input type="text" name="cari" value="{{ $cari }}" required placeholder="Ketik nomor WA, nama pemesan, atau ID booking (contoh: 08123456789)..." class="w-full text-xs sm:text-sm py-2 focus:outline-none text-textmain placeholder-slate-400 font-medium bg-transparent">
        </div>
        <button type="submit" class="px-7 py-3 bg-secondary hover:bg-secondary-dark text-white rounded-2xl text-xs font-bold shadow-md shadow-secondary/30 transition-all flex items-center justify-center gap-2 whitespace-nowrap active:scale-95">
            <span>Cari Status Booking</span>
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </button>
    </form>

    <!-- Results Display -->
    @if (!empty($cari))
        @if ($hasil->isEmpty())
            <div class="bg-surface rounded-3xl border border-lineborder p-12 text-center text-textmuted shadow-soft">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-bglight flex items-center justify-center text-slate-400 text-3xl mb-4 border border-lineborder">
                    <i class="fa-solid fa-circle-question text-secondary/60"></i>
                </div>
                <h3 class="text-base font-bold text-textmain">Data pemesanan tidak ditemukan</h3>
                <p class="text-xs text-textmuted mt-1.5 max-w-md mx-auto leading-relaxed">
                    Pastikan nomor WhatsApp atau nama yang Anda masukkan sesuai saat melakukan pengisian formulir booking kamar.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('public.home') }}#kamar" class="px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white text-xs font-bold rounded-xl transition-all shadow-md">
                        Lihat Katalog Kamar
                    </a>
                    <a href="{{ route('public.cek_booking') }}" class="px-5 py-2.5 bg-bglight hover:bg-slate-200 text-textmain text-xs font-semibold rounded-xl border border-lineborder transition-all">
                        Reset Pencarian
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-6">
                <div class="flex items-center justify-between text-xs text-textmuted px-1">
                    <span>Ditemukan <strong class="text-textmain">{{ $hasil->count() }}</strong> riwayat permohonan reservasi kamar:</span>
                </div>

                @foreach ($hasil as $h)
                    <div class="bg-surface rounded-3xl border border-lineborder p-6 sm:p-8 shadow-soft space-y-5 hover:shadow-card hover:border-secondary/30 transition-all">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-lineborder gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-secondary border border-blue-200 flex items-center justify-center font-black text-sm">
                                    #{{ $h->id }}
                                </div>
                                <div>
                                    <h3 class="text-base font-black text-textmain">{{ $h->nama_pemesan }}</h3>
                                    <p class="text-xs text-textmuted flex items-center gap-2 mt-0.5">
                                        <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                                        <span>{{ $h->no_telepon }}</span>
                                        <span>•</span>
                                        <span>Diajukan: {{ tanggalIndo($h->tanggal_booking) }}</span>
                                    </p>
                                </div>
                            </div>
                            <div>
                                {!! statusBookingBadge($h->status_booking) !!}
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 text-xs">
                            <div class="p-3.5 bg-bglight rounded-2xl border border-lineborder">
                                <span class="text-textmuted block text-[11px] mb-0.5">Kamar Dipesan:</span>
                                <span class="font-bold text-textmain text-sm">Kamar {{ $h->kamar->nomor_kamar ?? '-' }}</span>
                                <span class="text-[10px] text-textmuted block">Tipe {{ $h->kamar->tipe_kamar ?? 'Standar' }}</span>
                            </div>

                            <div class="p-3.5 bg-bglight rounded-2xl border border-lineborder">
                                <span class="text-textmuted block text-[11px] mb-0.5">Tarif Bulanan:</span>
                                <span class="font-black text-secondary text-sm">{{ $h->kamar ? rupiah($h->kamar->harga_kamar) : '-' }}</span>
                                <span class="text-[10px] text-textmuted block">per bulan</span>
                            </div>

                            <div class="p-3.5 bg-emerald-50/70 rounded-2xl border border-emerald-200">
                                <span class="text-emerald-800 block text-[11px] mb-0.5 font-medium">Uang Muka (DP):</span>
                                <span class="font-black text-emerald-700 text-sm">{{ rupiah($h->jumlah_dp) }}</span>
                                <span class="text-[10px] text-emerald-600 block">Tercatat di sistem</span>
                            </div>

                            <div class="p-3.5 bg-bglight rounded-2xl border border-lineborder">
                                <span class="text-textmuted block text-[11px] mb-0.5">Rencana Masuk:</span>
                                <span class="font-bold text-textmain text-sm">{{ tanggalIndo($h->tanggal_rencana_masuk) }}</span>
                                <span class="text-[10px] text-textmuted block">Masa sewa mulai</span>
                            </div>
                        </div>

                        <!-- Status Description Card -->
                        <div class="p-4 rounded-2xl text-xs {{ $h->status_booking === 'Disetujui' ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : ($h->status_booking === 'Menunggu Verifikasi' ? 'bg-amber-50 border border-amber-200 text-amber-900' : 'bg-rose-50 border border-rose-200 text-rose-900') }}">
                            @if ($h->status_booking === 'Disetujui')
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-circle-check text-emerald-600 text-base mt-0.5 flex-shrink-0"></i>
                                    <div class="space-y-1">
                                        <p class="font-bold text-emerald-900">Permohonan Booking Telah Disetujui!</p>
                                        <p class="text-[11px] text-emerald-800 leading-relaxed">
                                            Uang Muka (DP) telah diverifikasi sah oleh admin kos. Kamar Anda sudah dikunci. Silakan masuk ke Portal Penyewa untuk mengakses data sewa dan kwitansi resmi.
                                        </p>
                                    </div>
                                </div>
                            @elseif ($h->status_booking === 'Menunggu Verifikasi')
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-hourglass-half text-amber-600 text-base mt-0.5 flex-shrink-0"></i>
                                    <div class="space-y-1">
                                        <p class="font-bold text-amber-900">Dalam Antrean Verifikasi Pengelola</p>
                                        <p class="text-[11px] text-amber-800 leading-relaxed">
                                            Bukti transfer DP Anda sedang diverifikasi oleh admin. Pemberitahuan status persetujuan akan langsung dikirim via WhatsApp Gateway otomatis.
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-circle-xmark text-rose-600 text-base mt-0.5 flex-shrink-0"></i>
                                    <div class="space-y-1">
                                        <p class="font-bold text-rose-900">Permohonan Booking Belum Disetujui</p>
                                        <p class="text-[11px] text-rose-800 leading-relaxed">
                                            Mohon maaf, permohonan booking kamar ini belum dapat disetujui pengelola kos. Silakan periksa catatan admin atau hubungi layanan bantuan kami.
                                        </p>
                                    </div>
                                </div>
                            @endif

                            @if ($h->catatan_admin)
                                <div class="mt-3 pt-2.5 border-t border-black/10 text-[11px]">
                                    <span class="font-bold block text-textmain">Catatan Pengelola:</span>
                                    <p class="italic text-slate-700 mt-0.5">"{{ $h->catatan_admin }}"</p>
                                </div>
                            @endif
                        </div>

                        <!-- Card Action Footer -->
                        <div class="pt-2 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div>
                                @if ($h->bukti_bayar && file_exists(public_path('storage/' . $h->bukti_bayar)))
                                    <button type="button" onclick="previewBukti('{{ asset('storage/' . $h->bukti_bayar) }}')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-bglight hover:bg-slate-200 text-textmain font-bold border border-lineborder transition-colors">
                                        <i class="fa-solid fa-image text-secondary"></i>
                                        <span>Lihat Bukti Transfer DP</span>
                                    </button>
                                @endif
                            </div>

                            <div>
                                @if ($h->status_booking === 'Disetujui')
                                    @if (Auth::guard('penyewa')->check())
                                        <a href="{{ route('penyewa.dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-secondary hover:bg-secondary-dark text-white rounded-xl font-bold shadow-md shadow-secondary/30 transition-all">
                                            <i class="fa-solid fa-table-columns"></i>
                                            <span>Buka Dashboard Penyewa</span>
                                        </a>
                                    @else
                                        <a href="{{ route('penyewa.login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-light text-white rounded-xl font-bold shadow-md transition-all">
                                            <i class="fa-solid fa-right-to-bracket text-accent"></i>
                                            <span>Masuk ke Akun Penyewa</span>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>

<!-- Modal Preview Bukti Gambar -->
<div id="modalPreview" class="fixed inset-0 bg-primary/80 backdrop-blur-md z-50 hidden flex items-center justify-center p-4" onclick="closePreview()">
    <div class="relative max-w-lg w-full max-h-[85vh] bg-surface rounded-3xl overflow-hidden p-4 shadow-2xl border border-lineborder" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-lineborder">
            <h4 class="text-xs font-bold text-textmain">Bukti Pembayaran Uang Muka (DP)</h4>
            <button onclick="closePreview()" class="w-7 h-7 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <img id="previewImg" src="" alt="Bukti Transfer DP" class="w-full h-auto max-h-[70vh] object-contain rounded-2xl bg-bglight">
    </div>
</div>

<script>
    function previewBukti(url) {
        document.getElementById('previewImg').src = url;
        document.getElementById('modalPreview').classList.remove('hidden');
    }
    function closePreview() {
        document.getElementById('modalPreview').classList.add('hidden');
    }
</script>
@endsection
