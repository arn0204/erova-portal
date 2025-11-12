<?php

namespace App\Enums\Fortify;

use Laravel\Fortify\Fortify;

enum Messages
{
    case PASSWORD_UPDATED;
    case PROFILE_INFORMATION_UPDATED;
    case RECOVERY_CODES_GENERATED;
    case TWO_FACTOR_AUTHENTICATION_CONFIRMED;
    case TWO_FACTOR_AUTHENTICATION_DISABLED;
    case TWO_FACTOR_AUTHENTICATION_ENABLED;
    case VERIFICATION_LINK_SENT;

    public static function fromFortify(string $key): ?Messages
    {
        return match ($key) {
            Fortify::PASSWORD_UPDATED => self::PASSWORD_UPDATED,
            Fortify::PROFILE_INFORMATION_UPDATED => self::PROFILE_INFORMATION_UPDATED,
            Fortify::RECOVERY_CODES_GENERATED => self::RECOVERY_CODES_GENERATED,
            Fortify::TWO_FACTOR_AUTHENTICATION_CONFIRMED => self::TWO_FACTOR_AUTHENTICATION_CONFIRMED,
            Fortify::TWO_FACTOR_AUTHENTICATION_DISABLED => self::TWO_FACTOR_AUTHENTICATION_DISABLED,
            Fortify::TWO_FACTOR_AUTHENTICATION_ENABLED => self::TWO_FACTOR_AUTHENTICATION_ENABLED,
            Fortify::VERIFICATION_LINK_SENT => self::VERIFICATION_LINK_SENT,
            default => null,
        };
    }

    public function message(): string
    {
        return match ($this) {
            self::PASSWORD_UPDATED => 'Your password has been updated.',
            self::PROFILE_INFORMATION_UPDATED => 'Your account details have been updated.',
            self::RECOVERY_CODES_GENERATED => 'The two-factor recovery codes have been generated.',
            self::TWO_FACTOR_AUTHENTICATION_CONFIRMED => 'Two-factor authentication has been confirmed, please ensure you view & store your recovery codes below.',
            self::TWO_FACTOR_AUTHENTICATION_DISABLED => 'Two-factor authentication is now disabled on your account.',
            self::TWO_FACTOR_AUTHENTICATION_ENABLED => 'Please finish configuring two-factor authentication below.',
            self::VERIFICATION_LINK_SENT => 'An email verification link has been sent to your email.',
        };
    }
}
