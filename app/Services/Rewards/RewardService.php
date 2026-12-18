<?php

declare(strict_types=1);

namespace App\Services\Rewards;

use App\Exceptions\DomainException;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\User;
use App\Models\UserReward;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RewardService
{
    // Key Cache untuk Katalog User
    public const CACHE_KEY_CATALOG = 'rewards:catalog';

    /**
     * Helper: Hapus Cache Katalog (Dipanggil Admin saat Create/Update/Delete)
     */
    public function clearCatalogCache(): void
    {
        Cache::forget(self::CACHE_KEY_CATALOG);
    }

    /**
     * User: Ambil Katalog (Cached)
     */
    public function getCatalog(): Collection
    {
        return Cache::remember(self::CACHE_KEY_CATALOG, 60 * 60 * 6, function () {
            return Reward::where('is_active', true)
                ->where('stock', '>', 0)
                ->where('is_claim_only', false)
                ->orderBy('points_required', 'asc')
                ->get();
        });
    }

    /**
     * User: Ambil Voucher Milik User
     */
    public function getUserVouchers(int $userId): Collection
    {
        return UserReward::with('reward')
            ->where('user_id', $userId)
            ->where('is_used', false)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->get();
    }

    /**
     * User: Riwayat Poin
     */
    public function getPointHistory(int $userId, int $limit = 10): array
    {
        return PointTransaction::where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'amount' => $t->amount,
                    'description' => $t->description,
                    'date' => $t->created_at->format('d M Y'),
                    'is_positive' => $t->amount > 0,
                ];
            })->toArray();
    }

    /**
     * CORE LOGIC 1: Tukar Poin (User Action)
     */
    public function redeemReward(User $user, int $rewardId): UserReward
    {
        return DB::transaction(function () use ($user, $rewardId) {

            $reward = Reward::where('id', $rewardId)->lockForUpdate()->first();

            // Validasi
            if (! $reward) {
                throw new DomainException(__('errors.not_found'));
            }
            if (! $reward->is_active) {
                throw new DomainException('Reward ini sedang tidak tersedia.');
            }
            if ($reward->is_claim_only) {
                throw new DomainException('Reward ini tidak dapat ditukar dengan poin.');
            }

            if ($reward->stock <= 0) {
                throw new DomainException('Stok reward sudah habis.');
            }

            if ($user->current_points < $reward->points_required) {
                throw new DomainException('Poin Anda belum cukup untuk menukar reward ini.');
            }

            if ($reward->max_per_user > 0) {
                $count = UserReward::where('user_id', $user->id)->where('reward_id', $rewardId)->count();
                if ($count >= $reward->max_per_user) {
                    throw new DomainException('Anda sudah mencapai batas penukaran untuk reward ini.');
                }
            }

            // 1. Potong Poin
            PointTransaction::create([
                'user_id' => $user->id,
                'amount' => -($reward->points_required),
                'source_type' => 'redeem',
                'description' => "Redeem: {$reward->name}",
            ]);
            $user->decrement('current_points', $reward->points_required);

            // 2. Buat Voucher (Snapshot Data)
            $userReward = UserReward::create([
                'user_id' => $user->id,
                'reward_id' => $reward->id,
                'code' => 'RWD-'.strtoupper(Str::random(8)),
                'source' => 'redeem',
                'type' => $reward->type,
                'value' => $reward->value,
                'min_spend' => $reward->min_spend,
                'expires_at' => now()->addDays($reward->validity_days),
                'is_used' => false,
            ]);

            // 3. Kurangi Stok
            $reward->decrement('stock');

            $this->clearCatalogCache();

            return $userReward;
        });
    }

    /**
     * CORE LOGIC 2: Gift / Claim Gratis (Admin Action)
     * Digunakan oleh fitur "Send Gift" di Admin Panel
     */
    public function claimReward(User $user, int $rewardId): UserReward
    {
        return DB::transaction(function () use ($user, $rewardId) {

            $reward = Reward::where('id', $rewardId)->lockForUpdate()->first();

            // Validasi (Lebih longgar, tanpa cek poin & is_claim_only)
            if (! $reward) {
                throw new DomainException(__('errors.not_found'));
            }
            if (! $reward->is_active) {
                throw new DomainException('Reward ini sedang tidak tersedia.');
            }
            if ($reward->stock <= 0) {
                throw new DomainException('Stok reward sudah habis.');
            }

            // Tetap cek limit per user agar tidak double send (Opsional, bisa dihapus jika Admin boleh kirim berkali-kali)
            if ($reward->max_per_user > 0) {
                $count = UserReward::where('user_id', $user->id)->where('reward_id', $rewardId)->count();
                if ($count >= $reward->max_per_user) {
                    throw new DomainException('Pengguna sudah mencapai batas penerimaan reward ini.');
                }
            }

            // 1. Buat Voucher Langsung (Tanpa Potong Poin)
            $userReward = UserReward::create([
                'user_id' => $user->id,
                'reward_id' => $reward->id,
                'code' => 'GIFT-'.strtoupper(Str::random(8)), // Prefix GIFT biar spesial
                'source' => 'gift',
                'type' => $reward->type,
                'value' => $reward->value,
                'min_spend' => $reward->min_spend,
                'expires_at' => now()->addDays($reward->validity_days),
                'is_used' => false,
            ]);

            // 2. Kurangi Stok
            $reward->decrement('stock');

            $this->clearCatalogCache();

            return $userReward;
        });
    }
}
