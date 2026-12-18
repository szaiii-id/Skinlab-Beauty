<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Validation\Rules\Password;

class PasswordRules
{
    /**
     * Staff accounts guard the admin panel, so they follow the same baseline
     * as customer passwords instead of the old min:6 rule.
     */
    public static function staff(): array
    {
        return ['required', 'string', Password::default()];
    }

    public static function optionalStaff(): array
    {
        return ['nullable', 'string', Password::default()];
    }
}
