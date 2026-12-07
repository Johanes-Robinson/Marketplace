<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    protected function buildMailMessage($url): MailMessage
    {
        $expiresIn = config('auth.verification.expire', 60);

        return (new MailMessage)
            ->subject('Verifikasi Email - Binusian Market')
            ->greeting('Selamat datang di Binusian Market!')
            ->line('Verifikasi alamat email Anda untuk mengaktifkan akses ke akun Binusian Market.')
            ->action('Verifikasi Email', $url)
            ->line('Tautan verifikasi ini berlaku selama '.$expiresIn.' menit.')
            ->line('Jika Anda tidak membuat akun, abaikan email ini.')
            ->salutation('Binusian Market');
    }
}
