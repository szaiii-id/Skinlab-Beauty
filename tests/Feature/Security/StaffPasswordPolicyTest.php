<?php

namespace Tests\Feature\Security;

use App\Support\PasswordRules;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StaffPasswordPolicyTest extends TestCase
{
    public function test_short_staff_password_is_rejected(): void
    {
        $validator = Validator::make(
            ['password' => '123456'],
            ['password' => PasswordRules::staff()],
        );

        $this->assertTrue($validator->fails());
    }

    public function test_strong_staff_password_is_accepted(): void
    {
        $validator = Validator::make(
            ['password' => 'S3kur3-Passphrase-2026'],
            ['password' => PasswordRules::staff()],
        );

        $this->assertTrue($validator->passes());
    }
}
