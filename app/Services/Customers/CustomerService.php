<?php

declare(strict_types=1);

namespace App\Services\Customers;

use App\Events\Customers\GiftSentToUser;
use App\Exceptions\DomainException;
use App\Models\User;
use App\Services\Rewards\RewardService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerService
{
    public function __construct(
        protected RewardService $rewardService
    ) {}

    /**
     * Get filtered users optimized
     */
    public function getFilteredUsersOptimized($filter = 'all', $search = null)
    {
        // 1. Subquery Statistics
        $statsSub = DB::table('orders')
            ->select([
                'user_id',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(CASE WHEN order_status = "completed" THEN 1 ELSE 0 END) as completed_count'),
                DB::raw('SUM(CASE WHEN order_status = "completed" THEN total_amount ELSE 0 END) as total_spent'),
                DB::raw('MAX(CASE WHEN order_status = "completed" THEN created_at END) as last_order_date'),
            ])
            ->groupBy('user_id');

        $query = User::select([
            'users.*',
            DB::raw('COALESCE(os.total_orders, 0) as orders_count'),
            DB::raw('COALESCE(os.completed_count, 0) as completed_orders_count'),
            DB::raw('COALESCE(os.total_spent, 0) as orders_sum_total_amount'),
            DB::raw('os.last_order_date'),
        ])
            ->leftJoinSub($statsSub, 'os', function ($join) {
                $join->on('users.id', '=', 'os.user_id');
            });

        // === 2. FILTER LOGIC UTAMA ===

        if ($filter === 'banned') {
            // KHUSUS Filter Banned: Tampilkan HANYA yang di-banned
            $query->where('users.is_banned', true);
        } else {
            // SEMUA Filter Lain (All, Loyal, Sleeping, dll):
            // Tampilkan HANYA yang TIDAK di-banned (User Aktif)
            $query->where('users.is_banned', false);

            // Logic filter tambahan untuk kategori user aktif
            if ($filter === 'sleeping_beauty') {
                $query->where(function ($q) {
                    $q->whereNull('os.last_order_date')
                        ->orWhere('os.last_order_date', '<', now()->subDays(90));
                });
            } elseif ($filter === 'loyal_queen') {
                $query->where(function ($q) {
                    $q->where('os.total_spent', '>=', 2000000)
                        ->orWhere('os.completed_count', '>=', 5);
                });
            } elseif ($filter === 'first_time_buyers') {
                $query->where('os.completed_count', '=', 1)
                    ->where('os.last_order_date', '>=', now()->subDays(30));
            }
        }

        // === 3. SEARCH ===
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        // === 4. ORDER BY ===
        if ($filter === 'all') {
            // Sort by activity terkini
            $query->orderByRaw('COALESCE(os.last_order_date, users.created_at) DESC');
        } else {
            $query->orderBy('users.created_at', 'desc');
        }

        return $query->paginate(10);
    }

    /**
     * Send gift to users (Updated with Duplicate Check)
     */
    public function sendGiftToUsers(array $userIds, int $rewardId)
    {
        $successCount = 0;
        $failedUsers = [];
        $skippedCount = 0; // Hitung yang dilewati

        foreach ($userIds as $userId) {
            // Kita tidak pakai Transaction di luar loop agar jika 1 gagal, yang lain tetap jalan
            // Transaction dipindah ke dalam try block per user

            try {
                $user = User::find($userId);

                // 1. Cek User Exist & Banned
                if (! $user || $user->is_banned) {
                    $failedUsers[] = "User #{$userId}: Not found or Banned";

                    continue;
                }

                // 2. CEK DUPLIKAT (VALIDASI LOGIC)
                // Cek apakah user sudah punya voucher ini dan belum dipakai (atau atur logic sesuai kebutuhan)
                $alreadyHas = DB::table('user_rewards')
                    ->where('user_id', $user->id)
                    ->where('reward_id', $rewardId)
                    // ->where('status', 'unused') // Opsional: jika ingin membolehkan kirim lagi kalau yang lama sudah dipakai
                    ->exists();

                if ($alreadyHas) {
                    $skippedCount++;

                    continue;
                }

                // Mulai Transaksi Database per User
                DB::beginTransaction();

                // 3. Proses Claim
                $voucher = $this->rewardService->claimReward($user, $rewardId);

                $rewardName = $voucher->reward->name;

                DB::commit();

                // Notify only after the voucher is durably committed.
                event(new GiftSentToUser($user, $voucher, $rewardName));

                $successCount++;

            } catch (\Throwable $e) {
                DB::rollBack();

                Log::error('Gift delivery failed', [
                    'user_id' => $userId,
                    'reward_id' => $rewardId,
                    'exception' => $e,
                ]);

                // Only a business-rule message is safe to show; anything else
                // stays in the log.
                $failedUsers[] = $e instanceof DomainException
                    ? "Pengguna #{$userId}: {$e->getMessage()}"
                    : "Pengguna #{$userId}: gagal memproses hadiah.";
            }
        }

        return [
            'success' => $successCount,
            'failed' => count($failedUsers), // Total gagal + skipped
            'skipped' => $skippedCount,      // Spesifik yang skipped
            'failed_details' => $failedUsers,
        ];
    }
}
