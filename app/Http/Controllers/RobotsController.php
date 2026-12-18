<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /skinlab-center/',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /settings/',
            'Disallow: /orders',
            'Disallow: /wishlist',
            'Disallow: /dashboard',
            'Disallow: /my-routine',
            'Disallow: /notifications',
            'Disallow: /rewards',
            'Disallow: /checkout/',
            'Disallow: /promo/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Allow: /',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain']);
    }
}
