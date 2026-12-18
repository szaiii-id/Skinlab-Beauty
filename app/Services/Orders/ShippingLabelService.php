<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Models\Order;
use App\Services\Shipping\KomerceClient;
use Exception;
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
        protected KomerceClient $client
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

        $pdfUrl = $this->generate($order);

        return redirect($pdfUrl);
    }

    /**
     * Generates the label PDF via Komerce, stores it on the public
     * disk, stamps the order, and returns its public URL.
     */
    public function generate(Order $order): string
    {
        if (! $order->shipping_tracking_number) {
            throw new Exception('Cannot print label. Order is not booked yet.');
        }

        $queryParams = http_build_query([
            'page' => 'page_6',
            'order_no' => $order->shipping_tracking_number,
        ]);

        $response = $this->client->bookingPost('/orders/print-label?'.$queryParams);

        if ($response->successful()) {
            $result = $response->json();

            if (isset($result['data']['base_64'])) {
                $pdfContent = base64_decode($result['data']['base_64']);
                $fileName = 'shipping_label_'.$order->shipping_tracking_number.'.pdf';
                $path = 'labels/'.$fileName;

                Storage::disk('public')->put($path, $pdfContent);
                $publicUrl = asset('storage/'.$path);

                $order->update(['shipping_label_url' => $publicUrl]);

                return $publicUrl;
            }
        }

        throw new Exception('Failed to generate label.');
    }
}
