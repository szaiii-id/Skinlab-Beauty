<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
// GANTI INI: Pakai Custom Channel Anda
use Illuminate\Notifications\Notification;

class ReviewHidden extends Notification implements ShouldQueue
{
    use Queueable;

    protected $review;

    public function __construct($review)
    {
        $this->review = $review;
    }

    public function via($notifiable)
    {
        // NO EMAIL (Sesuai request Anda, cukup Push Notif & Database sebagai peringatan)
        return ['database', FcmChannel::class];
    }

    /**
     * FIX: Return Array Sederhana untuk Custom Channel
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Ulasan Disembunyikan',
            'body' => 'Ulasanmu pada "'.$this->review->product->name.'" disembunyikan karena pedoman komunitas.',
            'link' => url('/product/'.$this->review->product->slug), // Arahkan ke produk terkait
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Ulasan Disembunyikan',
            'message' => 'Ulasanmu pada "'.$this->review->product->name.'" disembunyikan.',
            'link' => '/product/'.$this->review->product->slug,
            'type' => 'violation',
        ];
    }
}
