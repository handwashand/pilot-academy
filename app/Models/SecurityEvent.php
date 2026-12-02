<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One failed sign-in or refused request, shown under Settings → Security.
 * Written only by App\Actions\RecordSecurityEvent.
 */
class SecurityEvent extends Model
{
    /** A wrong email or password, on the panel or the student site. */
    public const TYPE_FAILED_LOGIN = 'failed_login';

    /** Too many sign-in tries: the rate limit stopped this address. */
    public const TYPE_LOCKOUT = 'lockout';

    /** A request the panel refused because it had been altered (Livewire). */
    public const TYPE_TAMPERED = 'tampered';

    /** A form sent after its page had expired (419). */
    public const TYPE_EXPIRED = 'expired';

    /** Any other request turned away by a rate limit (429). */
    public const TYPE_THROTTLED = 'throttled';

    public const TYPES = [
        self::TYPE_FAILED_LOGIN,
        self::TYPE_LOCKOUT,
        self::TYPE_TAMPERED,
        self::TYPE_EXPIRED,
        self::TYPE_THROTTLED,
    ];

    /** How long events are kept before they are cleared. */
    public const KEEP_DAYS = 90;

    /** This many events from one address within an hour sends the bell alert. */
    public const ALERT_THRESHOLD = 20;

    public const UPDATED_AT = null;

    protected $fillable = ['type', 'ip', 'path', 'email', 'user_agent', 'user_id', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    /** @return array<string, string> The type names in the reader's language. */
    public static function typeLabels(): array
    {
        return collect(self::TYPES)
            ->mapWithKeys(fn (string $type): array => [$type => __t("labels.security_event.{$type}")])
            ->all();
    }

    public function typeLabel(): string
    {
        return self::typeLabels()[$this->type] ?? $this->type;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
