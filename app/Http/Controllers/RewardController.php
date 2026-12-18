<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\DomainException;
use App\Services\Rewards\RewardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class RewardController extends Controller
{
    protected RewardService $rewardService;

    public function __construct(RewardService $rewardService)
    {
        $this->rewardService = $rewardService;
    }

    /**
     * Halaman Utama Reward Center
     */
    public function index(): Response
    {
        $user = Auth::user();
        $user->load('membership');
        $userTier = $user->membership ? $user->membership->tier : 'Bronze';

        return Inertia::render('Rewards/Index', [
            'points' => $user->current_points,
            'tier' => $userTier,
            'rewards' => $this->rewardService->getCatalog(),
            'my_vouchers' => $this->rewardService->getUserVouchers($user->id),
            'history' => $this->rewardService->getPointHistory($user->id),
        ]);
    }

    /**
     * Proses Tukar Poin
     */
    public function redeem(Request $request, $id): RedirectResponse
    {
        try {
            $this->rewardService->redeemReward(Auth::user(), (int) $id);

            return redirect()->back()->with('success', 'Berhasil! Voucher ditambahkan.');

        } catch (DomainException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Reward redemption failed', [
                'user_id' => Auth::id(),
                'reward_id' => $id,
                'exception' => $e,
            ]);

            return redirect()->back()->with('error', __('errors.reward'));
        }
    }
}
