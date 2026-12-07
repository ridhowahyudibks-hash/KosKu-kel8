<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis');
        $query = Transaksi::query();

        if ($jenis) {
            $query->where('jenis_transaksi', $jenis);
        }

        $listTransaksi = $query->latest('tanggal_transaksi')->latest('id')->get();
        $summary = Transaksi::getSummary();

        return view('admin.transaksi.index', compact('listTransaksi', 'summary', 'jenis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jenis_transaksi' => 'required|string|in:Pemasukan,Pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Transaksi::create($validated);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi keuangan baru berhasil dicatat!');
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => 'required|date',
            'jenis_transaksi' => 'required|string|in:Pemasukan,Pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi->update($validated);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
