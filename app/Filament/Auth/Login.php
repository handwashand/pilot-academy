<?php

namespace App\Filament\Auth;

use App\Actions\RecordSecurityEvent;
use App\Models\SecurityEvent;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Notifications\Notification;

/**
 * Filament's own login page, plus one line in the security log when its rate
 * limit stops someone (Settings → Security, "Locked out"). Filament catches
 * that itself and shows a notice, so nothing else would ever see it.
 */
class Login extends BaseLogin
{
    protected function getRateLimitedNotification(TooManyRequestsException $exception): ?Notification
    {
        app(RecordSecurityEvent::class)->handle(
            SecurityEvent::TYPE_LOCKOUT,
            request(),
            is_string($this->data['email'] ?? null) ? $this->data['email'] : null,
        );

        return parent::getRateLimitedNotification($exception);
    }
}
