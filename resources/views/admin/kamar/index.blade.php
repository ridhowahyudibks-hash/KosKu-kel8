@extends('layouts.app', ['title' => 'Kelola Data Kamar'])

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-secondary border border-blue-200 mb-1.5">
                <i class="fa-solid fa-bed text-secondary"></i>
                <span>Manajemen Aset Kamar</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-textmain">Katalog & Unit Kamar Kos Griya Putri Berkat Yakin</h2>
            <p class="text-xs text-textmuted mt-0.5">Kelola nomor unit, tarif sewa bulanan, fasilitas ruangan, dan status ketersediaan.</p>
        </div>
        <button onclick="openModalTambah()" class="inline-flex items-center gap-2 px-5 py-3 bg-secondary hover:bg-secondary-dark active:scale-95 text-white rounded-2xl text-xs font-bold shadow-md shadow-secondary/30 transition-all self-start sm:self-auto">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Kamar Baru</span>
        </button>
    </div>

    <!-- Status Filter Pills -->
    <div class="flex items-center gap-2.5 overflow-x-auto pb-1 custom-scrollbar">
        <a href="{{ route('admin.kamar.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($status) ? 'bg-primary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            Semua Unit ({{ $stats['total'] }})
        </a>
        <a href="{{ route('admin.kamar.index', ['status' => 'Kosong']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Kosong' ? 'bg-emerald-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Kosong' ? 'bg-white' : 'bg-emerald-500' }} inline-block mr-1.5"></span>
            Kosong ({{ $stats['kosong'] }})
        </a>
        <a href="{{ route('admin.kamar.index', ['status' => 'Terisi']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Terisi' ? 'bg-secondary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Terisi' ? 'bg-white' : 'bg-secondary' }} inline-block mr-1.5"></span>
            Terisi ({{ $stats['terisi'] }})
        </a>
        <a href="{{ route('admin.kamar.index', ['status' => 'Booking']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Booking' ? 'bg-amber-500 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Booking' ? 'bg-white' : 'bg-amber-500' }} inline-block mr-1.5"></span>
            Booking ({{ $stats['booking'] }})
        </a>
    </div>

    <!-- Kamar Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($listKamar as $km)
            <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden hover:shadow-card hover:border-secondary/30 transition-all flex flex-col justify-between group">
                <div>
                    <!-- Card Header / Image -->
                    <div class="relative h-48 bg-bglight overflow-hidden">
                        @if ($km->foto && file_exists(public_path('storage/' . $km->foto)))
                            <img src="{{ asset('storage/' . $km->foto) }}" alt="Kamar {{ $km->nomor_kamar }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-bglight to-slate-200 text-slate-400">
                                <i class="fa-solid fa-bed text-4xl mb-2 text-slate-300"></i>
                                <span class="text-[11px] font-semibold text-textmuted">Foto Belum Diunggah</span>
                            </div>
                        @endif
                        
                        <!-- Badges on Image -->
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-xl text-xs font-black bg-surface/90 backdrop-blur-md text-primary shadow-sm border border-lineborder">
                                Kamar {{ $km->nomor_kamar }}
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            {!! statusKamarBadge($km->status_kamar) !!}
                        </div>
                        <div class="absolute bottom-3 left-3">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold bg-primary/80 backdrop-blur-md text-white border border-white/10">
                                {{ $km->tipe_kamar ?? 'Standar' }}
                            </span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 space-y-3.5">
                        <div class="flex items-baseline justify-between border-b border-lineborder pb-3">
                            <span class="text-xs text-textmuted">Tarif Sewa:</span>
                            <span class="text-xl font-black text-secondary">{{ rupiah($km->harga_kamar) }} <span class="text-xs text-textmuted font-normal">/ bln</span></span>
                        </div>

                        <div>
                            <span class="text-[11px] font-bold text-textmuted uppercase tracking-wider block mb-1">Fasilitas:</span>
                            <p class="text-xs text-textmain line-clamp-2 leading-relaxed">
                                {{ $km->fasilitas ?: 'Fasilitas standar kos' }}
                            </p>
                        </div>

                        @if ($km->keterangan)
                            <div class="p-2.5 bg-bglight rounded-xl border border-lineborder">
                                <p class="text-[11px] text-textmuted italic">"{{ $km->keterangan }}"</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Actions -->
                <div class="p-4 bg-bglight border-t border-lineborder flex items-center justify-between gap-2">
                    <!-- Quick status change -->
                    <form method="POST" action="{{ route('admin.kamar.status', $km) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <select name="status_kamar" onchange="this.form.submit()" class="text-xs font-bold bg-surface border border-lineborder rounded-xl py-1.5 px-2.5 focus:ring-2 focus:ring-secondary focus:border-secondary cursor-pointer transition-all">
                            <option value="Kosong" {{ $km->status_kamar === 'Kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="Terisi" {{ $km->status_kamar === 'Terisi' ? 'selected' : '' }}>Terisi</option>
                            <option value="Booking" {{ $km->status_kamar === 'Booking' ? 'selected' : '' }}>Booking</option>
                        </select>
                    </form>

                    <div class="flex items-center gap-1.5">
                        <button onclick='openModalEdit(@json($km))' class="p-2 text-textmuted hover:text-secondary hover:bg-blue-50 rounded-xl transition-colors text-xs font-bold border border-transparent hover:border-blue-200" title="Edit Data Kamar">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        
                        <form method="POST" action="{{ route('admin.kamar.destroy', $km) }}" class="inline" onsubmit="return confirmDeleteKamar(event, '{{ $km->nomor_kamar }}', this)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-textmuted hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors text-xs font-bold border border-transparent hover:border-rose-200" title="Hapus Kamar">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-surface rounded-3xl border border-lineborder text-textmuted">
                <i class="fa-solid fa-bed text-4xl text-slate-300 mb-2 block"></i>
                <p class="font-bold text-textmain">Belum Ada Kamar</p>
                <p class="text-xs mt-1">Tambahkan unit kamar baru dengan menekan tombol di atas.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Kamar -->
<div id="modalTambah" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Tambah Data Kamar Baru</h3>
                <p class="text-xs text-textmuted mt-0.5">Daftarkan nomor unit kamar baru ke dalam sistem kos</p>
            </div>
            <button onclick="closeModalTambah()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        
        <form method="POST" action="{{ route('admin.kamar.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Nomor Kamar <span class="text-rose-500">*</span></label>
                    <input type="text" name="nomor_kamar" required placeholder="Contoh: A-01" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tipe Kamar</label>
                    <select name="tipe_kamar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Standar">Standar</option>
                        <option value="Reguler">Reguler</option>
                        <option value="VIP">VIP</option>
                        <option value="Hemat">Hemat</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Harga Sewa / Bulan (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga_kamar" required placeholder="750000" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Status Awal</label>
                    <select name="status_kamar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Kosong" selected>Kosong</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Booking">Booking</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Fasilitas Kamar</label>
                <textarea name="fasilitas" rows="2" placeholder="Kasur Springbed, Kamar Mandi Dalam, AC, Lemari Pakaian, WiFi" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Catatan / Keterangan Ruangan</label>
                <input type="text" name="keterangan" placeholder="Lantai 1, jendela menghadap taman" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Unggah Foto Kamar</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalTambah()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Simpan Kamar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kamar -->
<div id="modalEdit" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Edit Data Kamar</h3>
                <p class="text-xs text-textmuted mt-0.5">Perbarui nomor unit, tarif sewa, fasilitas, atau foto kamar</p>
            </div>
            <button onclick="closeModalEdit()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        
        <form id="formEdit" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Nomor Kamar <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_nomorKamar" name="nomor_kamar" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tipe Kamar</label>
                    <select id="edit_tipeKamar" name="tipe_kamar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Standar">Standar</option>
                        <option value="Reguler">Reguler</option>
                        <option value="VIP">VIP</option>
                        <option value="Hemat">Hemat</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Harga Sewa / Bulan (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_hargaKamar" name="harga_kamar" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Status Kamar</label>
                    <select id="edit_statusKamar" name="status_kamar" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Kosong">Kosong</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Booking">Booking</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Fasilitas Kamar</label>
                <textarea id="edit_fasilitas" name="fasilitas" rows="2" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Keterangan / Catatan</label>
                <input type="text" id="edit_keterangan" name="keterangan" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Ganti Foto (Biarkan kosong jika tidak diubah)</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs p-2 rounded-xl border border-lineborder bg-surface file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalEdit()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Perbarui Kamar</button>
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
        document.getElementById('formEdit').action = `/admin/kamar/${data.id}`;
        document.getElementById('edit_nomorKamar').value = data.nomor_kamar;
        document.getElementById('edit_tipeKamar').value = data.tipe_kamar || 'Standar';
        document.getElementById('edit_hargaKamar').value = data.harga_kamar;
        document.getElementById('edit_statusKamar').value = data.status_kamar;
        document.getElementById('edit_fasilitas').value = data.fasilitas || '';
        document.getElementById('edit_keterangan').value = data.keterangan || '';
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function closeModalEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function confirmDeleteKamar(e, noKamar, form) {
        e.preventDefault();
        Swal.fire({
            title: `Hapus Kamar ${noKamar}?`,
            text: 'Data kamar ini akan dihapus permanen dari sistem.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus Kamar',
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
