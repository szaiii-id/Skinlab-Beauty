<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\DomainException;
use App\Http\Requests\StoreReviewRequest;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    protected ReviewService $reviewService;

    // Inject ReviewService only
    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(StoreReviewRequest $request): RedirectResponse
    {
        try {
            // Delegate logic to Service
            $this->reviewService->submitReview(Auth::user(), $request->validated());

            return back()->with('toast_success', 'Ulasan terkirim. Poin sudah ditambahkan ke akun Anda.');

        } catch (DomainException $e) {
            return back()->with('toast_error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Review submission failed', [
                'user_id' => Auth::id(),
                'exception' => $e,
            ]);

            return back()->with('toast_error', __('errors.review'));
        }
    }
}
