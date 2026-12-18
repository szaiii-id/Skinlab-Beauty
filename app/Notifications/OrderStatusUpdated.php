<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
// GANTI INI: Pakai Custom Channel Anda
use Illuminate\Notifications\Notification;

class OrderStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        // NO EMAIL (Sesuai request Anda, biar gak nyepam email)
        // Kirim ke Database (Lonceng) & Push Notif (HP/Web)
        return ['database', FcmChannel::class];
    }

    /**
     * FIX: Return Array Sederhana untuk Custom Channel
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Pembaruan Pesanan',
            'body' => 'Pesanan #'.$this->order->order_number.' sekarang: '.($this->order->order_status?->label() ?? ''),
            'link' => url('/user/orders/'.$this->order->id),
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Pembaruan Pesanan',
            'message' => 'Status berubah menjadi '.($this->order->order_status?->label() ?? ''),
            'order_id' => $this->order->id,
            'link' => '/user/orders/'.$this->order->id, // Tambahkan link
            'type' => 'order_update',
        ];
    }
}
