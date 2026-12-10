@extends('layouts.app', ['title' => 'WhatsApp Gateway & Notifikasi'])

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#142B4A] tracking-tight">WhatsApp Gateway & Notifikasi</h1>
                    <p class="text-xs text-[#64748B]">Kirim pengingat tagihan, kwitansi lunas, konfirmasi booking & pengumuman kos via WA Gateway API atau Direct WhatsApp Web.</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pengaturan.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-[#172B4D] border border-slate-200 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-gear text-slate-500"></i>
                <span>Konfigurasi Token Gateway</span>
            </a>
        </div>
    </div>

    <!-- Quick Send & Gateway Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Kirim Pesan -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-[#172B4D]">Kirim Notifikasi WhatsApp Baru</h2>
                        <p class="text-xs text-[#64748B]">Pilih penerima, pilih jenis template pesan, atau kirim langsung.</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.notifikasi.kirim') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Pilih Penyewa Terdaftar</label>
                        <select name="penyewa_id" id="selectPenyewaNotif" onchange="fillNomor(this)" class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                            <option value="">-- Ketik Nomor Bebas / Pilih Penyewa --</option>
                            @foreach ($listPenyewa as $t)
                                <option value="{{ $t->id }}" data-phone="{{ $t->no_telepon }}" data-name="{{ $t->nama_penyewa }}" data-kamar="{{ $t->kamar->nomor_kamar ?? '-' }}" data-harga="{{ rupiah($t->kamar->harga_kamar ?? 0) }}">
                                    {{ $t->nama_penyewa }} (Kamar {{ $t->kamar->nomor_kamar ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Nomor WhatsApp Tujuan <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="text" id="inputNoTelepon" name="no_telepon" required placeholder="081234567890" class="w-full text-xs pl-9 pr-3.5 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Jenis Notifikasi</label>
                        <select name="jenis_pesan" id="selectJenisPesan" class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                            <option value="Tagihan">Tagihan Sewa (Reminder)</option>
                            <option value="Kwitansi">Kwitansi Lunas</option>
                            <option value="Konfirmasi Booking">Konfirmasi Booking & DP</option>
                            <option value="Informasi">Informasi / Pengumuman</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Terapkan Template Cepat</label>
                        <select id="selectTemplate" onchange="applyTemplate(this.value)" class="w-full text-xs p-3 rounded-xl border border-slate-200 bg-sky-50/50 text-[#142B4A] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2563EB]">
                            <option value="">-- Pilih Template Pesan Siap Pakai --</option>
                            <option value="tagihan">💬 Reminder Tagihan Kos</option>
                            <option value="kwitansi">🧾 Kwitansi Pembayaran Lunas</option>
                            <option value="booking">🎉 Selamat Datang / DP Diterima</option>
                            <option value="pengumuman">📢 Pengumuman Kebersihan & Fasilitas</option>
                        </select>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-[#172B4D]">Isi Pesan WhatsApp <span class="text-rose-500">*</span></label>
                        <span class="text-[11px] text-slate-400">Gunakan *teks* untuk cetak tebal di WhatsApp</span>
                    </div>
                    <textarea id="textareaPesan" name="isi_pesan" rows="5" required placeholder="Tulis pesan Anda di sini..." class="w-full text-xs p-3.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] leading-relaxed bg-slate-50/50 font-mono"></textarea>
                </div>

                <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100">
                    <button type="button" onclick="bukaWhatsAppWeb()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Kirim via Direct WhatsApp Web</span>
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#2563EB] hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Kirim Otomatis & Simpan Log</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Info WA Gateway API Card -->
        <div class="bg-gradient-to-br from-[#142B4A] to-[#1E3A8A] text-white rounded-2xl p-6 shadow-md flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Status: Fonnte & Direct Active
                    </span>
                    <i class="fa-brands fa-whatsapp text-2xl text-emerald-400"></i>
                </div>

                <div>
                    <h3 class="text-lg font-black text-white">Integrasi WhatsApp Gateway</h3>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                        Sistem Kos Griya Putri Berkat Yakin mendukung pengiriman otomatis dua jalur: <strong>Fonnte API Gateway</strong> (latar belakang) dan <strong>WhatsApp Direct</strong> (membuka aplikasi WA penerima).
                    </p>
                </div>

                <div class="p-3.5 bg-white/10 backdrop-blur rounded-xl border border-white/10 space-y-2.5">
                    <div class="text-xs font-bold text-sky-200 flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt text-amber-400"></i> Pemicu Otomatis Sistem:
                    </div>
                    <ul class="text-[11px] text-slate-200 space-y-1.5 list-disc list-inside">
                        <li>Verifikasi DP Booking disetujui admin.</li>
                        <li>Pencatatan pembayaran sewa / cetak kwitansi.</li>
                        <li>Pengingat jatuh tempo sewa penghuni kos.</li>
                    </ul>
                </div>

                <div class="p-3 bg-white/5 rounded-xl border border-white/10 text-xs">
                    <span class="text-slate-300 font-semibold block mb-1">Tips Efisiensi:</span>
                    <p class="text-[11px] text-slate-400 leading-normal">
                        Bila token gateway belum terisi atau kuota habis, gunakan tombol <strong>Kirim via Direct WhatsApp Web</strong> yang selalu gratis 100%!
                    </p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-300">
                <span>Versi: API v2 Fonnte / wa.me</span>
                <a href="{{ route('admin.pengaturan.index') }}" class="text-sky-300 hover:text-white underline font-semibold">Atur Token &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Log Riwayat Notifikasi -->
    <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#172B4D]">Riwayat Pengiriman Notifikasi (Log Database)</h3>
                <p class="text-xs text-[#64748B]">Arsip seluruh pesan pengingat, kwitansi, dan konfirmasi yang telah dikirim.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold">
                    Total: {{ $logNotifikasi->count() }} pesan
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">Waktu Kirim</th>
                        <th class="py-3.5 px-4">Penerima & Kontak</th>
                        <th class="py-3.5 px-4">Jenis Pesan</th>
                        <th class="py-3.5 px-4">Isi Pesan</th>
                        <th class="py-3.5 px-4 text-center">Status Kirim</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($logNotifikasi as $notif)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                <div class="font-semibold text-slate-700">{{ tanggalIndo($notif->tanggal_kirim) }}</div>
                                <span class="text-[10px] text-slate-400">{{ $notif->tanggal_kirim->format('H:i') }} WIB</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-[#142B4A]">{{ $notif->penyewa->nama_penyewa ?? 'Tamu / Umum' }}</div>
                                <div class="text-[11px] text-slate-500 flex items-center gap-1">
                                    <i class="fa-brands fa-whatsapp text-emerald-500 text-[10px]"></i>
                                    {{ $notif->no_telepon }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($notif->jenis_pesan === 'Tagihan')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-solid fa-clock mr-1"></i> Tagihan
                                    </span>
                                @elseif ($notif->jenis_pesan === 'Kwitansi')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-receipt mr-1"></i> Kwitansi
                                    </span>
                                @elseif ($notif->jenis_pesan === 'Konfirmasi Booking')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="fa-solid fa-check-circle mr-1"></i> Booking
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $notif->jenis_pesan }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-sm">
                                <p class="line-clamp-2 text-xs leading-relaxed">{{ $notif->isi_pesan }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if ($notif->status_kirim === 'Terkirim')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        <i class="fa-solid fa-check-double mr-1 text-[10px]"></i> Terkirim
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">
                                        {{ $notif->status_kirim }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <button type="button" onclick="kirimUlangWA('{{ $notif->no_telepon }}', `{{ addslashes($notif->isi_pesan) }}`)" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-semibold border border-emerald-200 transition">
                                    <i class="fa-brands fa-whatsapp text-xs"></i> Kirim Ulang
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-300 flex items-center justify-center mx-auto mb-2 text-lg">
                                    <i class="fa-solid fa-comments"></i>
                                </div>
                                <p class="text-xs font-medium text-slate-500">Belum ada riwayat notifikasi WhatsApp yang dicatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    let selectedName = 'Penyewa';
    let selectedKamar = '-';
    let selectedTarif = '-';

    function fillNomor(sel) {
        const opt = sel.options[sel.selectedIndex];
        const phone = opt.getAttribute('data-phone');
        if (phone) {
            document.getElementById('inputNoTelepon').value = phone;
            selectedName = opt.getAttribute('data-name') || 'Penyewa';
            selectedKamar = opt.getAttribute('data-kamar') || '-';
            selectedTarif = opt.getAttribute('data-harga') || '-';
        }
    }

    function applyTemplate(type) {
        const txt = document.getElementById('textareaPesan');
        const jenis = document.getElementById('selectJenisPesan');
        const bulanIni = '{{ date("F Y") }}';
        const kosName = '{{ $kosName }}';

        if (type === 'tagihan') {
            jenis.value = 'Tagihan';
            txt.value = `Halo Sdr/i *${selectedName}*,\n\nIni adalah pengingat ramah dari manajemen *${kosName}*.\nTagihan sewa kamar *${selectedKamar}* untuk periode *${bulanIni}* (${selectedTarif}) telah diterbitkan.\n\nMohon dapat melakukan pembayaran sebelum tanggal jatuh tempo. Terima kasih! 🙏`;
        } else if (type === 'kwitansi') {
            jenis.value = 'Kwitansi';
            txt.value = `Halo Sdr/i *${selectedName}*,\n\nPembayaran sewa kamar *${selectedKamar}* untuk periode *${bulanIni}* sebesar *${selectedTarif}* telah kami terima dengan status *LUNAS*.\nTerima kasih atas kerjasamanya! 😊`;
        } else if (type === 'booking') {
            jenis.value = 'Konfirmasi Booking';
            txt.value = `Halo Sdr/i *${selectedName}*,\n\nTerima kasih telah memesan kamar di *${kosName}*!\nUang Muka (DP) pemesanan Anda telah terverifikasi. Kami siap menyambut kedatangan Anda. Sampai jumpa! 🏠✨`;
        } else if (type === 'pengumuman') {
            jenis.value = 'Informasi';
            txt.value = `PENGUMUMAN DARI PENGELOLA *${kosName.toUpperCase()}*:\n\nKepada seluruh penghuni kos, diberitahukan bahwa akan dilakukan pembersihan area bersama pada akhir pekan ini. Mohon kerjasama dan kenyamanannya bersama. Terima kasih!`;
        }
    }

    function bukaWhatsAppWeb() {
        const phone = document.getElementById('inputNoTelepon').value.trim();
        const msg = document.getElementById('textareaPesan').value.trim();

        if (!phone) {
            alert('Mohon masukkan nomor WhatsApp tujuan!');
            return;
        }

        let clean = phone.replace(/[^0-9]/g, '');
        if (clean.startsWith('0')) {
            clean = '62' + clean.substring(1);
        }

        const url = `https://api.whatsapp.com/send?phone=${clean}&text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    }

    function kirimUlangWA(phone, msg) {
        let clean = phone.replace(/[^0-9]/g, '');
        if (clean.startsWith('0')) {
            clean = '62' + clean.substring(1);
        }
        const url = `https://api.whatsapp.com/send?phone=${clean}&text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    }
</script>
@endsection
