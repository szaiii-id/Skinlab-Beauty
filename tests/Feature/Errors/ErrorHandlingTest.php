<?php

namespace Tests\Feature\Errors;

use App\Exceptions\DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

/**
 * Whatever goes wrong, the user must receive a short, human sentence plus a
 * request id. Internal detail stays in the log.
 */
class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    public function test_unexpected_exception_is_hidden_from_the_response(): void
    {
        Route::middleware('web')->get('/__boom', function () {
            throw new RuntimeException('SQLSTATE[HY000] Access denied for /var/www/html/secret.php');
        });

        $response = $this->getJson('/__boom');

        $response->assertStatus(500);
        $this->assertSame(__('errors.server'), $response->json('message'));
        $this->assertNotEmpty($response->json('request_id'));

        $body = $response->getContent();
        $this->assertStringNotContainsString('SQLSTATE', $body);
        $this->assertStringNotContainsString('/var/www', $body);
        $this->assertStringNotContainsString('RuntimeException', $body);
    }

    public function test_domain_exception_message_is_shown_verbatim(): void
    {
        Route::middleware('web')->get('/__domain', function () {
            throw new DomainException('Stok tidak mencukupi. Kurangi jumlah pesanan.');
        });

        $response = $this->getJson('/__domain');

        $response->assertStatus(422);
        $this->assertSame(
            'Stok tidak mencukupi. Kurangi jumlah pesanan.',
            $response->json('message'),
        );
    }

    public function test_missing_route_returns_human_copy(): void
    {
        $response = $this->getJson('/halaman-yang-tidak-ada');

        $response->assertStatus(404);
        $this->assertSame(__('errors.not_found'), $response->json('message'));
    }

    public function test_request_id_header_is_echoed_when_valid(): void
    {
        $response = $this->withHeader('X-Request-Id', 'trace-1234-abcd')->getJson('/halaman-yang-tidak-ada');

        $response->assertHeader('X-Request-Id', 'trace-1234-abcd');
    }

    public function test_invalid_request_id_is_replaced_instead_of_trusted(): void
    {
        $response = $this->withHeader('X-Request-Id', '<script>alert(1)</script>')->getJson('/halaman-yang-tidak-ada');

        $header = $response->headers->get('X-Request-Id');

        $this->assertMatchesRegularExpression('/^[A-Za-z0-9._-]{8,64}$/', (string) $header);
        $this->assertStringNotContainsString('script', (string) $header);
    }
}
