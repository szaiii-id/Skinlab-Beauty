<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\UserSkinProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_shows_database_statistics(): void
    {
        Product::factory()->count(3)->create();
        User::factory()->count(2)->create();

        $user = User::firstOrFail();
        UserSkinProfile::create([
            'user_id' => $user->id,
            'skin_type' => 'oily',
            'skin_concerns' => ['acne'],
            'answers_data' => [],
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('About')
                ->where('stats.products', 3)
                ->where('stats.customers', 2)
                ->where('stats.skin_analyses', 1)
                ->etc());
    }

    public function test_about_statistics_are_zero_without_records(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('About')
                ->where('stats.products', 0)
                ->where('stats.customers', 0)
                ->where('stats.skin_analyses', 0)
                ->etc());
    }
}
