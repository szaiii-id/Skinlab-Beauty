<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Normalizes stored image paths/URLs for display.
 *
 * Legacy rows (recovered catalog) may contain absolute URLs captured
 * on a dev machine, e.g. http://127.0.0.1:8000/storage/products/x.webp.
 * Served verbatim, those images break on every other host. Values on
 * our own host (or dev hosts) are rewritten to root-relative
 * /storage/... paths; external CDN URLs are left untouched; plain
 * relative paths keep flowing through Storage::url().
 */
trait NormalizesStoredImageUrl
{
    protected function normalizeStoredImageUrl(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        if (str_starts_with($value, '/storage/')) {
            return $value;
        }

        $host = parse_url($value, PHP_URL_HOST);

        if ($host !== null) {
            $ownHosts = array_filter([
                parse_url((string) config('app.url'), PHP_URL_HOST),
                '127.0.0.1',
                'localhost',
            ]);

            if (in_array($host, $ownHosts, true)) {
                $pos = strpos($value, '/storage/');

                return $pos === false ? $value : substr($value, $pos);
            }

            return $value;
        }

        return Storage::url($value);
    }
}
