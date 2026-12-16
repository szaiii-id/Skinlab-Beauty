<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FaqPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_renders_indonesian_qna_from_controller(): void
    {
        $this->get(route('faq'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('FAQ')
                ->has('faqs', 6)
                ->where('faqs.0.question', 'Apakah saya harus punya akun untuk belanja?')
                ->where('seo.jsonLd.0.@type', 'FAQPage')
                ->etc());
    }

    public function test_faq_page_emits_faqpage_structured_data(): void
    {
        $response = $this->get(route('faq'))->assertOk();

        $response->assertSee('FAQPage', false);
        $response->assertSee('Apakah saya harus punya akun untuk belanja?', false);
    }
}
