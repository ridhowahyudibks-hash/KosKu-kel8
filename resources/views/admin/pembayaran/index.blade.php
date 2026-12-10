@extends('layouts.app', ['title' => 'Monitoring Pembayaran Sewa'])

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-secondary border border-blue-200 mb-1.5">
                <i class="fa-solid fa-money-bill-wave text-secondary"></i>
                <span>Keuangan Sewa Penghuni</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-textmain">Monitoring & Catat Pembayaran (FR04)</h2>
            <p class="text-xs text-textmuted mt-0.5">Kelola data tagihan bulanan, verifikasi bukti transfer struk sewa, dan cetak kwitansi digital.</p>
        </div>
        <button onclick="openModalCatat()" class="inline-flex items-center gap-2 px-5 py-3 bg-secondary hover:bg-secondary-dark active:scale-95 text-white rounded-2xl text-xs font-bold shadow-md shadow-secondary/30 transition-all self-start sm:self-auto">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Catat Pembayaran Baru</span>
        </button>
    </div>

    <!-- Filter Pills -->
    <div class="flex items-center gap-2.5 overflow-x-auto pb-1 custom-scrollbar">
        <a href="{{ route('admin.pembayaran.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($status) ? 'bg-primary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            Semua Data ({{ \App\Models\Pembayaran::count() }})
        </a>
        <a href="{{ route('admin.pembayaran.index', ['status' => 'Lunas']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Lunas' ? 'bg-emerald-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Lunas' ? 'bg-white' : 'bg-emerald-500' }} inline-block mr-1.5"></span>
            Lunas ({{ \App\Models\Pembayaran::where('status_bayar', 'Lunas')->count() }})
        </a>
        <a href="{{ route('admin.pembayaran.index', ['status' => 'Belum Lunas']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Belum Lunas' ? 'bg-amber-500 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Belum Lunas' ? 'bg-white' : 'bg-amber-500' }} inline-block mr-1.5"></span>
            Belum Lunas / Verifikasi ({{ \App\Models\Pembayaran::where('status_bayar', 'Belum Lunas')->count() }})
        </a>
    </div>

    <!-- Table of Payments -->
    <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-bglight border-b border-lineborder text-[10px] font-bold uppercase tracking-wider text-textmuted">
                        <th class="py-4 px-6">Penghuni & Kamar</th>
                        <th class="py-4 px-4">Periode Bulan</th>
                        <th class="py-4 px-4">Tanggal Bayar</th>
                        <th class="py-4 px-4">Nominal</th>
                        <th class="py-4 px-4">Metode Bayar</th>
                        <th class="py-4 px-4 text-center">Struk Transfer</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-center">Aksi / Kwitansi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lineborder">
                    @forelse ($listPembayaran as $pb)
                        @php 
                            $pesanWA = "Halo " . ($pb->penyewa->nama_penyewa ?? 'Penghuni') . ", terima kasih! Pembayaran sewa kos Kamar " . ($pb->kamar->nomor_kamar ?? '-') . " periode " . $pb->bulan_tagihan . " sebesar " . rupiah($pb->jumlah_bayar) . " telah kami terima dengan status " . strtoupper($pb->status_bayar) . ". - Pengelola " . config('app.name', 'Kos Griya Putri Berkat Yakin');
                            $linkWA = \App\Models\Notifikasi::createWhatsAppLink($pb->penyewa->no_telepon ?? '', $pesanWA);
                        @endphp
                        <tr class="hover:bg-bglight/60 transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-black text-textmain text-sm">{{ $pb->penyewa->nama_penyewa ?? '-' }}</div>
                                <div class="text-[11px] text-secondary font-bold mt-0.5">
                                    Kamar {{ $pb->kamar->nomor_kamar ?? '-' }}
                                </div>
                                @if ($pb->keterangan)
                                    <p class="text-[10px] text-textmuted italic mt-0.5 max-w-xs truncate" title="{{ $pb->keterangan }}">
                                        "{{ $pb->keterangan }}"
                                    </p>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-xl bg-bglight border border-lineborder text-textmain font-bold text-xs">
                                    {{ $pb->bulan_tagihan }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-textmuted whitespace-nowrap">
                                {{ tanggalIndo($pb->tanggal_bayar) }}
                            </td>
                            <td class="py-4 px-4 font-black text-secondary text-sm">
                                {{ rupiah($pb->jumlah_bayar) }}
                            </td>
                            <td class="py-4 px-4 text-textmain">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-bglight border border-lineborder text-[11px] font-semibold">
                                    <i class="fa-solid fa-credit-card text-secondary text-[10px]"></i>
                                    {{ $pb->metode_bayar ?? 'Transfer' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($pb->bukti_pembayaran && file_exists(public_path('storage/' . $pb->bukti_pembayaran)))
                                    <button type="button" onclick="previewBukti('{{ asset('storage/' . $pb->bukti_pembayaran) }}')" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-secondary hover:bg-blue-100 border border-blue-200 transition-colors">
                                        <i class="fa-solid fa-image text-xs"></i>
                                        <span>Lihat</span>
                                    </button>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Tanpa bukti</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                {!! statusBayarBadge($pb->status_bayar) !!}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Edit / Verifikasi -->
                                    <button onclick='openModalEdit(@json($pb))' class="p-2 bg-blue-50 text-secondary hover:bg-secondary hover:text-white rounded-xl border border-blue-200 transition-all" title="Edit / Ubah Status">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>

                                    <!-- Cetak Kwitansi -->
                                    @if ($pb->status_bayar === 'Lunas')
                                        <a href="{{ route('admin.pembayaran.kwitansi', $pb) }}" target="_blank" class="p-2 bg-primary hover:bg-primary-light text-white rounded-xl shadow-sm transition-all" title="Cetak Kwitansi Resmi">
                                            <i class="fa-solid fa-print text-accent text-xs"></i>
                                        </a>
                                    @endif

                                    <!-- WhatsApp Direct -->
                                    @if ($pb->penyewa)
                                        <a href="{{ $linkWA }}" target="_blank" class="p-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl border border-emerald-200 transition-all" title="Kirim Konfirmasi WhatsApp">
                                            <i class="fa-brands fa-whatsapp text-xs"></i>
                                        </a>
                                    @endif

                                    <!-- Delete -->
                                    <form method="POST" action="{{ route('admin.pembayaran.destroy', $pb) }}" class="inline" onsubmit="return confirmDeletePembayaran(event, this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl border border-rose-200 transition-all" title="Hapus Data">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 text-center text-textmuted">
                                <i class="fa-solid fa-receipt text-4xl text-slate-300 mb-2 block"></i>
                                <p class="font-bold text-textmain">Belum Ada Riwayat Pembayaran</p>
                                <p class="text-xs mt-1">Gunakan tombol catat pembayaran untuk menambahkan transaksi sewa penghuni.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Catat Pembayaran Baru -->
<div id="modalCatat" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Catat Pembayaran Sewa Baru</h3>
                <p class="text-xs text-textmuted mt-0.5">Input transaksi pembayaran sewa bulanan penghuni kos</p>
            </div>
            <button onclick="closeModalCatat()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.pembayaran.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Pilih Penghuni Kos <span class="text-rose-500">*</span></label>
                <select name="penyewa_id" id="selectPenyewa" required onchange="updateHargaFromPenyewa(this)" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    <option value="">-- Pilih Penghuni Aktif --</option>
                    @foreach ($penyewaAktif as $t)
                        <option value="{{ $t->id }}" data-harga="{{ $t->kamar->harga_kamar ?? 0 }}">
                            {{ $t->nama_penyewa }} - Kamar {{ $t->kamar->nomor_kamar ?? '-' }} ({{ rupiah($t->kamar->harga_kamar ?? 0) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Periode Bulan <span class="text-rose-500">*</span></label>
                    <input type="text" name="bulan_tagihan" required value="{{ date('F Y') }}" placeholder="Contoh: November 2026" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Jumlah Bayar (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="inputJumlahBayar" name="jumlah_bayar" required placeholder="750000" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Metode Bayar</label>
                    <select name="metode_bayar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Transfer BCA">Transfer BCA</option>
                        <option value="Transfer Mandiri">Transfer Mandiri</option>
                        <option value="Transfer BRI">Transfer BRI</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Tunai / Cash">Tunai / Cash</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Status Pembayaran</label>
                <select name="status_bayar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    <option value="Lunas" selected>Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Catatan / Keterangan</label>
                <input type="text" name="keterangan" placeholder="Contoh: Pembayaran sewa kamar periode berjalan" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Unggah Bukti Struk/Transfer (Opsional)</label>
                <input type="file" name="bukti_pembayaran" accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalCatat()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pembayaran -->
<div id="modalEdit" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Edit Data Pembayaran</h3>
                <p class="text-xs text-textmuted mt-0.5">Perbarui nominal, tanggal, status sewa, atau bukti transfer</p>
            </div>
            <button onclick="closeModalEdit()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="formEdit" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Bulan Tagihan <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_bulanTagihan" name="bulan_tagihan" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Jumlah Bayar (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_jumlahBayar" name="jumlah_bayar" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Bayar</label>
                    <input type="date" id="edit_tanggalBayar" name="tanggal_bayar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Metode Bayar</label>
                    <select id="edit_metodeBayar" name="metode_bayar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Transfer BCA">Transfer BCA</option>
                        <option value="Transfer Mandiri">Transfer Mandiri</option>
                        <option value="Transfer BRI">Transfer BRI</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Tunai / Cash">Tunai / Cash</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Status Pembayaran</label>
                <select id="edit_statusBayar" name="status_bayar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Catatan / Keterangan</label>
                <input type="text" id="edit_keterangan" name="keterangan" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Ganti Bukti Struk (Biarkan kosong jika tidak diubah)</label>
                <input type="file" name="bukti_pembayaran" accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalEdit()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Perbarui Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview Bukti Gambar -->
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

<script>
    function updateHargaFromPenyewa(sel) {
        const option = sel.options[sel.selectedIndex];
        const harga = option.getAttribute('data-harga');
        if (harga && harga > 0) {
            document.getElementById('inputJumlahBayar').value = parseInt(harga);
        }
    }

    function openModalCatat() {
        document.getElementById('modalCatat').classList.remove('hidden');
    }
    function closeModalCatat() {
        document.getElementById('modalCatat').classList.add('hidden');
    }

    function openModalEdit(data) {
        document.getElementById('formEdit').action = `/admin/pembayaran/${data.id}`;
        document.getElementById('edit_bulanTagihan').value = data.bulan_tagihan;
        document.getElementById('edit_jumlahBayar').value = data.jumlah_bayar;
        document.getElementById('edit_tanggalBayar').value = data.tanggal_bayar ? data.tanggal_bayar.substring(0, 10) : '';
        document.getElementById('edit_metodeBayar').value = data.metode_bayar || 'Transfer BCA';
        document.getElementById('edit_statusBayar').value = data.status_bayar;
        document.getElementById('edit_keterangan').value = data.keterangan || '';
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function closeModalEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function previewBukti(url) {
        document.getElementById('previewImg').src = url;
        document.getElementById('modalPreview').classList.remove('hidden');
    }
    function closePreview() {
        document.getElementById('modalPreview').classList.add('hidden');
    }

    function confirmDeletePembayaran(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Catatan Pembayaran?',
            text: 'Data pembayaran sewa ini akan dihapus dari sistem keuangan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus Data',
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
