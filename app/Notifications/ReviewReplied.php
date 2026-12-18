<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
// GANTI INI: Pakai Custom Channel Anda
use Illuminate\Support\Str;

class ReviewReplied extends Notification implements ShouldQueue
{
    use Queueable;

    protected $review;

    public function __construct($review)
    {
        $this->review = $review;
    }

    public function via($notifiable)
    {
        // NO EMAIL. Cukup notifikasi interaksi via Push & Lonceng
        return ['database', FcmChannel::class];
    }

    /**
     * FIX: Return Array Sederhana untuk Custom Channel
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Admin Membalasmu',
            'body' => 'Admin: "'.Str::limit($this->review->admin_reply, 50).'"',
            'link' => url('/product/'.$this->review->product->slug), // Link ke produk
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Balasan Ulasan',
            'message' => 'Admin membalas ulasanmu: "'.Str::limit($this->review->admin_reply, 30).'"',
            'product_id' => $this->review->product_id,
            'link' => '/product/'.$this->review->product->slug,
            'type' => 'interaction',
        ];
    }
}
