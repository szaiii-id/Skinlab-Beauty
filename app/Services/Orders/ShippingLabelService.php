<?php

namespace App\Services\Orders;

use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Resolves the shipping-label PDF for an order: serves the cached file when
 * the label was already generated, otherwise generates it via Komerce and
 * redirects to the produced URL.
 *
 * The caller must guarantee the order has a Komerce order number
 * (`shipping_tracking_number`); without one there is no label to resolve.
 */
class ShippingLabelService
{
    public function __construct(
        protected ShippingService $shippingService
    ) {}

    public function pdfResponse(Order $order): Response|RedirectResponse|StreamedResponse
    {
        $fileName = 'shipping_label_'.$order->shipping_tracking_number.'.pdf';
        $storagePath = 'labels/'.$fileName;

        if (Storage::disk('public')->exists($storagePath)) {
            // Serve through the disk (not a hard-coded storage_path) so the
            // file is found wherever the public disk actually lives.
            return Storage::disk('public')->response(
                $storagePath,
                'Label-'.$order->order_number.'.pdf',
            );
        }

        $pdfUrl = $this->shippingService->generateLabel($order);

        return redirect($pdfUrl);
    }
}
