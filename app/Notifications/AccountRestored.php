<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification; // Import Custom Channel

class AccountRestored extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        // Kirim lewat Email, Database, DAN Push Notif (FCM)
        return ['mail', 'database', FcmChannel::class];
    }

    /**
     * PUSH NOTIFICATION (FCM)
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Selamat Datang Kembali!',
            'body' => 'Akunmu telah dipulihkan. Selamat berbelanja!',
            'link' => url('/'),
        ];
    }

    /**
     * EMAIL
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->success() // Warna Hijau (Sukses)
            ->subject('Kabar Baik: Akunmu Telah Dipulihkan')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('The suspension on your account has been lifted.')
            ->line('You can now log in and shop as usual.')
            ->action('Login Now', url('/login'))
            ->line('Thank you for your patience.');
    }

    /**
     * DATABASE (Lonceng di Web)
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'Akun Dipulihkan',
            'message' => 'Akunmu aktif kembali. Selamat datang kembali!',
            'type' => 'system_info',
            'link' => '/',
        ];
    }
}
