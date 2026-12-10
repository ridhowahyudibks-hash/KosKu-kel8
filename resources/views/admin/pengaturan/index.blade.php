@extends('layouts.app', ['title' => 'Pengaturan Sistem Kos'])

@section('content')
<div class="space-y-6 max-w-5xl">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="p-2 bg-blue-50 text-[#2563EB] rounded-xl">
                    <i class="fa-solid fa-gears text-xl"></i>
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#142B4A] tracking-tight">Pengaturan Sistem & Profil Kos</h1>
                    <p class="text-xs text-[#64748B]">Kelola profil properti, nomor rekening pembayaran, token Fonnte WhatsApp Gateway, dan keamanan akun pengelola.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Integrasi Layanan Eksternal Status Card -->
    <div class="grid grid-cols-1 gap-4">
        <!-- WhatsApp Gateway Status -->
        <div class="p-4 rounded-2xl bg-white border border-[#E2E8F0] shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <div class="text-xs font-bold text-[#172B4D]">WhatsApp Gateway</div>
                    <div class="text-[11px] text-[#64748B]">
                        @if (!empty($settings['wa_token']))
                            <span class="text-emerald-600 font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Fonnte API Aktif
                            </span>
                        @else
                            <span class="text-sky-600 font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> Direct WA Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <span class="text-[10px] px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Siap</span>
        </div>
    </div>

    <!-- Profil & Gateway Form -->
    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm">
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center font-bold">
                <i class="fa-solid fa-hotel"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-[#172B4D]">Informasi Properti & Rekening Pembayaran</h2>
                <p class="text-xs text-[#64748B]">Data ini digunakan otomatis pada landing page, kwitansi, dan pesan tagihan.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pengaturan.profil') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Nama Kos / Properti <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_kos" value="{{ old('nama_kos', $settings['nama_kos'] ?? 'Kos Griya Putri Berkat Yakin') }}" required class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Nama Pemilik / Pengelola <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $settings['nama_pemilik'] ?? 'Pengelola Kos Griya Putri Berkat Yakin') }}" required class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Nomor WhatsApp Admin (Untuk Tamu) <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                            <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                        </span>
                        <input type="text" name="no_wa_admin" value="{{ old('no_wa_admin', $settings['no_wa_admin'] ?? '6281234567890') }}" required placeholder="Contoh: 6281234567890" class="w-full text-xs pl-9 pr-3.5 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                    </div>
                    <span class="text-[11px] text-slate-400 mt-1 block">Gunakan kode negara (62...) agar link chat otomatis berfungsi langsung.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Rekening Pembayaran DP & Sewa <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>
                        <input type="text" name="no_rekening" value="{{ old('no_rekening', $settings['no_rekening'] ?? 'BCA 1234-567-890 a/n Kos Griya Putri Berkat Yakin') }}" required class="w-full text-xs pl-9 pr-3.5 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                    </div>
                    <span class="text-[11px] text-slate-400 mt-1 block">Ditampilkan pada modal booking tamu untuk transfer DP.</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Alamat Lengkap Kos <span class="text-rose-500">*</span></label>
                <textarea name="alamat_kos" rows="2" required class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50 leading-relaxed">{{ old('alamat_kos', $settings['alamat_kos'] ?? 'Jl. Raya Griya Putri No. 10, Indonesia') }}</textarea>
            </div>

            <!-- Fonnte Gateway Setup -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-[#172B4D] uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-emerald-500 text-sm"></i>
                        Token Fonnte WhatsApp Gateway (Opsional)
                    </h3>
                    <a href="https://fonnte.com" target="_blank" class="text-xs text-[#2563EB] hover:underline font-semibold flex items-center gap-1">
                        <span>Daftar / Buka Fonnte.com</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>
                <p class="text-[11px] text-[#64748B] leading-relaxed">
                    Jika Anda memiliki API Token Fonnte, masukkan di bawah ini untuk mengaktifkan pengiriman background tanpa membuka WhatsApp Web. Jika dikosongkan, sistem tetap berjalan lancar menggunakan tombol <strong>Direct WhatsApp Web</strong> (gratis).
                </p>
                <input type="text" name="wa_token" value="{{ old('wa_token', $settings['wa_token'] ?? '') }}" placeholder="Masukkan Fonnte API Token (misal: 2a9b3c4d5e...)" class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-white font-mono">
            </div>

            <div class="pt-2 text-right">
                <button type="submit" class="px-6 py-2.5 bg-[#2563EB] hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                    <i class="fa-solid fa-save mr-1.5"></i> Simpan Profil & Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Ganti Password Admin Form -->
    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm">
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-[#172B4D]">Keamanan Akun Pengelola (Admin)</h2>
                <p class="text-xs text-[#64748B]">Perbarui kata sandi akun admin secara berkala untuk menjaga keamanan data kos.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pengaturan.password') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Password Lama <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="password" id="old_password" name="old_password" required placeholder="••••••••" class="w-full text-xs p-3 pr-9 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                        <button type="button" onclick="togglePass('old_password', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="password" id="new_password" name="new_password" required placeholder="Minimal 6 karakter" class="w-full text-xs p-3 pr-9 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                        <button type="button" onclick="togglePass('new_password', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#172B4D] mb-1.5">Konfirmasi Password Baru <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" required placeholder="Ulangi password baru" class="w-full text-xs p-3 pr-9 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-slate-50/50">
                        <button type="button" onclick="togglePass('new_password_confirmation', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-2 text-right">
                <button type="submit" class="px-6 py-2.5 bg-[#142B4A] hover:bg-slate-900 text-white rounded-xl text-xs font-bold shadow-sm transition">
                    <i class="fa-solid fa-key mr-1.5"></i> Perbarui Password Admin
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
