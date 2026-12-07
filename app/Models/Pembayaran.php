<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'penyewa_id',
        'kamar_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'status_bayar',
        'bulan_tagihan',
        'metode_bayar',
        'bukti_pembayaran',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public static function catatPembayaran(array $data): self
    {
        $pembayaran = self::create($data);

        if (($data['status_bayar'] ?? 'Lunas') === 'Lunas') {
            // Catat ke Transaksi
            Transaksi::create([
                'tanggal_transaksi' => $data['tanggal_bayar'] ?? now()->toDateString(),
                'jenis_transaksi' => 'Pemasukan',
                'kategori' => 'Pembayaran Sewa',
                'jumlah' => $data['jumlah_bayar'],
                'keterangan' => 'Sewa Kos Periode ' . $data['bulan_tagihan'] . ' (ID Pembayaran #' . $pembayaran->id . ')',
                'id_referensi' => $pembayaran->id,
            ]);

           
            $penyewa = $pembayaran->penyewa;
            if ($penyewa) {
                $pesan = "Halo {$penyewa->nama_penyewa}, terima kasih! Pembayaran sewa kos Kamar {$pembayaran->kamar->nomor_kamar} periode {$pembayaran->bulan_tagihan} sebesar Rp " . number_format($pembayaran->jumlah_bayar, 0, ',', '.') . " telah berstatus LUNAS.";
                Notifikasi::kirimPesan($penyewa->no_telepon, $pesan, $penyewa->id, 'Kwitansi');
            }
        }

        return $pembayaran;
    }

    public function cekStatus(): string
    {
        return $this->status_bayar;
    }
}
