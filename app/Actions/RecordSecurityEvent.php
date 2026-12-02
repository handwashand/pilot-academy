<?php

namespace App\Actions;

use App\Filament\Pages\SecurityLog;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Services\Translator;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Exceptions\MethodNotFoundException;
use Livewire\Exceptions\PropertyNotFoundException;
use Livewire\Exceptions\PublicPropertyNotFoundException;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Mechanisms\HandleComponents\CorruptComponentPayloadException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;
use TypeError;

/**
 * The one place a security event is written (Settings → Security).
 *
 * Called from AppServiceProvider (failed sign-ins), the panel's login page
 * (lockouts) and bootstrap/app.php (refused requests). It must never break
 * the request it is describing, so any failure here is logged and dropped.
 *
 * It also does two small jobs that would otherwise need a scheduler, which
 * the server does not run: it clears events older than KEEP_DAYS once a day,
 * and it sends the bell alert when one address passes ALERT_THRESHOLD events
 * in an hour (once an hour per address).
 */
class RecordSecurityEvent
{
    public function handle(string $type, Request $request, ?string $email = null): void
    {
        try {
            $ip = $request->ip();

            SecurityEvent::create([
                'type' => $type,
                'ip' => $ip,
                'path' => Str::limit('/'.ltrim($request->path(), '/'), 250, ''),
                'email' => $email !== null ? Str::limit(Str::lower(trim($email)), 250, '') : null,
                'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
                'user_id' => $request->user()?->getKey(),
                'created_at' => now(),
            ]);

            $this->prune();

            if ($ip !== null) {
                $this->alertIfBusy($ip);
            }
        } catch (Throwable $e) {
            Log::warning('Could not record a security event: '.$e->getMessage());
        }
    }

    /**
     * Which kind of event an exception is, or null when it is not one.
     *
     * Tampering is what a person in a browser cannot cause: Livewire refusing
     * a changed checksum, a locked property, or a method or property that is
     * not there; and a TypeError thrown inside vendor code while a Livewire
     * request is being read, which is junk data, not our bug (a bug of ours
     * throws from app/). Expired pages and rate limits are told apart by
     * status, and a rate limit on a sign-in page counts as a lockout.
     */
    public static function typeFor(Throwable $e, Request $request): ?string
    {
        if ($e instanceof HttpExceptionInterface) {
            return match ($e->getStatusCode()) {
                419 => SecurityEvent::TYPE_EXPIRED,
                429 => $request->is('login', 'admin/login') ? SecurityEvent::TYPE_LOCKOUT : SecurityEvent::TYPE_THROTTLED,
                default => null,
            };
        }

        if ($e instanceof CannotUpdateLockedPropertyException
            || $e instanceof CorruptComponentPayloadException
            || $e instanceof MethodNotFoundException
            || $e instanceof PublicPropertyNotFoundException
            || $e instanceof PropertyNotFoundException) {
            return SecurityEvent::TYPE_TAMPERED;
        }

        if ($e instanceof TypeError
            && $request->hasHeader('X-Livewire')
            && str_contains(str_replace('\\', '/', $e->getFile()), '/vendor/')) {
            return SecurityEvent::TYPE_TAMPERED;
        }

        return null;
    }

    private function prune(): void
    {
        if (Cache::add('security-events:pruned', true, now()->addDay())) {
            SecurityEvent::where('created_at', '<', now()->subDays(SecurityEvent::KEEP_DAYS))->delete();
        }
    }

    private function alertIfBusy(string $ip): void
    {
        $count = SecurityEvent::where('ip', $ip)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($count < SecurityEvent::ALERT_THRESHOLD || ! Cache::add('security-events:alerted:'.$ip, true, now()->addHour())) {
            return;
        }

        $translator = app(Translator::class);

        User::query()->admins()->get()
            ->filter(fn (User $user): bool => $user->canViewSecurityLog())
            ->each(fn (User $user) => $translator->inLocale(
                $translator->localeFor($user),
                fn () => Notification::make()
                    ->title(__t('admin_pages.security.alert_title'))
                    ->body(__t('admin_pages.security.alert_body', ['ip' => $ip, 'count' => $count]))
                    ->icon('heroicon-o-shield-exclamation')
                    ->warning()
                    ->actions([
                        Action::make('open')
                            ->label(__t('admin_pages.security.alert_open'))
                            ->url(SecurityLog::getUrl(['ip' => $ip])),
                    ])
                    ->sendToDatabase($user),
            ));
    }
}
