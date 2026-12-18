<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Single source of truth for user-supplied media validation. Keeping these
 * rules together prevents a new upload endpoint from forgetting the pixel
 * bomb guard or accepting an executable extension.
 */
class UploadRules
{
    public const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function image(int $maxKilobytes = 2048): string
    {
        return 'image|mimes:'.implode(',', self::ALLOWED_IMAGE_EXTENSIONS)
            .'|max:'.$maxKilobytes
            .'|dimensions:max_width=4096,max_height=4096';
    }

    /**
     * Derive the stored extension from file content, never from the client
     * supplied filename. Fall back to jpg for images Laravel recognizes but
     * cannot map to an extension.
     */
    public static function extension(UploadedFile $file): string
    {
        $extension = strtolower((string) $file->guessExtension());

        return in_array($extension, self::ALLOWED_IMAGE_EXTENSIONS, true)
            ? $extension
            : 'jpg';
    }
}
