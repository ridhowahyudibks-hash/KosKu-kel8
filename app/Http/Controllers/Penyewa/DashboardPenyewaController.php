<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardPenyewaController extends Controller
{
    /**
     * Halaman dashboard penyewa setelah login.
     */
    public function index()
    {
        /** @var \App\Models\Penyewa $penyewa */
        $penyewa = Auth::guard('penyewa')->user();

        // Muat relasi yang dibutuhkan
        $penyewa->load(['kamar', 'pembayarans' => function ($q) {
            $q->latest()->limit(5);
        }]);

        // Hitung tagihan yang belum lunas
        $belumLunas = $penyewa->pembayarans()
            ->where('status_bayar', 'Belum Lunas')
            ->count();

        // Booking aktif
        $bookingAktif = $penyewa->bookings()
            ->whereIn('status_booking', ['Menunggu Verifikasi', 'Disetujui'])
            ->latest()
            ->first();

        // Riwayat pembayaran
        $riwayatBayar = $penyewa->pembayarans()
            ->with('kamar')
            ->latest()
            ->get();

        $settings = Pengaturan::pluck('nilai', 'kunci')->toArray();

        return view('penyewa.dashboard', compact(
            'penyewa',
            'belumLunas',
            'bookingAktif',
            'riwayatBayar',
            'settings'
        ));
    }

    /**
     * Cetak atau lihat kwitansi resmi oleh penyewa.
     */
    public function kwitansi(Pembayaran $pembayaran)
    {
        $penyewa = Auth::guard('penyewa')->user();

        // Pastikan kwitansi milik penyewa yang sedang login
        if ($pembayaran->penyewa_id !== $penyewa->id) {
            abort(403, 'Akses ditolak: Kwitansi ini bukan milik Anda.');
        }

        $pembayaran->load(['penyewa', 'kamar']);
        $kosName = Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin');
        $kosAlamat = Pengaturan::getVal('alamat_kos', 'Bengkalis, Riau');

        return view('admin.pembayaran.kwitansi', compact('pembayaran', 'kosName', 'kosAlamat'));
    }

    /**
     * Konfirmasi pembayaran sewa kamar bulanan oleh penyewa (upload bukti transfer).
     */
    public function konfirmasiPembayaran(Request $request)
    {
        /** @var \App\Models\Penyewa $penyewa */
        $penyewa = Auth::guard('penyewa')->user();

        if (!$penyewa->kamar_id) {
            return back()->with('error', 'Anda belum memiliki kamar aktif untuk konfirmasi pembayaran.');
        }

        $validated = $request->validate([
            'bulan_tagihan' => 'required|string',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required|string',
            'bukti_pembayaran' => 'required|image|max:3072',
            'keterangan' => 'nullable|string',
        ], [
            'bukti_pembayaran.required' => 'Bukti struk/transfer wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti harus berupa gambar foto/screenshot.',
        ]);

        $path = $request->file('bukti_pembayaran')->store('kwitansi', 'public');

        $pembayaran = Pembayaran::create([
            'penyewa_id' => $penyewa->id,
            'kamar_id' => $penyewa->kamar_id,
            'bulan_tagihan' => $validated['bulan_tagihan'],
            'jumlah_bayar' => $validated['jumlah_bayar'],
            'tanggal_bayar' => $validated['tanggal_bayar'],
            'metode_bayar' => $validated['metode_bayar'],
            'bukti_pembayaran' => $path,
            'status_bayar' => 'Belum Lunas', // Menunggu verifikasi admin
            'keterangan' => $validated['keterangan'] ?? ('Konfirmasi pembayaran sewa dari penyewa ' . $penyewa->nama_penyewa),
        ]);

        // Catat notifikasi bahwa penyewa telah mengunggah bukti
        $adminWa = Pengaturan::getVal('no_wa_admin', '');
        if ($adminWa) {
            $pesan = "Halo Admin Kos Griya Putri Berkat Yakin, penyewa {$penyewa->nama_penyewa} (Kamar " . ($penyewa->kamar->nomor_kamar ?? '-') . ") telah mengunggah konfirmasi pembayaran sewa untuk periode {$validated['bulan_tagihan']} sebesar Rp " . number_format($validated['jumlah_bayar'], 0, ',', '.') . ". Mohon verifikasi di panel admin.";
            Notifikasi::kirimPesan($adminWa, $pesan, $penyewa->id, 'Tagihan');
        }

        return back()->with('success', 'Konfirmasi pembayaran berhasil dikirim! Admin akan segera memverifikasi bukti transfer Anda.');
    }

    /**
     * Update profil penyewa mandiri.
     */
    public function updateProfil(Request $request)
    {
        /** @var \App\Models\Penyewa $penyewa */
        $penyewa = Auth::guard('penyewa')->user();

        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:30',
            'alamat' => 'nullable|string|max:500',
        ]);

        $penyewa->update($validated);

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }

    /**
     * Update password akun penyewa mandiri.
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\Penyewa $penyewa */
        $penyewa = Auth::guard('penyewa')->user();

        $request->validate([
            'old_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        if (!Hash::check($request->old_password, $penyewa->password)) {
            return back()->withErrors(['old_password' => 'Password lama Anda tidak sesuai.']);
        }

        $penyewa->update([
            'password' => $request->password,
        ]);

        return back()->with('success', 'Password Anda berhasil diperbarui!');
    }
}
