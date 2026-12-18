<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
// GANTI INI: Pakai Custom Channel Anda
use Illuminate\Notifications\Notification;

class SkinCareRecommendation extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    protected $message;

    public function __construct($product, $message)
    {
        $this->product = $product;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        // NO EMAIL. Fokus ke Push Notification untuk marketing.
        return ['database', FcmChannel::class];
    }

    /**
     * FIX: Return Array Sederhana untuk Custom Channel
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Rekomendasi Skincare',
            'body' => 'Berdasarkan profil kulitmu, kami merekomendasikan: '.$this->product->name,
            'link' => url('/product/'.$this->product->slug), // Link langsung ke produk
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Rekomendasi Baru',
            'message' => 'Lihat rekomendasi untuk kulitmu: '.$this->product->name,
            'product_id' => $this->product->id,
            'link' => '/product/'.$this->product->slug,
            'type' => 'recommendation',
        ];
    }
}
