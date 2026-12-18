<?php

declare(strict_types=1);

namespace App\Services\Rewards;

use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PointService
{
    // Tambah Poin (Earning)
    public function addPoints(User $user, int $amount, string $source, string $desc)
    {
        DB::transaction(function () use ($user, $amount, $source, $desc) {
            PointTransaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'source_type' => $source,
                'description' => $desc,
            ]);
            $user->increment('current_points', $amount);
        });
    }

    // Tukar Poin (Redeeming)
}
