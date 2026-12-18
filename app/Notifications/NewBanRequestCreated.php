<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
// Import Custom Channel
use Illuminate\Notifications\Notification;

class NewBanRequestCreated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $requestingAdmin;

    protected $count;

    public function __construct($requestingAdmin, $count)
    {
        $this->requestingAdmin = $requestingAdmin;
        $this->count = $count;
    }

    public function via($notifiable)
    {
        // Kirim ke Database (Lonceng), Email, DAN Push Notif (HP/Web)
        return ['database', 'mail', FcmChannel::class];
    }

    /**
     * PUSH NOTIFICATION (Untuk Super Admin)
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Permintaan Blokir Baru',
            'body' => "Admin {$this->requestingAdmin->name} mengajukan blokir untuk {$this->count} pengguna.",
            'link' => url('/admin/ban-requests'),
        ];
    }

    /**
     * EMAIL
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Perlu Tindakan: Permintaan Blokir Baru')
            ->greeting('Hello Super Admin,')
            ->line('Admin '.$this->requestingAdmin->name.' has requested to ban '.$this->count.' users.')
            ->line('Please review the evidence and approve or reject this request.')
            ->action('Review Requests', url('/admin/ban-requests'));
    }

    /**
     * DATABASE (Lonceng Dashboard Admin)
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'Permintaan Blokir Baru',
            'message' => $this->count.' pengguna menunggu peninjauan blokir.',
            'link' => '/admin/ban-requests', // Tambahkan link agar bisa diklik
            'type' => 'alert', // Tipe notifikasi untuk icon (opsional)
        ];
    }
}
