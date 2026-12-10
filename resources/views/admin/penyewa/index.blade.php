@extends('layouts.app', ['title' => 'Kelola Data Penghuni'])

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface p-6 rounded-3xl border border-lineborder shadow-soft">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-secondary border border-blue-200 mb-1.5">
                <i class="fa-solid fa-users text-secondary"></i>
                <span>Data Penghuni Kos</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-textmain">Manajemen Penghuni (Penyewa)</h2>
            <p class="text-xs text-textmuted mt-0.5">Kelola identitas penyewa, penempatan kamar kos, kontak WhatsApp, dan akun login portal.</p>
        </div>
        <button onclick="openModalTambah()" class="inline-flex items-center gap-2 px-5 py-3 bg-secondary hover:bg-secondary-dark active:scale-95 text-white rounded-2xl text-xs font-bold shadow-md shadow-secondary/30 transition-all self-start sm:self-auto">
            <i class="fa-solid fa-user-plus text-xs"></i>
            <span>Tambah Penghuni Baru</span>
        </button>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2.5 overflow-x-auto pb-1 custom-scrollbar">
        <a href="{{ route('admin.penyewa.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($status) ? 'bg-primary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            Semua Penghuni ({{ $listPenyewa->count() }})
        </a>
        <a href="{{ route('admin.penyewa.index', ['status' => 'Aktif']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Aktif' ? 'bg-secondary text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Aktif' ? 'bg-white' : 'bg-secondary' }} inline-block mr-1.5"></span>
            Aktif Menghuni
        </a>
        <a href="{{ route('admin.penyewa.index', ['status' => 'Keluar']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'Keluar' ? 'bg-rose-600 text-white shadow-md' : 'bg-surface text-textmuted hover:bg-bglight border border-lineborder' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status === 'Keluar' ? 'bg-white' : 'bg-rose-500' }} inline-block mr-1.5"></span>
            Sudah Keluar
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-surface rounded-3xl border border-lineborder shadow-soft overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-bglight border-b border-lineborder text-[10px] font-bold uppercase tracking-wider text-textmuted">
                        <th class="py-4 px-6">Penghuni & Kontak</th>
                        <th class="py-4 px-4">Kamar</th>
                        <th class="py-4 px-4">Tarif Sewa</th>
                        <th class="py-4 px-4">Alamat Asal</th>
                        <th class="py-4 px-4">Mulai Sewa</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 text-center">Akun Portal</th>
                        <th class="py-4 px-6 text-center">Aksi Pengelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lineborder">
                    @forelse ($listPenyewa as $p)
                        @php 
                            $waUrl = \App\Models\Notifikasi::createWhatsAppLink($p->no_telepon, "Halo {$p->nama_penyewa}, ini dari pengelola " . config('app.name', 'Kos Griya Putri Berkat Yakin') . ".");
                        @endphp
                        <tr class="hover:bg-bglight/60 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-secondary border border-blue-200 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($p->nama_penyewa, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-textmain text-sm">{{ $p->nama_penyewa }}</div>
                                        <div class="text-[11px] text-textmuted flex items-center gap-1.5 mt-0.5">
                                            <i class="fa-brands fa-whatsapp text-emerald-500 text-xs"></i>
                                            <span>{{ $p->no_telepon }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                @if ($p->kamar)
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black bg-blue-50 text-secondary border border-blue-200">
                                        Kamar {{ $p->kamar->nomor_kamar }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-black text-secondary">
                                {{ $p->kamar ? rupiah($p->kamar->harga_kamar) : '-' }}
                            </td>
                            <td class="py-4 px-4 text-textmuted max-w-xs truncate">
                                {{ $p->alamat ?: '-' }}
                            </td>
                            <td class="py-4 px-4 text-textmuted whitespace-nowrap">
                                {{ tanggalIndo($p->tanggal_masuk) }}
                            </td>
                            <td class="py-4 px-4">
                                @if ($p->status_sewa === 'Aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-rose-500"></span> Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($p->email)
                                    <div class="flex flex-col items-center gap-0.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-circle-check text-[9px]"></i> Aktif
                                        </span>
                                        <span class="text-[10px] text-textmuted truncate max-w-[120px]">{{ $p->email }}</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                        <i class="fa-solid fa-circle-xmark text-[9px]"></i> Belum ada
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- WhatsApp Direct -->
                                    <a href="{{ $waUrl }}" target="_blank" class="p-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl transition-all border border-emerald-200" title="Kirim Pesan WhatsApp">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                    </a>
                                    <!-- Lihat KTP -->
                                    @if ($p->foto_ktp)
                                        <button type="button" onclick="openModalKtp('{{ asset('storage/' . $p->foto_ktp) }}', '{{ addslashes($p->nama_penyewa) }}')" class="p-2 bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white rounded-xl transition-all border border-sky-200" title="Lihat Foto KTP">
                                            <i class="fa-solid fa-id-card text-xs"></i>
                                        </button>
                                    @endif
                                    <!-- Edit -->
                                    <button onclick='openModalEdit(@json($p))' class="p-2 bg-blue-50 text-secondary hover:bg-secondary hover:text-white rounded-xl transition-all border border-blue-200" title="Edit Data Penghuni">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>
                                    <!-- Account Setup -->
                                    <button onclick='openModalAkun(@json($p))' class="p-2 bg-violet-50 text-violet-600 hover:bg-violet-600 hover:text-white rounded-xl transition-all border border-violet-200" title="Atur Akun Login Portal">
                                        <i class="fa-solid fa-key text-xs"></i>
                                    </button>
                                    <!-- Delete -->
                                    <form method="POST" action="{{ route('admin.penyewa.destroy', $p) }}" class="inline" onsubmit="return confirmDeletePenyewa(event, '{{ $p->nama_penyewa }}', this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl transition-all border border-rose-200" title="Hapus Data">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 text-center text-textmuted">
                                <i class="fa-solid fa-users text-4xl text-slate-300 mb-2 block"></i>
                                <p class="font-bold text-textmain">Tidak ada data penghuni</p>
                                <p class="text-xs mt-1">Gunakan tombol tambah untuk mendaftarkan penghuni baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Penyewa -->
<div id="modalTambah" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Tambah Data Penghuni Baru</h3>
                <p class="text-xs text-textmuted mt-0.5">Daftarkan data diri penghuni dan tetapkan kamar kos</p>
            </div>
            <button onclick="closeModalTambah()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.penyewa.store') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Nama Lengkap Penghuni <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_penyewa" required placeholder="Contoh: Muhammad Ihsan" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Email (Username Portal)</label>
                    <input type="email" name="email" placeholder="email@contoh.com" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Password Login <span class="text-textmuted font-normal">(opsional)</span></label>
                    <input type="password" name="password" placeholder="Min. 8 karakter" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">No. WhatsApp / Telepon <span class="text-rose-500">*</span></label>
                    <input type="text" name="no_telepon" required placeholder="081234567890" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Pilih Kamar Kos</label>
                    <select name="kamar_id" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="">-- Tetapkan Nanti --</option>
                        @foreach ($kamarKosong as $kk)
                            <option value="{{ $kk->id }}">Kamar {{ $kk->nomor_kamar }} ({{ $kk->tipe_kamar ?? 'Standar' }} - {{ rupiah($kk->harga_kamar) }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Asal KTP / Asal Kota</label>
                <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Diponegoro No. 12, Pekanbaru" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Mulai Masuk</label>
                    <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Status Masa Sewa</label>
                    <select name="status_sewa" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Aktif" selected>Aktif Menghuni</option>
                        <option value="Keluar">Sudah Keluar</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalTambah()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Simpan Penghuni</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Penyewa -->
<div id="modalEdit" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scrollbar border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base sm:text-lg font-black text-textmain">Edit Data Penghuni</h3>
                <p class="text-xs text-textmuted mt-0.5">Perbarui informasi kontak, nomor kamar, atau status tinggal</p>
            </div>
            <button onclick="closeModalEdit()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="formEdit" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Nama Lengkap Penghuni <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_nama" name="nama_penyewa" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">No. WhatsApp <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_telepon" name="no_telepon" required class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Pilih Kamar</label>
                    <select id="edit_kamarId" name="kamar_id" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="">-- Kosongkan Kamar --</option>
                        @foreach ($allKamar as $ak)
                            <option value="{{ $ak->id }}">Kamar {{ $ak->nomor_kamar }} ({{ $ak->status_kamar }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Asal</label>
                <textarea id="edit_alamat" name="alamat" rows="2" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Tanggal Mulai Masuk</label>
                    <input type="date" id="edit_tanggalMasuk" name="tanggal_masuk" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-textmain mb-1.5">Status Sewa</label>
                    <select id="edit_statusSewa" name="status_sewa" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                        <option value="Aktif">Aktif Menghuni</option>
                        <option value="Keluar">Sudah Keluar</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalEdit()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-secondary hover:bg-secondary-dark text-white rounded-xl shadow-md shadow-secondary/30 transition-all">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Atur Akun Portal Penyewa -->
<div id="modalAkun" class="fixed inset-0 bg-primary/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-surface rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-lineborder">
        <div class="flex items-center justify-between pb-4 border-b border-lineborder">
            <div>
                <h3 class="text-base font-black text-textmain">Atur Akun Login Portal</h3>
                <p class="text-xs text-textmuted mt-0.5">Kelola email dan password akun penghuni</p>
            </div>
            <button onclick="closeModalAkun()" class="w-8 h-8 rounded-full bg-bglight text-textmuted hover:text-textmain flex items-center justify-center">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="formAkun" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PATCH')

            <div class="p-3.5 bg-blue-50/70 border border-blue-200 rounded-2xl text-xs text-textmain flex items-center gap-2.5">
                <i class="fa-solid fa-user-circle text-secondary text-base"></i>
                <div>
                    <span class="text-textmuted text-[10px] block font-bold uppercase">Nama Penghuni:</span>
                    <strong id="akun_namaLabel" class="text-primary font-bold">-</strong>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Alamat Email Login <span class="text-rose-500">*</span></label>
                <input type="email" id="akun_email" name="email" required placeholder="email@contoh.com" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-textmain mb-1.5">Password Baru</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full text-xs p-3 rounded-xl border border-lineborder bg-surface focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                <span class="text-[10px] text-textmuted mt-1 block">Minimal 8 karakter</span>
            </div>

            <div class="pt-3 flex justify-end gap-2.5 border-t border-lineborder">
                <button type="button" onclick="closeModalAkun()" class="px-5 py-2.5 text-xs font-semibold text-textmuted hover:bg-bglight rounded-xl transition-all">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-primary hover:bg-primary-light text-white rounded-xl shadow-md transition-all">Simpan Akun</button>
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
        document.getElementById('formEdit').action = `/admin/penyewa/${data.id}`;
        document.getElementById('edit_nama').value = data.nama_penyewa;
        document.getElementById('edit_telepon').value = data.no_telepon;
        document.getElementById('edit_kamarId').value = data.kamar_id || '';
        document.getElementById('edit_alamat').value = data.alamat || '';
        document.getElementById('edit_tanggalMasuk').value = data.tanggal_masuk ? data.tanggal_masuk.substring(0, 10) : '';
        document.getElementById('edit_statusSewa').value = data.status_sewa || 'Aktif';
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function closeModalEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function openModalAkun(data) {
        document.getElementById('formAkun').action = `/admin/penyewa/${data.id}/akun`;
        document.getElementById('akun_namaLabel').innerText = data.nama_penyewa;
        document.getElementById('akun_email').value = data.email || '';
        document.getElementById('modalAkun').classList.remove('hidden');
    }
    function closeModalAkun() {
        document.getElementById('modalAkun').classList.add('hidden');
    }

    function openModalKtp(url, nama) {
        Swal.fire({
            title: `Foto KTP — ${nama}`,
            imageUrl: url,
            imageAlt: `KTP ${nama}`,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#2563EB',
            width: 520,
        });
    }

    function confirmDeletePenyewa(e, nama, form) {
        e.preventDefault();
        Swal.fire({
            title: `Hapus Data ${nama}?`,
            text: 'Data penghuni dan relasi pembayarannya akan dihapus dari sistem.',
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
