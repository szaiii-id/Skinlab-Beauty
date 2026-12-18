<?php

namespace Tests\Feature\Security;

use Illuminate\Support\Facades\App;
use Tests\TestCase;

class LocaleCatalogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        App::setLocale('id');
    }

    public function test_auth_messages_are_indonesian(): void
    {
        $this->assertStringContainsString('kredensial', strtolower(__('auth.failed')));
        $this->assertStringContainsString('detik', __('auth.throttle', ['seconds' => 30]));
        $this->assertStringNotContainsString('These credentials', __('auth.failed'));
    }

    public function test_password_reset_messages_do_not_enumerate_accounts(): void
    {
        $this->assertStringContainsString('terdaftar', __('passwords.sent'));
        $this->assertStringContainsString('terdaftar', __('passwords.user'));
        $this->assertStringNotContainsString("can't find a user", __('passwords.user'));
    }

    public function test_validation_messages_are_indonesian(): void
    {
        $this->assertStringContainsString('wajib', __('validation.required', ['attribute' => 'email']));
        $this->assertStringContainsString('email', __('validation.email', ['attribute' => 'email']));
    }
}
