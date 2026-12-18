<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\UserSkinProfile;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    /**
     * Public About page with statistics derived from the database.
     *
     * Numbers are never hardcoded: the page should not claim more than the
     * store can prove. `products` counts catalog entries, `customers` counts
     * registered shoppers, and `skin_analyses` counts completed profiles.
     */
    public function __invoke(): Response
    {
        return Inertia::render('About', [
            'stats' => [
                'products' => Product::count(),
                'customers' => User::count(),
                'skin_analyses' => UserSkinProfile::count(),
            ],
        ]);
    }
}
