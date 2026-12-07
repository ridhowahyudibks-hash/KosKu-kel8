<?php

if (!function_exists('rupiah')) {
    function rupiah($angka): string {
        return 'Rp ' . number_format((float)$angka, 0, ',', '.');
    }
}

if (!function_exists('tanggalIndo')) {
    function tanggalIndo($tanggal): string {
        if (!$tanggal) return '-';
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $str = substr((string)$tanggal, 0, 10);
        $pecahkan = explode('-', $str);
        if (count($pecahkan) < 3) return (string)$tanggal;
        return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }
}

if (!function_exists('statusKamarBadge')) {
    function statusKamarBadge(string $status): string {
        return match (strtolower($status)) {
            'kosong' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500"></span>Kosong</span>',
            'terisi' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800"><span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-blue-500"></span>Terisi</span>',
            'booking' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800"><span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-amber-500"></span>Booking</span>',
            default => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">' . e($status) . '</span>',
        };
    }
}

if (!function_exists('statusBayarBadge')) {
    function statusBayarBadge(string $status): string {
        return match (strtolower($status)) {
            'lunas' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800"><i class="fa-solid fa-check mr-1 text-xs"></i> Lunas</span>',
            'belum bayar', 'belum lunas' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800"><i class="fa-solid fa-clock mr-1 text-xs"></i> Belum Lunas</span>',
            default => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">' . e($status) . '</span>',
        };
    }
}

if (!function_exists('statusBookingBadge')) {
    function statusBookingBadge(string $status): string {
        return match (strtolower($status)) {
            'disetujui' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800"><i class="fa-solid fa-circle-check mr-1 text-xs"></i> Disetujui</span>',
            'menunggu verifikasi' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800"><i class="fa-solid fa-hourglass-half mr-1 text-xs"></i> Menunggu Verifikasi</span>',
            'ditolak' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800"><i class="fa-solid fa-circle-xmark mr-1 text-xs"></i> Ditolak</span>',
            default => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">' . e($status) . '</span>',
        };
    }
}
