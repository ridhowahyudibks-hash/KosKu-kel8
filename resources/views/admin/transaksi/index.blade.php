@extends('layouts.app', ['title' => 'Laporan & Kas Keuangan'])

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 mb-1.5">
                <i class="fa-solid fa-receipt text-emerald-600"></i>
                <span>Arus Kas & Pembukuan</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-textmain">Manajemen Transaksi Kas (FR07)</h2>
            <p class="text-xs text-textmuted mt-0.5">Catat arus kas masuk (pembayaran sewa & DP) dan pengeluaran operasional (listrik, air, wifi, perbaikan).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 no-print self-start sm:self-auto">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-3 bg-bglight hover:bg-slate-200 border border-lineborder text-textmain rounded-2xl text-xs font-bold transition-all">
                <i class="fa-solid fa-print text-secondary"></i>
                <span>Cetak Rekap Kas</span>
            </button>
            <button onclick="openModalTambah()" class="inline-flex items-center gap-2 px-5 py-3 bg-secondary hover:bg-secondary-dark active:scale-95 text-white rounded-2xl text-xs font-bold shadow-md shadow-secondary/30 transition-all">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Catat Transaksi Baru</span>
            </button>
        </div>
    </div>

    <!-- Summary Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Pemasukan -->
        <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Total Pemasukan Kas</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-arrow-down"></i>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-black text-emerald-600 tracking-tight">{{ rupiah($summary['pemasukan']) }}</p>
            <span class="text-[11px] text-textmuted mt-1 block">Dari sewa bulanan & uang muka DP</span>
        </div>

        <!-- Pengeluaran -->
        <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Total Pengeluaran Kas</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-arrow-up"></i>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-black text-rose-600 tracking-tight">{{ rupiah($summary['pengeluaran']) }}</p>
            <span class="text-[11px] text-textmuted mt-1 block">Biaya listrik, internet & perawatan</span>
        </div>

        <!-- Saldo Kas -->
        <div class="bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-textmuted uppercase tracking-wider">Saldo Bersih Operasional</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-xs">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-black text-primary tracking-tight">{{ rupiah($summary['saldo']) }}</p>
            <span class="text-[11px] text-secondary font-bold mt-1 block">Sisa kas aktif berjalan kos</span>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2.5 overflow-x-auto pb-1 custom-scrollbar">
        <a href="{{ route('admin.transaksi.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($jenis) ? 'bg-primary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            Semua Transaksi ({{ \App\Models\Transaksi::count() }})
        </a>
        <a href="{{ route('admin.transaksi.index', ['jenis' => 'Pemasukan']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $jenis === 'Pemasukan' ? 'bg-emerald-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $jenis === 'Pemasukan' ? 'bg-white' : 'bg-emerald-500' }} inline-block mr-1.5"></span>
            Pemasukan Saja
        </a>
        <a href="{{ route('admin.transaksi.index', ['jenis' => 'Pengeluaran']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $jenis === 'Pengeluaran' ? 'bg-rose-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $jenis === 'Pengeluaran' ? 'bg-white' : 'bg-rose-500' }} inline-block mr-1.5"></span>
            Pengeluaran Saja
        </a>
    </div>

    <!-- Table of Transactions -->
    <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-bglight border-b border-lineborder text-[10px] font-bold uppercase tracking-wider text-textmuted">
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-4">Jenis Kas</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Keterangan / Rincian</th>
                        <th class="py-4 px-4 text-right">Nominal</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lineborder">
                    @forelse ($listTransaksi as $tr)
                        <tr class="hover:bg-bglight/60 transition-colors">
                            <td class="py-4 px-6 text-textmuted whitespace-nowrap font-medium">
                                {{ tanggalIndo($tr->tanggal_transaksi) }}
                            </td>
                            <td class="py-4 px-4">
                                @if ($tr->jenis_transaksi === 'Pemasukan')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-arrow-down text-[10px]"></i> Pemasukan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-arrow-up text-[10px]"></i> Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-black text-textmain text-sm">
                                {{ $tr->kategori }}
                            </td>
                            <td class="py-4 px-4 text-textmuted max-w-sm">
                                {{ $tr->keterangan ?: '-' }}
                            </td>
                            <td class="py-4 px-4 text-right font-black text-sm {{ $tr->jenis_transaksi === 'Pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $tr->jenis_transaksi === 'Pemasukan' ? '+' : '-' }} {{ rupiah($tr->jumlah) }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick='openModalEdit(@json($tr))' class="p-2 bg-blue-50 text-secondary hover:bg-secondary hover:text-white rounded-xl border border-blue-200 transition-all" title="Edit Transaksi">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>
                                    
                                    <form method="POST" action="{{ route('admin.transaksi.destroy', $tr) }}" class="inline" onsubmit="return confirmDeleteTransaksi(event, this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl border border-rose-200 transition-all" title="Hapus Transaksi">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-14 text-center text-textmuted">
                                <i class="fa-solid fa-receipt text-4xl text-slate-300 mb-2 block"></i>
                                <p class="font-bold text-textmain">Belum Ada Transaksi Kas</p>
                                <p class="text-xs mt-1">Gunakan tombol catat transaksi untuk merekap kas masuk dan kas keluar kos.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Transaksi -->
<div id="modalTambah" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Catat Transaksi Kas Baru</h3>
                <p class="text-xs text-textmuted mt-0.5">Input arus kas masuk atau pengeluaran operasional kos</p>
            </div>
            <button onclick="closeModalTambah()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.transaksi.store') }}" class="mt-5 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Jenis Transaksi <span class="text-rose-500">*</span></label>
                    <select name="jenis_transaksi" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Pemasukan">Pemasukan (Uang Masuk)</option>
                        <option value="Pengeluaran">Pengeluaran (Biaya Kos)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Transaksi</label>
                    <input type="date" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Kategori Transaksi <span class="text-rose-500">*</span></label>
                    <input type="text" name="kategori" required placeholder="Contoh: Tagihan WiFi / Token Listrik" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="jumlah" required placeholder="250000" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Keterangan / Rincian</label>
                <textarea name="keterangan" rows="2" placeholder="Catatan transaksi..." class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalTambah()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Transaksi -->
<div id="modalEdit" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Edit Data Transaksi</h3>
                <p class="text-xs text-textmuted mt-0.5">Perbarui jenis, kategori, atau nominal transaksi kas</p>
            </div>
            <button onclick="closeModalEdit()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="formEditTransaksi" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Jenis Transaksi <span class="text-rose-500">*</span></label>
                    <select id="edit_jenisTransaksi" name="jenis_transaksi" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Pemasukan">Pemasukan</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Transaksi</label>
                    <input type="date" id="edit_tanggalTransaksi" name="tanggal_transaksi" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_kategori" name="kategori" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_jumlah" name="jumlah" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Keterangan / Rincian</label>
                <textarea id="edit_keterangan" name="keterangan" rows="2" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalEdit()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Perbarui Transaksi</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalTambah() {
        document.getElementById('modalTambah').classList.remove('hidden');
    }
    function closeModalTambah() {
        document.getElementById('modalTambah').classList.add('hidden');
    }

    function openModalEdit(data) {
        document.getElementById('formEditTransaksi').action = `/admin/transaksi/${data.id}`;
        document.getElementById('edit_jenisTransaksi').value = data.jenis_transaksi;
        document.getElementById('edit_tanggalTransaksi').value = data.tanggal_transaksi ? data.tanggal_transaksi.substring(0, 10) : '';
        document.getElementById('edit_kategori').value = data.kategori;
        document.getElementById('edit_jumlah').value = data.jumlah;
        document.getElementById('edit_keterangan').value = data.keterangan || '';
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function closeModalEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function confirmDeleteTransaksi(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Transaksi Kas?',
            text: 'Data transaksi ini akan dihapus dari buku besar.',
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
