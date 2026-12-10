<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Models\Penyewa;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $logNotifikasi = Notifikasi::with('penyewa')->latest()->get();
        $listPenyewa = Penyewa::with('kamar')->where('status_sewa', 'Aktif')->get();
        $kosName = Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin');

        return view('admin.notifikasi.index', compact('logNotifikasi', 'listPenyewa', 'kosName'));
    }

    public function kirim(Request $request)
    {
        $validated = $request->validate([
            'no_telepon' => 'required|string',
            'isi_pesan' => 'required|string',
            'jenis_pesan' => 'required|string',
            'penyewa_id' => 'nullable|exists:penyewa,id',
        ]);

        Notifikasi::kirimPesan(
            $validated['no_telepon'],
            $validated['isi_pesan'],
            $validated['penyewa_id'] ?? null,
            $validated['jenis_pesan']
        );

        return redirect()->route('admin.notifikasi.index')->with('success', 'Notifikasi WhatsApp berhasil dikirim dan dicatat dalam log!');
    }
}
