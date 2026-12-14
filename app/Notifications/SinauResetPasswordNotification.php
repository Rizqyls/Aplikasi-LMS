<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class SinauResetPasswordNotification extends ResetPassword
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = $this->resetUrl($notifiable);
        $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Reset Kata Sandi — LMS Sinau UNJANI')
            ->greeting('Halo, '.$notifiable->name)
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun LMS Sinau Anda.')
            ->action('Atur Ulang Kata Sandi', $resetUrl)
            ->line("Tautan reset kata sandi ini hanya berlaku selama {$expireMinutes} menit dan hanya dapat digunakan satu kali.")
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan email ini. Kata sandi Anda tidak akan berubah.')
            ->salutation("Salam,\nTim LMS Sinau — Universitas Jenderal Achmad Yani");
    }
}
