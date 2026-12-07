<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'tanggal_transaksi',
        'jenis_transaksi',
        'kategori',
        'jumlah',
        'keterangan',
        'id_referensi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'jumlah' => 'decimal:2',
        ];
    }

    /**
     * Helper summary kas keuangan
     */
    public static function getSummary(): array
    {
        $pemasukan = self::where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $pengeluaran = self::where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo = $pemasukan - $pengeluaran;

        return [
            'pemasukan' => (float)$pemasukan,
            'pengeluaran' => (float)$pengeluaran,
            'saldo' => (float)$saldo,
        ];
    }
}
