<?php

namespace Tests\Feature\Security;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

/**
 * Guards against broken public asset references.
 *
 * Every `/images/...` path mentioned by the frontend must exist under
 * `public/images`, otherwise the page ships 404s (the About photos and the
 * product placeholder regressed exactly this way).
 */
class ImageReferenceTest extends TestCase
{
    /**
     * @return array<int, string>
     */
    private function referencedPublicImages(): array
    {
        $root = base_path('resources/js');
        $paths = [];

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if (! $file->isFile()) {
                continue;
            }

            if (! in_array($file->getExtension(), ['vue', 'ts', 'js'], true)) {
                continue;
            }

            $contents = (string) file_get_contents($file->getPathname());

            // Negative lookbehind skips CDN substrings such as
            // `cdnjs.../images/marker-icon.png` (preceded by a path segment).
            if (preg_match_all('#(?<![A-Za-z0-9._/-])(/images/[A-Za-z0-9._-]+)#', $contents, $matches)) {
                foreach ($matches[0] as $match) {
                    $paths[$match] = true;
                }
            }
        }

        return array_keys($paths);
    }

    public function test_every_referenced_public_image_exists(): void
    {
        $missing = [];

        foreach ($this->referencedPublicImages() as $path) {
            if (! file_exists(public_path(ltrim($path, '/')))) {
                $missing[] = $path;
            }
        }

        $this->assertSame(
            [],
            $missing,
            'Referenced public images are missing: '.implode(', ', $missing)
        );
    }

    public function test_about_photographs_are_registered(): void
    {
        $referenced = $this->referencedPublicImages();

        foreach (['/images/about-hero.webp', '/images/about-1.webp', '/images/placeholder.svg'] as $expected) {
            $this->assertContains($expected, $referenced);
        }
    }
}
