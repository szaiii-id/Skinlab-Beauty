<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Sari Dewi',
            'email' => 'sari@example.test',
            'subject' => 'Pertanyaan soal serum',
            'message' => 'Halo, apakah serum ini cocok untuk kulit berminyak dan berjerawat?',
        ], $overrides);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    public function test_valid_message_is_stored_and_admin_notified(): void
    {
        $this->post(route('contact.store'), $this->validPayload())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('toast_success');

        $this->assertSame(1, ContactMessage::count());

        $message = ContactMessage::firstOrFail();
        $this->assertSame('Sari Dewi', $message->name);
        $this->assertSame('sari@example.test', $message->email);
        $this->assertSame(ContactMessage::STATUS_NEW, $message->status);

        Mail::assertQueued(NewContactMessage::class);
    }

    public function test_validation_errors_are_returned_in_indonesian(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'S',
            'email' => 'bukan-email',
            'message' => 'pendek',
        ])->assertSessionHasErrors([
            'name' => 'Nama minimal 2 karakter.',
            'email' => 'Format email tidak valid.',
            'message' => 'Pesan minimal 20 karakter. Ceritakan singkat kebutuhanmu ya.',
        ]);

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingQueued(NewContactMessage::class);
    }

    public function test_honeypot_submission_is_silently_ignored(): void
    {
        $this->post(route('contact.store'), $this->validPayload([
            'website' => 'https://spam.example.test',
        ]))->assertRedirect(route('contact'))
            ->assertSessionHas('toast_success');

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingQueued(NewContactMessage::class);
    }

    public function test_submissions_are_rate_limited_per_ip(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('contact.store'), $this->validPayload())
                ->assertRedirect(route('contact'));
        }

        $this->post(route('contact.store'), $this->validPayload())
            ->assertTooManyRequests();

        $this->assertSame(5, ContactMessage::count());
    }
}
