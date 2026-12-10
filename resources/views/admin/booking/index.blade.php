@extends('layouts.app', ['title' => 'Verifikasi Booking & DP'])

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200 mb-1.5">
                <i class="fa-solid fa-calendar-check text-amber-500"></i>
                <span>Reservasi & Uang Muka</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-textmain">Verifikasi Booking & DP (FR05)</h2>
            <p class="text-xs text-textmuted mt-0.5">Tinjau permohonan reservasi calon penyewa, verifikasi bukti transfer DP, dan picu notifikasi otomatis.</p>
        </div>
        <button onclick="openModalTambah()" class="inline-flex items-center gap-2 px-5 py-3 bg-secondary hover:bg-secondary-dark active:scale-95 text-white rounded-2xl text-xs font-bold shadow-md shadow-secondary/30 transition-all self-start sm:self-auto">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Booking Manual (Admin)</span>
        </button>
    </div>

    <!-- Filter Pills -->
    <div class="flex items-center gap-2.5 overflow-x-auto pb-1 custom-scrollbar">
        <a href="{{ route('admin.booking.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($status) ? 'bg-primary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            Semua ({{ \App\Models\Booking::count() }})
        </a>
        <a href="{{ route('admin.booking.index', ['status' => 'Menunggu Verifikasi']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Menunggu Verifikasi' ? 'bg-amber-500 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Menunggu Verifikasi' ? 'bg-white' : 'bg-amber-500' }} inline-block mr-1.5"></span>
            Menunggu Verifikasi ({{ \App\Models\Booking::where('status_booking', 'Menunggu Verifikasi')->count() }})
        </a>
        <a href="{{ route('admin.booking.index', ['status' => 'Disetujui']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Disetujui' ? 'bg-emerald-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Disetujui' ? 'bg-white' : 'bg-emerald-500' }} inline-block mr-1.5"></span>
            Disetujui ({{ \App\Models\Booking::where('status_booking', 'Disetujui')->count() }})
        </a>
        <a href="{{ route('admin.booking.index', ['status' => 'Ditolak']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Ditolak' ? 'bg-rose-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Ditolak' ? 'bg-white' : 'bg-rose-500' }} inline-block mr-1.5"></span>
            Ditolak ({{ \App\Models\Booking::where('status_booking', 'Ditolak')->count() }})
        </a>
    </div>

    <!-- Table of Bookings -->
    <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-bglight border-b border-lineborder text-[10px] font-bold uppercase tracking-wider text-textmuted">
                        <th class="py-4 px-6">Calon Penghuni</th>
                        <th class="py-4 px-4">Kamar Dipilih</th>
                        <th class="py-4 px-4">Jumlah DP</th>
                        <th class="py-4 px-4">Tgl Booking / Masuk</th>
                        <th class="py-4 px-4 text-center">Bukti Transfer</th>
                        <th class="py-4 px-4">Status & Catatan</th>
                        <th class="py-4 px-6 text-center">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lineborder">
                    @forelse ($listBooking as $b)
                        <tr class="hover:bg-bglight/60 transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-black text-textmain text-sm">{{ $b->nama_pemesan }}</div>
                                <div class="text-[11px] text-textmuted flex items-center gap-1.5 mt-0.5">
                                    <i class="fa-brands fa-whatsapp text-emerald-500 text-xs"></i>
                                    <span>{{ $b->no_telepon }}</span>
                                </div>
                                @if ($b->catatan)
                                    <div class="text-[10px] text-textmuted italic mt-0.5 max-w-xs truncate" title="{{ $b->catatan }}">
                                        "{{ $b->catatan }}"
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black bg-blue-50 text-secondary border border-blue-200">
                                    Kamar {{ $b->kamar->nomor_kamar ?? '-' }}
                                </span>
                                <div class="text-[11px] text-textmuted mt-0.5">
                                    Tarif: {{ $b->kamar ? rupiah($b->kamar->harga_kamar) : '-' }}
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-black text-emerald-600 text-sm">{{ rupiah($b->jumlah_dp) }}</span>
                            </td>
                            <td class="py-4 px-4 text-textmuted whitespace-nowrap">
                                <div>Booking: <strong class="text-textmain">{{ tanggalIndo($b->tanggal_booking) }}</strong></div>
                                <div class="text-[11px]">Rencana: {{ tanggalIndo($b->tanggal_rencana_masuk) }}</div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($b->bukti_bayar && file_exists(public_path('storage/' . $b->bukti_bayar)))
                                    <button type="button" onclick="previewBukti('{{ asset('storage/' . $b->bukti_bayar) }}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 hover:bg-blue-100 text-secondary border border-blue-200 transition-colors">
                                        <i class="fa-solid fa-image text-xs"></i>
                                        <span>Lihat Bukti</span>
                                    </button>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Tanpa bukti</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <div>{!! statusBookingBadge($b->status_booking) !!}</div>
                                @if ($b->catatan_admin)
                                    <p class="text-[10px] text-textmuted italic mt-1 max-w-xs truncate" title="{{ $b->catatan_admin }}">
                                        Admin: "{{ $b->catatan_admin }}"
                                    </p>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if ($b->status_booking === 'Menunggu Verifikasi')
                                        <!-- Approve Form with Confirmation -->
                                        <form method="POST" action="{{ route('admin.booking.verifikasi', $b) }}" class="inline" onsubmit="return confirmApproveBooking(event, '{{ $b->nama_pemesan }}', '{{ $b->kamar->nomor_kamar ?? '-' }}', this)">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_booking" value="Disetujui">
                                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all flex items-center gap-1.5" title="Setujui Booking & Aktifkan Penghuni">
                                                <i class="fa-solid fa-check text-xs"></i>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <!-- Reject Trigger -->
                                        <button type="button" onclick="openModalTolak('{{ $b->id }}', '{{ addslashes($b->nama_pemesan) }}', '{{ $b->kamar->nomor_kamar ?? '-' }}')" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl text-xs font-bold border border-rose-200 transition-all flex items-center gap-1.5" title="Tolak Booking">
                                            <i class="fa-solid fa-xmark text-xs"></i>
                                            <span>Tolak</span>
                                        </button>
                                    @else
                                        @php 
                                            $waText = "Halo {$b->nama_pemesan}, terkait status permohonan booking Kamar " . ($b->kamar->nomor_kamar ?? '') . " di " . config('app.name', 'Kos Griya Putri Berkat Yakin') . "...";
                                            $waLink = \App\Models\Notifikasi::createWhatsAppLink($b->no_telepon, $waText);
                                        @endphp
                                        <a href="{{ $waLink }}" target="_blank" class="px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl text-xs font-bold border border-emerald-200 transition-all flex items-center gap-1.5">
                                            <i class="fa-brands fa-whatsapp text-sm"></i>
                                            <span>Chat WA</span>
                                        </a>

                                        <!-- Delete -->
                                        <form method="POST" action="{{ route('admin.booking.destroy', $b) }}" class="inline" onsubmit="return confirmDeleteBooking(event, this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-textmuted hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors text-xs" title="Hapus Riwayat">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-14 text-center text-textmuted">
                                <i class="fa-solid fa-calendar-xmark text-4xl text-slate-300 mb-2 block"></i>
                                <p class="font-bold text-textmain">Tidak ada data permohonan booking</p>
                                <p class="text-xs mt-1">Permohonan booking yang masuk dari halaman depan akan ditampilkan di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tolak Booking -->
<div id="modalTolak" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-lineborder">
        <div class="flex items-center justify-between pb-3.5 border-b border-lineborder">
            <div>
                <h3 class="text-base font-black text-rose-600">Tolak Permohonan Booking</h3>
                <p class="text-xs text-textmuted mt-0.5">Pemesan: <strong id="tolak_nama" class="text-textmain"></strong> (Kamar <span id="tolak_kamar"></span>)</p>
            </div>
            <button onclick="closeModalTolak()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="formTolakBooking" method="POST" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status_booking" value="Ditolak">

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Alasan Penolakan / Catatan Pengelola <span class="text-rose-500">*</span></label>
                <textarea name="catatan_admin" rows="3" required placeholder="Contoh: Bukti transfer DP tidak terbaca / Kamar sudah terisi lebih dahulu..." class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-rose-500 transition-all"></textarea>
                <p class="text-[10px] text-textmuted mt-1.5">Pesan ini akan otomatis dikirimkan ke nomor WhatsApp calon penyewa.</p>
            </div>

            <div class="pt-2 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalTolak()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-xl shadow-md transition-all">
                    Konfirmasi Penolakan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Booking Manual -->
<div id="modalTambah" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Catat Booking Manual</h3>
                <p class="text-xs text-textmuted mt-0.5">Input booking secara langsung dari tamu yang datang langsung ke kos</p>
            </div>
            <button onclick="closeModalTambah()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.booking.storeManual') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Nama Pemesan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_pemesan" required placeholder="Contoh: Muhammad Akbar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">No. WhatsApp <span class="text-rose-500">*</span></label>
                    <input type="text" name="no_telepon" required placeholder="081234567890" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Pilih Kamar <span class="text-rose-500">*</span></label>
                    <select name="kamar_id" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="">-- Pilih Kamar Kosong --</option>
                        @foreach ($kamarKosong as $kk)
                            <option value="{{ $kk->id }}">Kamar {{ $kk->nomor_kamar }} ({{ rupiah($kk->harga_kamar) }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Jumlah Uang Muka / DP (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="jumlah_dp" required placeholder="200000" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Rencana Masuk</label>
                    <input type="date" name="tanggal_rencana_masuk" value="{{ date('Y-m-d', strtotime('+7 days')) }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Unggah Bukti Transfer DP (Opsional)</label>
                <input type="file" name="bukti_bayar" accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Catatan Tambahan</label>
                <textarea name="catatan" rows="2" placeholder="Catatan khusus dari pemesan..." class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalTambah()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Simpan Booking</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview Bukti Gambar -->
<div id="modalPreview" class="fixed inset-0 bg-primary/80 backdrop-blur-md z-50 hidden flex items-center justify-center p-4" onclick="closePreview()">
    <div class="relative max-w-lg w-full max-h-[85vh] bg-surface rounded-3xl overflow-hidden p-4 shadow-2xl border border-lineborder" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-lineborder">
            <h4 class="text-xs font-bold text-textmain">Bukti Pembayaran / Transfer DP</h4>
            <button onclick="closePreview()" class="w-7 h-7 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <img id="previewImg" src="" alt="Bukti Transfer" class="w-full h-auto max-h-[70vh] object-contain rounded-2xl bg-bglight">
    </div>
</div>

<script>
    function openModalTambah() {
        document.getElementById('modalTambah').classList.remove('hidden');
    }
    function closeModalTambah() {
        document.getElementById('modalTambah').classList.add('hidden');
    }

    function openModalTolak(id, nama, kamar) {
        document.getElementById('formTolakBooking').action = `/admin/booking/${id}/verifikasi`;
        document.getElementById('tolak_nama').innerText = nama;
        document.getElementById('tolak_kamar').innerText = kamar;
        document.getElementById('modalTolak').classList.remove('hidden');
    }
    function closeModalTolak() {
        document.getElementById('modalTolak').classList.add('hidden');
    }

    function previewBukti(url) {
        document.getElementById('previewImg').src = url;
        document.getElementById('modalPreview').classList.remove('hidden');
    }
    function closePreview() {
        document.getElementById('modalPreview').classList.add('hidden');
    }

    function confirmApproveBooking(e, nama, noKamar, form) {
        e.preventDefault();
        Swal.fire({
            title: `Setujui Booking ${nama}?`,
            html: `
                <div class="text-left text-xs text-slate-600 space-y-2 mt-2">
                    <p>Tindakan ini akan otomatis memicu:</p>
                    <ul class="list-disc list-inside space-y-1 text-slate-700 pl-1 font-semibold">
                        <li>Mengubah status Kamar ${noKamar} menjadi <strong>Terisi</strong></li>
                        <li>Mengaktifkan data penyewa ke sistem</li>
                        <li>Mencatat <strong>Pemasukan Kas</strong> sebesar uang muka (DP)</li>
                        <li>Mengirimkan <strong>WhatsApp Konfirmasi Resmi</strong> ke nomor pemesan</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748B',
            confirmButtonText: '<i class="fa-solid fa-check mr-1"></i> Ya, Setujui Sekarang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    function confirmDeleteBooking(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Riwayat Booking?',
            text: 'Data booking ini akan dihapus permanen dari riwayat.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endsection
