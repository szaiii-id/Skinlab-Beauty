<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderCancellation;
use App\Models\ProductVariant;
use App\Notifications\CancellationRejected;
use App\Notifications\OrderCancelled;
use App\Notifications\OrderStatusUpdated;
use App\Services\Orders\AdminOrderService;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AdminOrderController extends Controller
{
    public function __construct(
        protected ShippingService $shippingService,
        protected AdminOrderService $adminOrderService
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

        Log::info('=== UPDATE ORDER STATUS ===');
        Log::info('Order ID: '.$id);
        Log::info('Current Status: '.$order->order_status);
        Log::info('New Status: '.$validated['order_status']);
        Log::info('===========================');

        // Normalize untuk validasi
        $currentStatus = strtolower($order->order_status);
        $newStatus = strtolower($validated['order_status']);

        // Validasi: Completed hanya bisa jika status shipped
        if ($newStatus === 'completed' && $currentStatus !== 'shipped') {
            Log::error('Validation failed: Order must be shipped before completing');

            return back()->with('error', 'Order must be shipped before completing.');
        }

        // Validasi: Shipped hanya bisa jika status schedule_pickup atau pickup_scheduled
        $allowedForShipped = ['schedule_pickup', 'pickup_scheduled'];
        if ($newStatus === 'shipped' && ! in_array($currentStatus, $allowedForShipped)) {
            Log::error('Validation failed: Please schedule pickup first. Current: '.$currentStatus);

            return back()->with('error', 'Please schedule pickup first before marking as shipped.');
        }

        try {
            DB::transaction(function () use ($order, $validated) {
                $updateData = ['order_status' => $validated['order_status']];

                // Jika update ke shipped dan ada resi number, update tracking number juga
                if (strtolower($validated['order_status']) === 'shipped' && ! empty($validated['resi_number'])) {
                    $updateData['resi_number'] = $validated['resi_number'];
                }

                $order->update($updateData);

                if ($order->user) {
                    $order->user->notify(new OrderStatusUpdated($order));
                }

                Log::info('Order updated successfully', [
                    'order_id' => $order->id,
                    'old_status' => $order->getOriginal('order_status'),
                    'new_status' => $validated['order_status'],
                ]);
            });

            return back()->with('success', 'Order status updated successfully.');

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
        $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::with(['items', 'cancellation'])->findOrFail($id);

            if ($order->order_status === Order::STATUS_COMPLETED || $order->order_status === Order::STATUS_CANCELLED) {
                return back()->with('error', 'Cannot cancel finished order.');
            }

            // 1. Update Tabel OrderCancellation (PENTING!)
            // Cek apakah user sudah pernah request?
            if ($order->cancellation) {
                // Jika sudah ada request, kita Approve & isi Admin Note
                $order->cancellation->update([
                    'status' => 'approved',
                    'admin_note' => $request->reason, // Alasan admin menyetujui/membatalkan
                ]);
            } else {
                // Jika User TIDAK request (Admin batal paksa), BUAT RECORD BARU
                // Agar tercatat di history pembatalan
                OrderCancellation::create([
                    'order_id' => $order->id,
                    'reason' => 'Force Cancelled by Admin', // Alasan default user side
                    'status' => 'approved',
                    'admin_note' => $request->reason, // Alasan real admin
                ]);
            }

            // 2. Update Status Utama
            $order->update([
                'order_status' => Order::STATUS_CANCELLED,
                // Opsional: Append note ke tabel order utama juga
                'notes' => $order->notes."\n[Admin Cancelled]: ".$request->reason,
            ]);

            if ($order->user) {
                $order->user->notify(new OrderCancelled($order));
            }

            // 3. Kembalikan Stok (Restock)
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    $variant = ProductVariant::find($item->product_variant_id);
                    if ($variant) {
                        $variant->increment('stock', $item->quantity);
                    }
                }
            }

            // 4. [TODO] Refund Dana (PENTING!)
            if ($order->payment_status === Order::PAYMENT_PAID) {
                // Panggil Service Refund disini
                // $this->paymentService->processRefund($order);
                Log::info("Perlu Refund Manual untuk Order #{$order->order_number}");
            }

            // 5. Cancel Kurir (Jika sudah booking)
            if ($order->shipping_tracking_number) {
                try {
                    $this->shippingService->cancelBooking($order);
                } catch (\Throwable $e) {
                    Log::warning('Courier cancellation failed', ['exception' => $e]);
                }
            }

            DB::commit();

            return back()->with('success', 'Order cancelled successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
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

            if ($order->shipping_tracking_number) {
                return back()->with('error', 'Order already booked.');
            }

            $result = $this->shippingService->bookShipment($order);

            return back()->with('success', 'Booking Successful! Order No: '.($result['order_no'] ?? 'N/A'));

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
        $request->validate([
            'order_ids' => 'required|array',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'pickup_vehicle' => 'required|in:Motor,Mobil,Truk',
        ]);

        try {
            $result = $this->shippingService->schedulePickup(
                $request->order_ids,
                $request->pickup_date,
                $request->pickup_time,
                $request->pickup_vehicle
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
        $request->validate(['ids' => 'required|array']);

        $success = 0;
        $failed = 0;

        foreach ($request->ids as $id) {
            try {
                $order = Order::with('items.productVariant', 'shippingAddress')->find($id);
                if ($order && ! $order->shipping_tracking_number && $order->order_status === 'processing') {
                    $this->shippingService->bookShipment($order);
                    $success++;
                } else {
                    $failed++;
                }
            } catch (\Throwable $e) {
                Log::error('Bulk booking failed', ['order_id' => $id, 'exception' => $e]);
                $failed++;
            }
        }

        $message = "{$success} orders booked successfully.";
        if ($failed > 0) {
            $message .= " {$failed} failed.";
        }

        return back()->with('success', $message);
    }

    /**
     * Bulk Schedule Pickup (Get AWB)
     */
    public function bulkSchedulePickup(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'pickup_vehicle' => 'required|in:Motor,Mobil,Truk',
        ]);

        try {
            $result = $this->shippingService->schedulePickup(
                $request->order_ids,
                $request->pickup_date,
                $request->pickup_time,
                $request->pickup_vehicle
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

            // 1. Validasi: Order harus punya order_no Komerce
            if (! $order->shipping_tracking_number) {
                return response()->view('admin.orders.label-error', [
                    'title' => 'Error - No Order Number',
                    'heading' => 'Cannot Print Label',
                    'message' => "Order #{$order->order_number} has no Komerce order number. Please book shipment first to get order number.",
                    'orderNumber' => $order->order_number,
                ], 400);
            }

            $orderNo = $order->shipping_tracking_number;

            // 2. Cek apakah file PDF sudah ada di storage (cache)
            $fileName = 'shipping_label_'.$orderNo.'.pdf';
            $storagePath = 'labels/'.$fileName;

            if (Storage::disk('public')->exists($storagePath)) {
                $filePath = storage_path('app/public/'.$storagePath);

                return response()->file($filePath, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="Label-'.$order->order_number.'.pdf"',
                ]);
            }

            // 3. Generate via ShippingService
            $pdfUrl = $this->shippingService->generateLabel($order);

            // 4. Redirect ke file PDF
            return redirect($pdfUrl);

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
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
        ]);

        $orderIds = $request->order_ids;

        // Generate PDF untuk masing-masing order
        foreach ($orderIds as $orderId) {
            try {
                $order = Order::find($orderId);
                if ($order && $order->shipping_tracking_number) {
                    $this->shippingService->generateLabel($order);
                }
            } catch (\Throwable $e) {
                Log::error('Bulk label printing failed', ['order_id' => $orderId, 'exception' => $e]);
            }
        }

        return back()->with('success', 'Labels generation initiated for '.count($orderIds).' orders.');
    }

    /**
     * Bulk Cancel Orders
     */
    public function bulkCancel(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'reason' => 'required|string|min:5',
        ]);

        $success = 0;
        $failed = 0;

        foreach ($request->ids as $id) {
            try {
                $order = Order::with('items')->find($id);

                if (! $order || in_array($order->order_status, ['completed', 'cancelled'])) {
                    $failed++;

                    continue;
                }

                // Proses cancel
                $order->update(['order_status' => 'cancelled']);
                $order->notes = ($order->notes ?? '')."\n[Bulk Cancelled]: ".$request->reason;
                $order->save();

                // Restock items
                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        ProductVariant::where('id', $item->product_variant_id)
                            ->increment('stock', $item->quantity);
                    }
                }

                // Cancel kurir jika sudah booking
                if ($order->shipping_tracking_number) {
                    try {
                        $this->shippingService->cancelBooking($order);
                    } catch (\Throwable $e) {
                        Log::warning('Courier cancellation failed', ['exception' => $e]);
                    }
                }

                $success++;

            } catch (\Throwable $e) {
                Log::error('Bulk cancellation failed', ['order_id' => $id, 'exception' => $e]);
                $failed++;
            }
        }

        $message = "{$success} orders cancelled successfully.";
        if ($failed > 0) {
            $message .= " {$failed} failed.";
        }

        return back()->with('success', $message);
    }

    /**
     * Bulk Update Order Status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
            'status' => 'required|in:processing,pickup_scheduled,shipped,completed',
        ]);

        $count = Order::whereIn('id', $request->order_ids)
            ->update(['order_status' => $request->status]);

        return back()->with('success', "{$count} orders updated to {$request->status}.");
    }

    /**
     * Track Shipment
     */
    public function track($id)
    {
        try {
            $order = Order::findOrFail($id);
            $trackingData = $this->shippingService->trackShipment($order);

            return response()->json([
                'success' => true,
                'data' => $trackingData,
            ]);

        } catch (\Throwable $e) {
            Log::error('Shipment tracking failed', ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => __('errors.shipping'),
            ], 500);
        }
    }

    /**
     * Get Order Detail from Komerce
     */
    public function getKomerceDetail($id)
    {
        try {
            $order = Order::findOrFail($id);
            $detail = $this->shippingService->getOrderDetail($order);

            return response()->json([
                'success' => true,
                'data' => $detail,
            ]);

        } catch (\Throwable $e) {
            Log::error('Shipment detail lookup failed', ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => __('errors.shipping'),
            ], 500);
        }
    }

    /**
     * Reject Cancellation Request (Revert status to Processing)
     */
    public function rejectCancellation(Request $request, $id)
    {
        $request->validate(['admin_note' => 'required|string|min:5']);

        DB::transaction(function () use ($request, $id) {
            $order = Order::with('cancellation')->findOrFail($id);

            // 1. Update Cancellation Table
            if ($order->cancellation) {
                $order->cancellation->update([
                    'status' => 'rejected',
                    'admin_note' => $request->admin_note,
                ]);
            }

            // 2. Revert Order Status (Usually back to 'processing' since it was paid)
            $order->update(['order_status' => 'processing']);

            if ($order->user) {
                $order->user->notify(new CancellationRejected($order));
            }

            // 3. Optional: Send Notification to User
            // $this->fcmService->send(...)
        });

        return back()->with('success', 'Cancellation request rejected. Order continued.');
    }
}
