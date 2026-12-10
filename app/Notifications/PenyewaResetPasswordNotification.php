<?php

namespace App\Notifications;

use App\Models\Pengaturan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PenyewaResetPasswordNotification extends Notification
{
    use Queueable;

    public string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = route('penyewa.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $kosName = Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin');

        return (new MailMessage)
            ->subject('Reset Kata Sandi Akun Penyewa - ' . $kosName)
            ->greeting('Halo, ' . ($notifiable->nama_penyewa ?? 'Penyewa') . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun penyewa Anda di ' . $kosName . '.')
            ->action('Atur Ulang Kata Sandi', $resetUrl)
            ->line('Tautan reset kata sandi ini hanya berlaku selama 60 menit.')
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, silakan abaikan email ini.');
    }
}
