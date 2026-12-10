<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Penyewa;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->query('bulan');
        $status = $request->query('status');
        $query = Pembayaran::with(['penyewa', 'kamar']);

        if ($bulan) {
            $query->where('bulan_tagihan', 'like', "%$bulan%");
        }

        if ($status) {
            $query->where('status_bayar', $status);
        }

        $listPembayaran = $query->latest('tanggal_bayar')->latest('id')->get();
        $penyewaAktif = Penyewa::with('kamar')->where('status_sewa', 'Aktif')->get();

        return view('admin.pembayaran.index', compact('listPembayaran', 'penyewaAktif', 'bulan', 'status'));
    }

    public function store(Request $request)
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
            $path = $request->file('bukti_pembayaran')->store('kwitansi', 'public');
            $validated['bukti_pembayaran'] = $path;
        }

        Pembayaran::catatPembayaran($validated);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dicatat!');
    }

    public function update(Request $request, Pembayaran $pembayaran)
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
            $path = $request->file('bukti_pembayaran')->store('kwitansi', 'public');
            $validated['bukti_pembayaran'] = $path;
        }

        $wasLunas = $pembayaran->status_bayar === 'Lunas';
        $pembayaran->update($validated);

        // Jika berubah menjadi Lunas, sinkronisasi ke Transaksi Keuangan & Notifikasi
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
            // Hapus transaksi jika dibatalkan status lunasnya
            Transaksi::where('id_referensi', $pembayaran->id)->where('kategori', 'Pembayaran Sewa')->delete();
        }

        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil diperbarui!');
    }

    public function kwitansi(Pembayaran $pembayaran)
    {
        $pembayaran->load(['penyewa', 'kamar']);
        $kosName = Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin');
        $kosAlamat = Pengaturan::getVal('alamat_kos', 'Bengkalis, Riau');

        return view('admin.pembayaran.kwitansi', compact('pembayaran', 'kosName', 'kosAlamat'));
    }

    public function destroy(Pembayaran $pembayaran)
    {
        if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        // Hapus transaksi keuangan terkait jika ada
        Transaksi::where('id_referensi', $pembayaran->id)->where('kategori', 'Pembayaran Sewa')->delete();
        $pembayaran->delete();

        return redirect()->route('admin.pembayaran.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
