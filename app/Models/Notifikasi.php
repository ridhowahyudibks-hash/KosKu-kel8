<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Http;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    protected $fillable = [
        'penyewa_id',
        'no_telepon',
        'jenis_pesan',
        'isi_pesan',
        'status_kirim',
        'tanggal_kirim',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kirim' => 'datetime',
        ];
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    /**
     * Method kirimPesan() sesuai PDF (FR06)
     * Mengirim pesan via Fonnte WA Gateway jika token ada, serta mencatat log ke database
     */
    public static function kirimPesan(string $noHp, string $pesan, ?int $penyewaId = null, string $jenis = 'Informasi'): self
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $noHp);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        $token = Pengaturan::getVal('wa_token', '');
        $statusKirim = 'Terkirim';

        if (!empty($token)) {
            try {
                $response = Http::timeout(10)->withHeaders([
                    'Authorization' => $token,
                ])->post('https://api.fonnte.com/send', [
                    'target' => $cleanPhone,
                    'message' => $pesan,
                ]);

                $json = $response->json();
                if (!$response->successful() || (is_array($json) && isset($json['status']) && $json['status'] === false)) {
                    $statusKirim = 'Gagal';
                }
            } catch (\Exception $e) {
                $statusKirim = 'Gagal';
            }
        }

        return self::create([
            'penyewa_id' => $penyewaId,
            'no_telepon' => $cleanPhone,
            'jenis_pesan' => $jenis,
            'isi_pesan' => $pesan,
            'status_kirim' => $statusKirim,
            'tanggal_kirim' => now(),
        ]);
    }

    public static function createWhatsAppLink(string $phone, string $text): string
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }
        return 'https://api.whatsapp.com/send?phone=' . $cleanPhone . '&text=' . urlencode($text);
    }

    public function cekStatusKirim(): string
    {
        return $this->status_kirim;
    }
}
