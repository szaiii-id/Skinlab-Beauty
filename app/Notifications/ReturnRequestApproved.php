<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
// GANTI INI: Pakai Custom Channel Anda
use Illuminate\Notifications\Notification;

class ReturnRequestApproved extends Notification implements ShouldQueue
{
    use Queueable;

    protected $returnRequest;

    public function __construct($returnRequest)
    {
        $this->returnRequest = $returnRequest;
    }

    public function via($notifiable)
    {
        // Kirim via Database (Lonceng), Email, dan Push Notif (HP/Web)
        return ['database', 'mail', FcmChannel::class];
    }

    /**
     * FIX: Return Array Sederhana untuk Custom Channel
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Pengembalian Disetujui',
            'body' => 'Permintaan pengembalian Pesanan #'.$this->returnRequest->order->order_number.' telah disetujui.',
            'link' => url('/user/returns/'.$this->returnRequest->id),
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->success() // Warna hijau (berita bagus)
            ->subject('Perlu Tindakan: Pengembalian Disetujui')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Good news! Your return request for Order #'.$this->returnRequest->order->order_number.' has been APPROVED.')
            ->line('**Next Step:** Please ship the item(s) to our warehouse within 3 days.')
            ->action('View Instructions', url('/user/returns/'.$this->returnRequest->id));
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Pengembalian Disetujui',
            'message' => 'Pengembalian untuk Pesanan #'.$this->returnRequest->order->order_number.' disetujui.',
            'return_id' => $this->returnRequest->id,
            'link' => '/user/returns/'.$this->returnRequest->id,
            'type' => 'return_approved',
        ];
    }
}
