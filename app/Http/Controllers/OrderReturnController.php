<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\DomainException;
use App\Http\Requests\StoreOrderReturnRequest;
use App\Services\Orders\OrderReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderReturnController extends Controller
{
    protected OrderReturnService $orderReturnService;

    public function __construct(OrderReturnService $orderReturnService)
    {
        $this->orderReturnService = $orderReturnService;
    }

    public function store(StoreOrderReturnRequest $request, $orderId): RedirectResponse
    {
        try {
            // Panggil Service untuk memproses logika
            // Kita kirim User, OrderID, Data Validasi, dan File Evidence
            $this->orderReturnService->createReturnRequest(
                Auth::user(),
                (int) $orderId,
                $request->validated(), // Hanya ambil data yang sudah lolos validasi
                $request->file('evidence')
            );

            // Gunakan 'toast_success' agar konsisten dengan Cart/Wishlist Controller
            return back()->with('toast_success', 'Return request submitted. Please wait for Admin verification.');

        } catch (DomainException $e) {
            return back()->with('toast_error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Return request failed', [
                'user_id' => Auth::id(),
                'order_id' => $orderId,
                'exception' => $e,
            ]);

            return back()->with('toast_error', __('errors.return'));
        }
    }
}
