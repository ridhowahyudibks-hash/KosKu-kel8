<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $fillable = [
        'nomor_kamar',
        'status_kamar',
        'harga_kamar',
        'fasilitas',
        'tipe_kamar',
        'foto',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'harga_kamar' => 'decimal:2',
        ];
    }

    public function penyewa(): HasMany
    {
        return $this->hasMany(Penyewa::class, 'kamar_id');
    }

    public function penyewaAktif(): HasOne
    {
        return $this->hasOne(Penyewa::class, 'kamar_id')->where('status_sewa', 'Aktif');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'kamar_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'kamar_id');
    }

    // Helper OOP methods sesuai spesifikasi PDF
    public function updateStatus(string $status): bool
    {
        return $this->update(['status_kamar' => $status]);
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('storage/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }
        return '';
    }
}
