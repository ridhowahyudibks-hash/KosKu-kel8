@extends('layouts.app', ['title' => 'Ringkasan Dashboard'])

@section('content')
<div class="space-y-7">
    <!-- Welcome SaaS Banner -->
    <div data-aos="fade-up" class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-primary-light to-secondary p-7 sm:p-9 text-white shadow-card border border-primary-light/50">
        <!-- Background Ambient Glow -->
        <div class="absolute -top-20 -right-20 w-80 h-80 bg-accent/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold bg-white/10 text-accent border border-white/20 mb-3.5 backdrop-blur-md">
                <i class="fa-solid fa-sparkles text-accent"></i>
                <span>Panel Manajemen Kos Griya Putri Berkat Yakin</span>
            </div>
            
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                Halo, {{ Auth::user()->name }} 👋
            </h2>
            
            <p class="mt-2 text-xs sm:text-sm text-slate-200 leading-relaxed font-normal">
                Kelola status ketersediaan unit kamar, tinjau permohonan booking masuk, pantau pemasukan sewa bulanan, dan kelola komunikasi WhatsApp penghuni secara tersentralisasi.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.booking.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface text-primary hover:bg-slate-100 text-xs font-bold rounded-xl shadow-md transition-all active:scale-95">
                    <i class="fa-solid fa-calendar-check text-secondary"></i>
                    <span>Verifikasi Booking ({{ $pendingBooking }})</span>
                </a>
                
                <a href="{{ route('admin.pembayaran.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-bold rounded-xl backdrop-blur-md transition-all active:scale-95">
                    <i class="fa-solid fa-money-bill-wave text-accent"></i>
                    <span>Catat Pembayaran Sewa</span>
                </a>

                <a href="{{ route('admin.transaksi.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-bold rounded-xl backdrop-blur-md transition-all active:scale-95">
                    <i class="fa-solid fa-receipt text-emerald-400"></i>
                    <span>Tambah Transaksi Kas</span>
                </a>
            </div>
        </div>

        <div class="absolute right-0 bottom-0 translate-x-10 translate-y-10 opacity-10 pointer-events-none hidden md:block">
            <i class="fa-solid fa-house-chimney text-[240px]"></i>
        </div>
    </div>

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Metric 1: Total Kamar -->
        <div data-aos="fade-up" data-aos-delay="50" class="bg-surface p-5 sm:p-6 rounded-2xl border border-lineborder shadow-soft hover:shadow-card hover:border-secondary/30 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Total Kapasitas</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-lg">
                    <i class="fa-solid fa-bed"></i>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-black text-textmain">{{ $statsKamar['total'] }}</span>
                <span class="text-xs font-semibold text-textmuted">Unit Kamar</span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs pt-3 border-t border-lineborder">
                <span class="text-emerald-600 font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> {{ $statsKamar['kosong'] }} Kosong
                </span>
                <span class="text-secondary font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-secondary"></span> {{ $statsKamar['terisi'] }} Terisi
                </span>
                <span class="text-amber-500 font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> {{ $statsKamar['booking'] }} Book
                </span>
            </div>
        </div>

        <!-- Metric 2: Penyewa Aktif & Okupansi -->
        <div data-aos="fade-up" data-aos-delay="120" class="bg-surface p-5 sm:p-6 rounded-2xl border border-lineborder shadow-soft hover:shadow-card hover:border-secondary/30 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Penghuni Aktif</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-black text-textmain">{{ $totalPenyewa }}</span>
                <span class="text-xs font-semibold text-textmuted">Orang Penghuni</span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs pt-3 border-t border-lineborder text-textmuted">
                <span>Tingkat Okupansi:</span>
                @php 
                    $occupancyRate = $statsKamar['total'] > 0 ? round(($statsKamar['terisi'] / $statsKamar['total']) * 100) : 0;
                @endphp
                <span class="font-black text-textmain flex items-center gap-1">
                    {{ $occupancyRate }}% 
                    <i class="fa-solid fa-chart-line text-emerald-500 text-[10px]"></i>
                </span>
            </div>
        </div>

        <!-- Metric 3: Saldo Kas Bersih -->
        <div data-aos="fade-up" data-aos-delay="190" class="bg-surface p-5 sm:p-6 rounded-2xl border border-lineborder shadow-soft hover:shadow-card hover:border-secondary/30 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Saldo Kas Operasional</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-2xl sm:text-2xl font-black text-emerald-600 tracking-tight">{{ rupiah($summaryKeuangan['saldo']) }}</span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs pt-3 border-t border-lineborder text-textmuted">
                <span class="text-emerald-700 font-semibold text-[11px] truncate">In: {{ rupiah($summaryKeuangan['pemasukan']) }}</span>
                <span class="text-rose-600 font-semibold text-[11px] truncate">Out: {{ rupiah($summaryKeuangan['pengeluaran']) }}</span>
            </div>
        </div>

        <!-- Metric 4: Booking Masuk Menunggu DP -->
        <div data-aos="fade-up" data-aos-delay="260" class="bg-surface p-5 sm:p-6 rounded-2xl border border-lineborder shadow-soft hover:shadow-card hover:border-amber-300 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Booking Perlu Verifikasi</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-black text-amber-500">{{ $pendingBooking }}</span>
                <span class="text-xs font-semibold text-textmuted">Permohonan</span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs pt-3 border-t border-lineborder">
                <a href="{{ route('admin.booking.index') }}" class="text-secondary hover:text-secondary-dark font-bold flex items-center gap-1">
                    <span>Tinjau Sekarang</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- Charts & Room Matrix Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Live Room Status Visual Matrix (8 Cols) -->
        <div data-aos="fade-up" data-aos-delay="100" class="lg:col-span-8 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-lineborder mb-5 gap-2">
                <div>
                    <h3 class="text-base font-black text-textmain">Status Ketersediaan Kamar</h3>
                    <p class="text-xs text-textmuted">Pantau kondisi setiap unit kamar secara visual dan real-time</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.kamar.index') }}" class="text-xs font-bold text-secondary hover:underline flex items-center gap-1">
                        <span>Kelola Kamar</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Rooms Visual Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                @foreach ($allKamar as $km)
                    @php 
                        $statusClass = match(strtolower($km->status_kamar)) {
                            'kosong' => 'border-emerald-200 bg-emerald-50/40 hover:border-emerald-400',
                            'terisi' => 'border-blue-200 bg-blue-50/40 hover:border-blue-400',
                            'booking' => 'border-amber-200 bg-amber-50/40 hover:border-amber-400',
                            default => 'border-lineborder bg-bglight'
                        };
                        $dotColor = match(strtolower($km->status_kamar)) {
                            'kosong' => 'bg-emerald-500',
                            'terisi' => 'bg-secondary',
                            'booking' => 'bg-amber-500',
                            default => 'bg-slate-400'
                        };
                    @endphp
                    <div class="p-3.5 rounded-2xl border {{ $statusClass }} transition-all flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-black text-textmain">Kamar {{ $km->nomor_kamar }}</span>
                            <span class="w-2.5 h-2.5 rounded-full {{ $dotColor }}" title="{{ $km->status_kamar }}"></span>
                        </div>
                        <div class="mt-3">
                            <span class="text-[10px] font-bold text-textmuted block uppercase tracking-wider">{{ $km->tipe_kamar ?? 'Standar' }}</span>
                            <span class="text-xs font-black text-secondary">{{ rupiah($km->harga_kamar) }}</span>
                        </div>
                        <div class="mt-2.5 pt-2 border-t border-black/5 flex items-center justify-between text-[10px]">
                            <span class="font-bold text-textmuted">{{ $km->status_kamar }}</span>
                            <a href="{{ route('admin.kamar.index') }}" class="text-secondary hover:underline">Ubah</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Occupancy Doughnut Chart (4 Cols) -->
        <div class="lg:col-span-4 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft flex flex-col justify-between">
            <div>
                <h3 class="text-base font-black text-textmain">Distribusi Okupansi</h3>
                <p class="text-xs text-textmuted mb-4">Komposisi status kamar saat ini</p>
                <div class="relative h-56 flex items-center justify-center">
                    <canvas id="occupancyChart"></canvas>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs pt-4 border-t border-lineborder">
                <div class="bg-emerald-50 p-2.5 rounded-xl border border-emerald-100">
                    <p class="text-emerald-700 font-black text-base">{{ $statsKamar['kosong'] }}</p>
                    <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider">Kosong</p>
                </div>
                <div class="bg-blue-50 p-2.5 rounded-xl border border-blue-100">
                    <p class="text-secondary font-black text-base">{{ $statsKamar['terisi'] }}</p>
                    <p class="text-[10px] text-secondary font-bold uppercase tracking-wider">Terisi</p>
                </div>
                <div class="bg-amber-50 p-2.5 rounded-xl border border-amber-100">
                    <p class="text-amber-600 font-black text-base">{{ $statsKamar['booking'] }}</p>
                    <p class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">Booking</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Lists Grid: Pending Bookings & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Pending Bookings Card -->
        <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
            <div class="flex items-center justify-between pb-4 border-b border-lineborder mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs font-bold">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-textmain">Permohonan Booking Masuk</h3>
                        <p class="text-xs text-textmuted">Uang Muka (DP) yang menunggu verifikasi admin</p>
                    </div>
                </div>
                <a href="{{ route('admin.booking.index') }}" class="text-xs font-bold text-secondary hover:underline">Semua Booking</a>
            </div>

            @if ($pendingBookings->isEmpty())
                <div class="py-12 text-center text-textmuted text-xs">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-bglight text-emerald-500 flex items-center justify-center text-xl mb-2.5">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <span class="font-semibold text-textmain block">Semua Terverifikasi!</span>
                    <span>Tidak ada antrean booking baru yang perlu diverifikasi.</span>
                </div>
            @else
                <div class="divide-y divide-lineborder">
                    @foreach ($pendingBookings as $pb)
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold text-textmain">{{ $pb->nama_pemesan }}</p>
                                <p class="text-xs text-textmuted mt-0.5">
                                    Kamar <span class="font-bold text-textmain">{{ $pb->kamar->nomor_kamar ?? '-' }}</span> • DP: <span class="text-emerald-600 font-black">{{ rupiah($pb->jumlah_dp) }}</span>
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.booking.index') }}" class="px-3 py-1.5 bg-secondary hover:bg-secondary-dark text-white rounded-xl text-xs font-bold shadow-sm transition-all">
                                    Tinjau
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Financial Transactions Card -->
        <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
            <div class="flex items-center justify-between pb-4 border-b border-lineborder mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs font-bold">
                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-textmain">Transaksi Kas Terbaru</h3>
                        <p class="text-xs text-textmuted">Pencatatan kas pemasukan & pengeluaran operasional</p>
                    </div>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="text-xs font-bold text-secondary hover:underline">Semua Transaksi</a>
            </div>

            @if ($recentTransaksi->isEmpty())
                <div class="py-12 text-center text-textmuted text-xs">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-bglight text-slate-400 flex items-center justify-center text-xl mb-2.5">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <span class="font-semibold text-textmain block">Belum Ada Transaksi</span>
                    <span>Riwayat kas keuangan akan muncul otomatis saat dicatat.</span>
                </div>
            @else
                <div class="divide-y divide-lineborder">
                    @foreach ($recentTransaksi as $tr)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold {{ $tr->jenis_transaksi === 'Pemasukan' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    <i class="fa-solid {{ $tr->jenis_transaksi === 'Pemasukan' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-textmain">{{ $tr->kategori }}</p>
                                    <p class="text-[11px] text-textmuted truncate max-w-xs">{{ $tr->keterangan ?: '-' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-black {{ $tr->jenis_transaksi === 'Pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $tr->jenis_transaksi === 'Pemasukan' ? '+' : '-' }} {{ rupiah($tr->jumlah) }}
                                </p>
                                <span class="text-[10px] text-textmuted">{{ tanggalIndo($tr->tanggal_transaksi) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('occupancyChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Kosong', 'Terisi', 'Booking'],
            datasets: [{
                data: [{{ $statsKamar['kosong'] }}, {{ $statsKamar['terisi'] }}, {{ $statsKamar['booking'] }}],
                backgroundColor: ['#10B981', '#2563EB', '#F59E0B'],
                borderWidth: 3,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { family: "'Inter', sans-serif", size: 11, weight: '600' } }
                }
            },
            cutout: '68%'
        }
    });
</script>
@endpush
