<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
// GANTI INI: Pakai Custom Channel Anda
use Illuminate\Notifications\Notification;

class OrderCancelled extends Notification implements ShouldQueue
{
    use Queueable;

    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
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
            'title' => 'Pesanan Dibatalkan',
            'body' => 'Pesanan #'.$this->order->order_number.' telah dibatalkan oleh Admin.',
            'link' => url('/user/orders/'.$this->order->id),
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->error()
            ->subject('PENTING: Pesanan #'.$this->order->order_number.' Dibatalkan')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('We regret to inform you that your order #'.$this->order->order_number.' has been CANCELLED.')
            ->line('**Reason/Note:** '.($this->order->notes ?? 'No specific reason provided.'))
            ->line('If you have already paid, the refund process will start shortly.')
            ->action('View Order Details', url('/user/orders/'.$this->order->id));
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Pesanan Dibatalkan',
            'message' => 'Pesanan #'.$this->order->order_number.' telah dibatalkan.',
            'order_id' => $this->order->id,
            'link' => '/user/orders/'.$this->order->id, // Tambahkan link biar bisa diklik di lonceng
            'type' => 'order_cancelled',
        ];
    }
}
