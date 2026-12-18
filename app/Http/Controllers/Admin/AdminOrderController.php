<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Exceptions\DomainException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Orders\AdminOrderService;
use App\Services\Orders\ShippingLabelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class AdminOrderController extends Controller
{
    public function __construct(
        protected AdminOrderService $adminOrderService,
        protected ShippingLabelService $shippingLabelService
    ) {}

    /**
     * Display listing of orders (Index).
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/Orders/Index', [
            'orders' => $this->adminOrderService->search(
                $request->input('search'),
                $request->input('status', 'all'),
                $request->input('date'),
            ),
            'filters' => $request->only(['search', 'status', 'date']),
            'counts' => $this->adminOrderService->counts(),
        ]);
    }

    /**
     * Show order details.
     */
    public function show($id)
    {
        $order = Order::with([
            'user',
            'items.productVariant.product',
            'shippingAddress.province',
            'shippingAddress.city',
            'shippingAddress.district',
            'cancellation',
            'returns',
        ])->findOrFail($id);

        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Update Order Status (Manual Resi or State Change).
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'order_status' => 'required|in:pending,processing,schedule_pickup,pickup_scheduled,PICKUP_SCHEDULED,shipped,completed,cancelled',
            'resi_number' => 'nullable|string',
        ]);

        try {
            $this->adminOrderService->updateStatus($order, $validated);

            return back()->with('success', 'Order status updated successfully.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Order update failed', ['exception' => $e]);

            return back()->with('error', __('errors.admin_update'));
        }
    }

    /**
     * Admin Force Cancel Order / Approve Cancellation
     */
    public function cancel(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        try {
            $order = Order::with(['items', 'cancellation'])->findOrFail($id);

            $this->adminOrderService->cancelByAdmin($order, $validated['reason']);

            return back()->with('success', 'Order cancelled successfully.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Order cancellation failed', ['exception' => $e]);

            return back()->with('error', __('errors.admin_cancel'));
        }
    }

    /**
     * Request Pickup / Booking Kurir (Get Order No Komerce)
     */
    public function book(Request $request, $id)
    {
        try {
            $order = Order::with('items.productVariant', 'shippingAddress')->findOrFail($id);

            $result = $this->adminOrderService->book($order);

            return back()->with('success', 'Booking Successful! Order No: '.($result['order_no'] ?? 'N/A'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Shipping booking failed', ['exception' => $e]);

            return back()->with('error', __('errors.admin_booking'));
        }
    }

    /**
     * Schedule Pickup (Dapat AWB)
     */
    public function schedulePickup(Request $request)
    {
        $validated = $request->validate([
            'order_ids' => 'required|array',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'pickup_vehicle' => 'required|in:Motor,Mobil,Truk',
        ]);

        try {
            $this->adminOrderService->schedulePickup(
                $validated['order_ids'],
                $validated['pickup_date'],
                $validated['pickup_time'],
                $validated['pickup_vehicle']
            );

            return back()->with('success', 'Pickup scheduled successfully! AWB generated.');
        } catch (\Throwable $e) {
            Log::error('Pickup scheduling failed', ['exception' => $e]);

            return back()->with('error', __('errors.admin_schedule'));
        }
    }

    /**
     * Bulk Request Pickup (Get Order No Komerce)
     */
    public function bulkBook(Request $request)
    {
        $validated = $request->validate(['ids' => 'required|array']);

        $counts = $this->adminOrderService->bulkBook($validated['ids']);

        $message = "{$counts['success']} orders booked successfully.";
        if ($counts['failed'] > 0) {
            $message .= " {$counts['failed']} failed.";
        }

        return back()->with('success', $message);
    }

    /**
     * Bulk Schedule Pickup (Get AWB)
     */
    public function bulkSchedulePickup(Request $request)
    {
        $validated = $request->validate([
            'order_ids' => 'required|array',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'pickup_vehicle' => 'required|in:Motor,Mobil,Truk',
        ]);

        try {
            $this->adminOrderService->schedulePickup(
                $validated['order_ids'],
                $validated['pickup_date'],
                $validated['pickup_time'],
                $validated['pickup_vehicle']
            );

            return back()->with('success', 'Bulk pickup scheduled successfully!');
        } catch (\Throwable $e) {
            Log::error('Bulk pickup scheduling failed', ['exception' => $e]);

            return back()->with('error', __('errors.admin_schedule'));
        }
    }

    /**
     * Print Shipping Label
     */
    public function printLabel($id)
    {
        try {
            $order = Order::findOrFail($id);

            if (! $order->shipping_tracking_number) {
                return response()->view('admin.orders.label-error', [
                    'title' => 'Error - No Order Number',
                    'heading' => 'Cannot Print Label',
                    'message' => "Order #{$order->order_number} has no Komerce order number. Please book shipment first to get order number.",
                    'orderNumber' => $order->order_number,
                ], 400);
            }

            return $this->shippingLabelService->pdfResponse($order);
        } catch (\Throwable $e) {
            Log::error('Label printing failed', ['exception' => $e]);

            return response()->view('admin.orders.label-error', [
                'title' => 'Label gagal dibuat',
                'heading' => 'Label pengiriman gagal dibuat',
                'message' => __('errors.admin_label'),
                'orderNumber' => $order->order_number ?? '-',
                'orderNo' => $order->shipping_tracking_number ?? '-',
            ], 500);
        }
    }

    /**
     * Bulk Print Labels
     */
    public function bulkPrintLabels(Request $request)
    {
        $validated = $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
        ]);

        $this->adminOrderService->bulkPrintLabels($validated['order_ids']);

        return back()->with('success', 'Labels generation initiated for '.count($validated['order_ids']).' orders.');
    }

    /**
     * Bulk Cancel Orders
     */
    public function bulkCancel(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'reason' => 'required|string|min:5',
        ]);

        $counts = $this->adminOrderService->bulkCancel($validated['ids'], $validated['reason']);

        $message = "{$counts['success']} orders cancelled successfully.";
        if ($counts['failed'] > 0) {
            $message .= " {$counts['failed']} failed.";
        }

        return back()->with('success', $message);
    }

    /**
     * Bulk Update Order Status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'status' => 'required|in:processing,pickup_scheduled,shipped,completed',
        ]);

        $count = $this->adminOrderService->bulkUpdateStatus($validated['order_ids'], $validated['status']);

        return back()->with('success', "{$count} orders updated to {$validated['status']}.");
    }

    /**
     * Reject Cancellation Request (Revert status to Processing)
     */
    public function rejectCancellation(Request $request, $id)
    {
        $validated = $request->validate(['admin_note' => 'required|string|min:5']);

        $order = Order::with('cancellation')->findOrFail($id);

        $this->adminOrderService->rejectCancellation($order, $validated['admin_note']);

        return back()->with('success', 'Cancellation request rejected. Order continued.');
    }
}
