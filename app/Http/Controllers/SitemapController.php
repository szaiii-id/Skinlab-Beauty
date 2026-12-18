<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml.v1', 3600, fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    private function build(): string
    {
        $urls = [];

        foreach ([
            ['/', '1.0'],
            ['/about', '0.7'],
            ['/contact', '0.7'],
            ['/faq', '0.7'],
            ['/terms-of-service', '0.3'],
            ['/privacy-policy', '0.3'],
        ] as [$path, $priority]) {
            $urls[] = [$path, null, $priority, null];
        }

        $urls = array_merge($urls, Category::query()->orderBy('name')->get(['slug', 'updated_at'])
            ->map(fn (Category $c) => [
                '/categories/'.$c->slug,
                $c->updated_at?->toAtomString(),
                '0.8',
                null,
            ])->all());

        $urls = array_merge($urls, Brand::query()->orderBy('name')->get(['slug', 'updated_at'])
            ->map(fn (Brand $b) => [
                '/brands/'.$b->slug,
                $b->updated_at?->toAtomString(),
                '0.8',
                null,
            ])->all());

        Product::query()->orderBy('id')->get(['id', 'slug', 'thumbnail', 'updated_at'])
            ->each(function (Product $p) use (&$urls) {
                $image = $p->thumbnail
                    ? (str_starts_with($p->thumbnail, '/') ? url($p->thumbnail) : $p->thumbnail)
                    : null;
                $urls[] = [
                    '/products/'.$p->slug.'/'.$p->id,
                    $p->updated_at?->toAtomString(),
                    '0.9',
                    $image,
                ];
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";
        foreach ($urls as [$path, $lastmod, $priority, $image]) {
            $xml .= '  <url><loc>'.e(url($path)).'</loc>';
            if ($lastmod) {
                $xml .= '<lastmod>'.$lastmod.'</lastmod>';
            }
            if ($image) {
                $xml .= '<image:image><image:loc>'.e($image).'</image:loc></image:image>';
            }
            $xml .= '<priority>'.$priority.'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return $xml;
    }
}
