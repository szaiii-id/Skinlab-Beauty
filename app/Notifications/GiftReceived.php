<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable; // Required for Queue
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class GiftReceived extends Notification implements ShouldQueue
{
    use Queueable;

    protected $reward;

    public function __construct($reward)
    {
        $this->reward = $reward;
    }

    public function via($notifiable)
    {
        // Use your Custom Channel and Database
        return [FcmChannel::class, 'database'];
    }

    /**
     * Data for your Custom FcmChannel
     */
    public function toFcm($notifiable)
    {
        return [
            'title' => 'Kamu Menerima Hadiah',
            'body' => 'Selamat! Kamu mendapat: '.$this->reward->name,
            'link' => url('/user/rewards'),
        ];
    }

    /**
     * Data for Database Notification
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'Hadiah Baru',
            'message' => $this->reward->name,
            'link' => '/user/rewards',
        ];
    }
}
