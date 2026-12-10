<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Penyewa;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminFinanceApiController extends Controller
{
    // --- PEMBAYARAN ---
    public function pembayaranIndex(Request $request)
    {
        $query = Pembayaran::with(['penyewa', 'kamar']);
        if ($bulan = $request->query('bulan')) {
            $query->where('bulan_tagihan', 'like', "%$bulan%");
        }
        if ($status = $request->query('status')) {
            $query->where('status_bayar', $status);
        }

        return response()->json([
            'data' => $query->latest('tanggal_bayar')->latest('id')->get(),
        ]);
    }

    public function pembayaranStore(Request $request)
    {
        $validated = $request->validate([
            'penyewa_id' => 'required|exists:penyewa,id',
            'bulan_tagihan' => 'required|string',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required|string',
            'status_bayar' => 'required|string|in:Lunas,Belum Lunas',
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|image|max:3072',
        ]);

        $penyewa = Penyewa::findOrFail($validated['penyewa_id']);
        $validated['kamar_id'] = $penyewa->kamar_id;

        if ($request->hasFile('bukti_pembayaran')) {
            $validated['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('kwitansi', 'public');
        }

        $pembayaran = Pembayaran::catatPembayaran($validated);

        return response()->json(['message' => 'Pembayaran berhasil dicatat!', 'data' => $pembayaran->load(['penyewa', 'kamar'])], 201);
    }

    public function pembayaranUpdate(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'bulan_tagihan' => 'required|string',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required|string',
            'status_bayar' => 'required|string|in:Lunas,Belum Lunas',
            'keterangan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            }
            $validated['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('kwitansi', 'public');
        }

        $wasLunas = $pembayaran->status_bayar === 'Lunas';
        $pembayaran->update($validated);

        if (!$wasLunas && $validated['status_bayar'] === 'Lunas') {
            Transaksi::firstOrCreate(
                ['id_referensi' => $pembayaran->id, 'kategori' => 'Pembayaran Sewa'],
                [
                    'tanggal_transaksi' => $validated['tanggal_bayar'],
                    'jenis_transaksi' => 'Pemasukan',
                    'jumlah' => $validated['jumlah_bayar'],
                    'keterangan' => 'Sewa Kos Periode ' . $validated['bulan_tagihan'] . ' (' . ($pembayaran->penyewa->nama_penyewa ?? 'Penyewa') . ')',
                ]
            );

            if ($pembayaran->penyewa) {
                $pesan = "Halo {$pembayaran->penyewa->nama_penyewa}, pembayaran sewa kos Kamar " . ($pembayaran->kamar->nomor_kamar ?? '-') . " periode {$validated['bulan_tagihan']} sebesar Rp " . number_format($validated['jumlah_bayar'], 0, ',', '.') . " telah DIKONFIRMASI dan berstatus LUNAS. Terima kasih!";
                Notifikasi::kirimPesan($pembayaran->penyewa->no_telepon, $pesan, $pembayaran->penyewa->id, 'Kwitansi');
            }
        } elseif ($wasLunas && $validated['status_bayar'] === 'Belum Lunas') {
            Transaksi::where('id_referensi', $pembayaran->id)->where('kategori', 'Pembayaran Sewa')->delete();
        }

        return response()->json(['message' => 'Data pembayaran berhasil diperbarui!', 'data' => $pembayaran->fresh(['penyewa', 'kamar'])]);
    }

    public function pembayaranKwitansi(Pembayaran $pembayaran)
    {
        $pembayaran->load(['penyewa', 'kamar']);
        return response()->json([
            'pembayaran' => $pembayaran,
            'kos_name' => Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin'),
            'kos_alamat' => Pengaturan::getVal('alamat_kos', 'Bengkalis, Riau'),
            'nama_pemilik' => Pengaturan::getVal('nama_pemilik', 'Pengelola Kos Griya Putri Berkat Yakin'),
        ]);
    }

    public function pembayaranDestroy(Pembayaran $pembayaran)
    {
        if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        Transaksi::where('id_referensi', $pembayaran->id)->where('kategori', 'Pembayaran Sewa')->delete();
        $pembayaran->delete();

        return response()->json(['message' => 'Data pembayaran berhasil dihapus.']);
    }

    // --- TRANSAKSI ---
    public function transaksiIndex(Request $request)
    {
        $query = Transaksi::query();
        if ($jenis = $request->query('jenis')) {
            $query->where('jenis_transaksi', $jenis);
        }

        return response()->json([
            'data' => $query->latest('tanggal_transaksi')->latest('id')->get(),
            'summary' => Transaksi::getSummary(),
        ]);
    }

    public function transaksiStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jenis_transaksi' => 'required|string|in:Pemasukan,Pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi = Transaksi::create($validated);

        return response()->json(['message' => 'Transaksi keuangan berhasil dicatat!', 'data' => $transaksi], 201);
    }

    public function transaksiUpdate(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jenis_transaksi' => 'required|string|in:Pemasukan,Pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi->update($validated);

        return response()->json(['message' => 'Transaksi berhasil diperbarui!', 'data' => $transaksi->fresh()]);
    }

    public function transaksiDestroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus.']);
    }

    // --- NOTIFIKASI ---
    public function notifikasiIndex()
    {
        $token = Pengaturan::getVal('wa_token', '');
        $logs = Notifikasi::with('penyewa')->latest()->get()->map(function ($item) {
            $arr = $item->toArray();
            $arr['wa_link'] = Notifikasi::createWhatsAppLink($item->no_telepon, $item->isi_pesan);
            return $arr;
        });

        return response()->json([
            'data' => $logs,
            'kos_name' => Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin'),
            'gateway_mode' => !empty($token) ? 'fonnte' : 'direct_wa',
            'has_token' => !empty($token),
        ]);
    }

    public function notifikasiStatus()
    {
        $token = Pengaturan::getVal('wa_token', '');
        if (empty($token)) {
            return response()->json([
                'mode' => 'direct_wa',
                'connected' => true,
                'message' => 'Mode Direct WhatsApp aktif (tanpa token Fonnte). Pesan akan dibuka langsung melalui WhatsApp Web/Desktop.',
            ]);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(8)->withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/device');

            $json = $response->json() ?? [];
            $ok = $response->successful() && ($json['status'] ?? false) === true;

            return response()->json([
                'mode' => 'fonnte',
                'connected' => $ok,
                'device' => $json['device'] ?? null,
                'message' => $ok
                    ? 'Fonnte WhatsApp Gateway terhubung dan siap mengirim otomatis.'
                    : ('Token Fonnte terpasang namun belum terhubung: ' . ($json['reason'] ?? 'Periksa perangkat di Fonnte.')),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'mode' => 'fonnte',
                'connected' => false,
                'message' => 'Gagal menghubungi server Fonnte: ' . $e->getMessage(),
            ]);
        }
    }

    public function notifikasiKirim(Request $request)
    {
        $validated = $request->validate([
            'no_telepon' => 'required|string',
            'isi_pesan' => 'required|string',
            'jenis_pesan' => 'required|string',
            'penyewa_id' => 'nullable|exists:penyewa,id',
        ]);

        $token = Pengaturan::getVal('wa_token', '');
        $notif = Notifikasi::kirimPesan(
            $validated['no_telepon'],
            $validated['isi_pesan'],
            $validated['penyewa_id'] ?? null,
            $validated['jenis_pesan']
        );

        $waLink = Notifikasi::createWhatsAppLink($validated['no_telepon'], $validated['isi_pesan']);
        $mode = !empty($token) ? 'fonnte' : 'direct_wa';

        if ($mode === 'fonnte' && $notif->status_kirim === 'Gagal') {
            $msg = 'Pengiriman via Fonnte gagal (cek token/device Fonnte). Log dicatat sebagai Gagal — kamu tetap bisa kirim manual lewat WhatsApp.';
        } elseif ($mode === 'fonnte') {
            $msg = 'Pesan WhatsApp berhasil dikirim otomatis via Fonnte Gateway!';
        } else {
            $msg = 'Notifikasi dicatat. Membuka WhatsApp untuk mengirim pesan...';
        }

        return response()->json([
            'message' => $msg,
            'data' => $notif,
            'wa_link' => $waLink,
            'gateway_mode' => $mode,
        ], 201);
    }

    // --- PENGATURAN ---
    public function pengaturanIndex()
    {
        return response()->json([
            'settings' => Pengaturan::pluck('nilai', 'kunci')->toArray(),
        ]);
    }

    public function pengaturanProfil(Request $request)
    {
        $fields = ['nama_kos', 'alamat_kos', 'no_wa_admin', 'nama_pemilik', 'wa_token', 'no_rekening'];
        foreach ($fields as $f) {
            if ($request->has($f)) {
                Pengaturan::setVal($f, $request->input($f, '') ?? '');
            }
        }

        return response()->json([
            'message' => 'Pengaturan profil kos dan token WA Gateway berhasil disimpan!',
            'settings' => Pengaturan::pluck('nilai', 'kunci')->toArray(),
        ]);
    }

    public function pengaturanPassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'Password lama salah.'], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json(['message' => 'Password akun berhasil diubah!']);
    }
}
