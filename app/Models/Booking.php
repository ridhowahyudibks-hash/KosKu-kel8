<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';

    protected $fillable = [
        'penyewa_id',
        'kamar_id',
        'nama_pemesan',
        'no_telepon',
        'tanggal_booking',
        'tanggal_rencana_masuk',
        'status_booking',
        'jumlah_dp',
        'bukti_bayar',
        'catatan',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'date',
            'tanggal_rencana_masuk' => 'date',
            'jumlah_dp' => 'decimal:2',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    /**
     * Method verifikasiDP() sesuai PDF (FR05)
     * Otomatis memicu:
     * 1. Perubahan status kamar
     * 2. Pembuatan data penyewa baru (jika belum ada) atau penugasan kamar ke akun penyewa aktif
     * 3. Pembuatan Transaksi keuangan (Pemasukan Uang Muka DP)
     * 4. Pengiriman Notifikasi WhatsApp
     */
    public function verifikasiDP(string $status, ?string $catatanAdmin = null): bool
    {
        $this->update([
            'status_booking' => $status,
            'catatan_admin' => $catatanAdmin,
        ]);

        if ($status === 'Disetujui') {
            // 1. Dapatkan akun penyewa (utamakan relasi penyewa_id jika sudah login saat booking)
            $penyewa = null;
            if ($this->penyewa_id) {
                $penyewa = Penyewa::find($this->penyewa_id);
            }

            if ($penyewa) {
                // Update kamar dan status penyewa yang sudah ada
                $penyewa->update([
                    'kamar_id' => $this->kamar_id,
                    'tanggal_masuk' => $this->tanggal_rencana_masuk ?? now(),
                    'status_sewa' => 'Aktif',
                ]);
            } else {
                // Buat data penyewa otomatis jika belum ada akun
                $penyewa = Penyewa::firstOrCreate(
                    ['no_telepon' => $this->no_telepon],
                    [
                        'nama_penyewa' => $this->nama_pemesan,
                        'alamat' => $this->catatan ?? 'Penyewa baru dari Booking online',
                        'kamar_id' => $this->kamar_id,
                        'tanggal_masuk' => $this->tanggal_rencana_masuk ?? now(),
                        'status_sewa' => 'Aktif',
                    ]
                );

                // Hubungkan booking ke penyewa
                $this->update(['penyewa_id' => $penyewa->id]);
            }

            // 2. Ubah status kamar menjadi 'Terisi'
            if ($this->kamar) {
                $this->kamar->update(['status_kamar' => 'Terisi']);
            }

            // 3. Catat Transaksi Keuangan (Booking menghasilkan Transaksi)
            Transaksi::create([
                'tanggal_transaksi' => now()->toDateString(),
                'jenis_transaksi' => 'Pemasukan',
                'kategori' => 'Uang Muka DP',
                'jumlah' => $this->jumlah_dp,
                'keterangan' => 'DP Booking Kamar ' . ($this->kamar->nomor_kamar ?? '-') . ' atas nama ' . $this->nama_pemesan,
                'id_referensi' => $this->id,
            ]);

            // 4. Kirim Notifikasi WhatsApp (Transaksi memicu Notifikasi)
            $pesan = "Halo {$this->nama_pemesan}, pembayaran Uang Muka (DP) sebesar Rp " . number_format($this->jumlah_dp, 0, ',', '.') . " untuk pemesanan Kamar " . ($this->kamar->nomor_kamar ?? '-') . " telah DISETUJUI dan terverifikasi. Selamat bergabung di Kos Griya Putri Berkat Yakin!";
            if ($catatanAdmin) {
                $pesan .= " Catatan admin: $catatanAdmin.";
            }
            Notifikasi::kirimPesan($this->no_telepon, $pesan, $penyewa->id, 'Konfirmasi Booking');

        } elseif ($status === 'Ditolak') {
            // Kembalikan status kamar ke 'Kosong'
            if ($this->kamar) {
                $this->kamar->update(['status_kamar' => 'Kosong']);
            }

            $pesan = "Halo {$this->nama_pemesan}, mohon maaf verifikasi DP pemesanan kamar " . ($this->kamar->nomor_kamar ?? '-') . " belum dapat disetujui. " . ($catatanAdmin ? "Keterangan: $catatanAdmin. " : "") . "Silakan hubungi admin kami.";
            Notifikasi::kirimPesan($this->no_telepon, $pesan, $this->penyewa_id, 'Informasi');
        }

        return true;
    }
}
