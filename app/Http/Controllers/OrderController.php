<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Exceptions\DomainException;
use App\Http\Requests\CancelOrderRequest;
use App\Models\Order;
use App\Models\Review;
use App\Services\Orders\OrderService;
use App\Services\Orders\OrderTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected OrderTrackingService $trackingService
    ) {}

    /**
     * Display the user's order list.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $userId = Auth::id();

        // 1. QUERY ORDER UTAMA (Tampilan List Data)
        // Logika ini TETAP menampilkan semua history (biar user bisa lihat sejarahnya)
        $orders = Order::where('user_id', $userId)
            ->with(['items.productVariant.product', 'returnRequest'])
            ->when($status !== 'all', function ($q) use ($status) {
                // Grouping Processing
                if ($status === 'processing') {
                    return $q->whereIn('order_status', ['processing', 'pickup_scheduled']);
                }
                // Grouping Return (Tampilkan semua history retur di list)
                if ($status === 'return_requested') {
                    return $q->whereIn('order_status', ['return_requested', 'return_approved', 'returned', 'return_rejected']);
                }
                // Grouping Cancelled (Tampilkan semua history cancel di list)
                if ($status === 'cancelled') {
                    return $q->whereIn('order_status', ['cancelled', 'canceled', 'cancellation_requested']);
                }

                return $q->where('order_status', $status);
            })
            ->latest()
            ->paginate(10);

        // 2. TRANSFORM DATA (Cek status review per item untuk tombol)
        // Satu query untuk semua item di halaman ini, bukan per item.
        $reviewedKeys = Review::where('user_id', $userId)
            ->whereIn('order_id', $orders->getCollection()->pluck('id'))
            ->get(['order_id', 'product_id'])
            ->mapWithKeys(fn ($review) => [$review->order_id.'-'.$review->product_id => true]);

        $orders->getCollection()->transform(function ($order) use ($reviewedKeys) {
            foreach ($order->items as $item) {
                $productId = $item->productVariant->product_id ?? null;
                $item->is_reviewed = $productId !== null
                    && $reviewedKeys->has($order->id.'-'.$productId);
            }

            return $order;
        });

        // 3. LOGIKA BADGE/COUNTER (Sesuai Permintaan Anda)
        $counts = [
            // A. Pending & Shipped (Tetap Muncul Selama Ada Isinya)
            'pending' => Order::where('user_id', $userId)->where('order_status', 'pending')->count(),
            'processing' => Order::where('user_id', $userId)->whereIn('order_status', ['processing', 'pickup_scheduled'])->count(),
            'shipped' => Order::where('user_id', $userId)->where('order_status', 'shipped')->count(),

            // B. Completed (HANYA MUNCUL JIKA BELUM DI-REVIEW)
            'completed' => Order::where('user_id', $userId)
                ->where('order_status', 'completed')
                ->whereDoesntHave('reviews') // <--- Logika Cerdas: Cek jika TIDAK punya review
                ->count(),

            // C. Cancelled (HANYA MUNCUL JIKA SEDANG REQUEST)
            // Jika status sudah 'cancelled' (final), angka hilang.
            'cancelled' => Order::where('user_id', $userId)
                ->where('order_status', 'cancellation_requested')
                ->count(),

            // D. Return (HANYA MUNCUL JIKA SEDANG REQUEST)
            // Jika status sudah 'returned' atau 'rejected', angka hilang.
            'return_requested' => Order::where('user_id', $userId)
                ->where('order_status', 'return_requested')
                ->count(),
        ];

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'currentStatus' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * User initiates order cancellation.
     */
    public function cancel(CancelOrderRequest $request, $id)
    {
        try {
            $result = $this->orderService->cancelOrder(Auth::user(), (int) $id, $request->validated()['reason']);

            return back()->with('toast_success', $result['message']);
        } catch (DomainException $e) {
            return back()->with('toast_error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Order cancellation failed', [
                'user_id' => Auth::id(),
                'order_id' => $id,
                'exception' => $e,
            ]);

            return back()->with('toast_error', __('errors.order'));
        }
    }

    /**
     * Mark order as completed (User confirms receipt).
     */
    public function complete(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if (! Auth::user()?->can('update', $order)) {
            abort(404);
        }

        if ($order->order_status !== OrderStatus::Shipped) {
            return back()->with('toast_error', 'Order must be shipped before marking as completed.');
        }

        $order->update(['order_status' => OrderStatus::Completed]);

        return back()->with('toast_success', 'Thank you! Order marked as completed.');
    }

    /**
     * Shipment timeline for the authenticated owner of the order.
     */
    public function track($id)
    {
        $order = Order::with([
            'shippingAddress.city',
            'shippingAddress.province',
            'shippingAddress.district',
        ])->findOrFail($id);

        // Tracking data contains the receiver name and address, so only
        // the owner may read it; denial is a 404 to avoid leaking existence.
        if (! Auth::user()?->can('view', $order)) {
            abort(404);
        }

        $tracking = $this->trackingService->timelineFor($order);

        return response()->json([
            'success' => true,
            'data' => [
                'waybill' => $order->shipping_tracking_number ?? 'ON-PROCESS',
                'courier' => $tracking['courier'],
                'status' => strtoupper($order->order_status->value),
                'history' => $tracking['history'],
            ],
        ]);
    }
}
