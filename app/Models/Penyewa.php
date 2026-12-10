<?php

namespace App\Models;

use App\Notifications\PenyewaResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Penyewa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'penyewa';

    protected $fillable = [
        'nama_penyewa',
        'no_telepon',
        'email',
        'password',
        'alamat',
        'foto_ktp',
        'kamar_id',
        'tanggal_masuk',
        'status_sewa',
        // OAuth Social Login
        'google_id',
        'apple_id',
        'provider',
        'avatar',
        'provider_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'provider_token', // Jangan expose OAuth token
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'password'      => 'hashed',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'penyewa_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'penyewa_id');
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'penyewa_id');
    }

    public function getCleanPhoneAttribute(): string
    {
        $clean = preg_replace('/[^0-9]/', '', $this->no_telepon);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }
        return $clean;
    }

    /**
     * Kirim notifikasi reset password melalui Email (dan WhatsApp jika token Fonnte aktif).
     */
    public function sendPasswordResetNotification($token): void
    {
        $resetUrl = route('penyewa.password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ]);

        // Kirim via Email (SMTP / Log)
        $this->notify(new PenyewaResetPasswordNotification($token));

        // Jika WhatsApp Gateway (Fonnte) terkonfigurasi dan penyewa punya no_telepon, kirim juga via WA
        $waToken = Pengaturan::getVal('wa_token', '');
        if (!empty($waToken) && !empty($this->no_telepon)) {
            $kosName = Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin');
            $pesan = "Halo *{$this->nama_penyewa}*,\n\nKami menerima permintaan reset kata sandi akun *{$kosName}* Anda.\nSilakan klik tautan berikut (berlaku 60 menit):\n{$resetUrl}\n\nAbaikan pesan ini jika Anda tidak memintanya.";
            Notifikasi::kirimPesan($this->no_telepon, $pesan, $this->id, 'Informasi');
        }

        // Khusus mode development lokal dengan MAIL_MAILER=log agar mudah diuji tanpa SMTP
        if (app()->environment('local') && config('mail.default') === 'log') {
            session()->flash('dev_reset_link', $resetUrl);
        }
    }
}
