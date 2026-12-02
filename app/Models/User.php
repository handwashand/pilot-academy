<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Mail\PasswordResetLink;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['name', 'certificate_name', 'email', 'password', 'avatar_path', 'company_id', 'role', 'login_token', 'locale'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasAvatar, HasLocalePreference
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * An admin who also holds every extra right without ticking it, and the
     * only one who may make or unmake another superadmin. Everything that
     * asks isAdmin() says yes to a superadmin too.
     */
    public const ROLE_SUPERADMIN = 'superadmin';

    /** Runs the platform: every course, every partner, every setting. */
    public const ROLE_ADMIN = 'admin';

    /** Owns the training for their assigned products, and nothing else. */
    public const ROLE_CREATOR = 'creator';

    /** A partner who takes courses. The default for a new account. */
    public const ROLE_LEARNER = 'learner';

    /** The roles that run the panel as an admin. Query with these, never ROLE_ADMIN alone. */
    public const ADMIN_ROLES = [self::ROLE_SUPERADMIN, self::ROLE_ADMIN];

    public const ROLE_LABELS = [
        self::ROLE_SUPERADMIN => 'Superadmin',
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_CREATOR => 'Creator',
        self::ROLE_LEARNER => 'Learner',
    ];

    public const PERMISSION_LANGUAGES_MANAGE = 'languages.manage';

    public const PERMISSION_TRANSLATIONS_MANAGE = 'translations.manage';

    /** Open Settings → Mail and send yourself a test email. */
    public const PERMISSION_MAIL_CHECK = 'mail.check';

    /** Start and monitor credit-using Descript video translations. */
    public const PERMISSION_DESCRIPT_TRANSLATE = 'descript.translate';

    /**
     * Send every video of a course to Descript in one go (Translate lesson
     * videos). On top of descript.translate: one video at a time is the normal
     * way, so nobody burns credits on a whole course by accident (2026-12-02).
     */
    public const PERMISSION_DESCRIPT_COURSE = 'descript.translate_course';

    /** Draft course and lesson translations with DeepL, which bills by character. */
    public const PERMISSION_DEEPL_TRANSLATE = 'deepl.translate';

    /** Draft translations with ChatGPT or DeepSeek, which bill per use. */
    public const PERMISSION_AI_TRANSLATE = 'ai.translate';

    /** Download uploaded lesson videos. Admins always may; a learner only when given this. */
    public const PERMISSION_VIDEO_DOWNLOAD = 'videos.download';

    /** Open Settings → Recycle bin and restore deleted content. Admins only, and only when given this. */
    public const PERMISSION_RECYCLE_BIN = 'recycle_bin.manage';

    /** Delete a certificate for good (record and PDF). Admins only, and only when given this. */
    public const PERMISSION_CERTIFICATES_DELETE = 'certificates.delete';

    /** Open Settings → Security: failed sign-ins and refused requests. Admins only, and only when given this. */
    public const PERMISSION_SECURITY_VIEW = 'security.view';

    /** New accounts are partners until an admin says otherwise. */
    protected $attributes = [
        'role' => self::ROLE_LEARNER,
    ];

    /**
     * Admins and creators use the Filament panel; what they can do inside it
     * is decided per resource by the policies. Learners never get in.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() || $this->isCreator();
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, self::ADMIN_ROLES, true);
    }

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    /** Admins and superadmins. */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->whereIn($this->qualifyColumn('role'), self::ADMIN_ROLES);
    }

    /**
     * The roles this person may hand out on the user form. Only a superadmin
     * may make another superadmin.
     *
     * @return array<string, string>
     */
    public function assignableRoleLabels(): array
    {
        $labels = self::roleLabels();

        if (! $this->isSuperadmin()) {
            unset($labels[self::ROLE_SUPERADMIN]);
        }

        return $labels;
    }

    public function isCreator(): bool
    {
        return $this->role === self::ROLE_CREATOR;
    }

    public function isLearner(): bool
    {
        return $this->role === self::ROLE_LEARNER;
    }

    /** @return array<string, string> The roles in the reader's language (lang/{code}/labels.php). */
    public static function roleLabels(): array
    {
        return collect(self::ROLE_LABELS)
            ->mapWithKeys(fn (string $english, string $role): array => [$role => __t("labels.role.{$role}")])
            ->all();
    }

    public function roleLabel(): string
    {
        return self::roleLabels()[$this->role] ?? $this->role;
    }

    public function preferredLocale(): ?string
    {
        return $this->locale;
    }

    /** The uploaded photo, or null for the initials circle every screen falls back to. */
    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatarUrl();
    }

    /** A superadmin holds every extra right, Descript included (owner's choice, 2026-12-02). */
    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        return $this->permissions()->where('permission', $permission)->exists();
    }

    /** Admins, and anyone an admin gave the right to — a learner included. */
    public function canDownloadVideos(): bool
    {
        return $this->isAdmin() || $this->hasPermission(self::PERMISSION_VIDEO_DOWNLOAD);
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(UserPermission::class);
    }

    /** Everyone who takes courses — the only people who belong in reports. */
    public function scopeLearners(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('role'), self::ROLE_LEARNER);
    }

    /** Products this creator owns the training for. */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withTimestamps()->orderBy('name');
    }

    /**
     * May this user create and edit the training for a product? Admins own
     * everything; a creator only owns the products assigned to them.
     */
    public function ownsProduct(?Product $product): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (! $this->isCreator() || ! $product) {
            return false;
        }

        return $this->products()->whereKey($product->getKey())->exists();
    }

    /**
     * May this user manage a course? Admins may manage every course, including
     * ones with no product yet; a creator only their own products' courses.
     */
    public function canManageCourse(?Course $course): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (! $this->isCreator() || ! $course) {
            return false;
        }

        return $course->product_id !== null
            && $this->products()->whereKey($course->product_id)->exists();
    }

    /**
     * A lesson follows its home course. With no course of its own it belongs
     * to the creator who wrote it; one left behind by a deleted course keeps
     * that course as its home, so only an admin can pick it up.
     */
    public function canManageLesson(?Lesson $lesson): bool
    {
        if (! $lesson) {
            return false;
        }

        if ($this->canManageCourse($lesson->course)) {
            return true;
        }

        return $this->isCreator()
            && $lesson->course_id === null
            && (int) $lesson->created_by === (int) $this->id;
    }

    /**
     * Seeing and restoring deleted content. Given per account and to admins
     * only — being an admin is not enough, the same as the Descript right.
     */
    public function canUseRecycleBin(): bool
    {
        return $this->isAdmin() && $this->hasPermission(self::PERMISSION_RECYCLE_BIN);
    }

    /**
     * Deleting a certificate removes a public claim for good, so it is a
     * per-account right on top of being an admin. Revoke stays for everyone.
     */
    public function canDeleteCertificates(): bool
    {
        return $this->isAdmin() && $this->hasPermission(self::PERMISSION_CERTIFICATES_DELETE);
    }

    /** Settings → Security. Admins given the right; superadmins always. */
    public function canViewSecurityLog(): bool
    {
        return $this->isAdmin() && $this->hasPermission(self::PERMISSION_SECURITY_VIEW);
    }

    public function canManageCaseStudy(?CaseStudy $caseStudy): bool
    {
        return $this->canManageContentFor($caseStudy?->product_id);
    }

    public function canManageWebinar(?Webinar $webinar): bool
    {
        return $this->canManageContentFor($webinar?->product_id);
    }

    public function canManageTutorial(?Tutorial $tutorial): bool
    {
        return $this->canManageContentFor($tutorial?->product_id);
    }

    /**
     * Content outside courses — case studies, webinars — belongs to a product,
     * and a creator only touches the products they were given. An admin may
     * touch everything, including content with no product at all.
     */
    private function canManageContentFor(?int $productId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isCreator()
            && $productId !== null
            && $this->products()->whereKey($productId)->exists();
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** Lessons this user has completed (quiz passed). */
    public function completedLessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class)->withPivot('completed_at')->withTimestamps();
    }

    /** How far this student got into each lesson video. */
    public function videoPositions(): HasMany
    {
        return $this->hasMany(VideoPosition::class);
    }

    /** What this student thought of the courses they finished. */
    public function courseFeedback(): HasMany
    {
        return $this->hasMany(CourseFeedback::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ActivityEvent::class)->latest();
    }

    /**
     * The lessons this person wrote — what the dashboard's creator ranking
     * counts. Deleted lessons drop out, since Lesson is soft-deleted.
     */
    public function createdLessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'created_by');
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class)->latest();
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class)->latest('issued_at');
    }

    /** Badges this student has earned, oldest first. See App\Actions\AwardBadges. */
    public function badges(): HasMany
    {
        return $this->hasMany(UserBadge::class)->oldest('awarded_at')->oldest('id');
    }

    /** Stamp the last login time and log a login activity event. */
    public function recordLogin(): void
    {
        $this->forceFill(['last_login_at' => now()])->save();
        ActivityEvent::record($this, ActivityEvent::TYPE_LOGIN);
    }

    /** Ensure the user has a unique passwordless access token and return it. */
    public function ensureLoginToken(): string
    {
        if (! $this->login_token) {
            $this->forceFill(['login_token' => Str::random(48)])->save();
        }

        return $this->login_token;
    }

    /** Personal passwordless access (magic) link. */
    public function accessUrl(): string
    {
        return route('academy.enter', $this->ensureLoginToken());
    }

    /**
     * "Forgot password?" sends the academy's own email, in this person's
     * language, rather than Laravel's English notification.
     *
     * Deferred until after the response has gone out, and for one reason: the
     * page must not reveal whether an address has an account. It says the same
     * words either way, but sending an email takes time and not sending one
     * does not — so a prober could tell the two apart with a stopwatch. This
     * way both answers come back at the same speed.
     *
     * defer() rather than a queued mailable: the academy runs no queue worker,
     * so a queued email would sit in the jobs table unsent.
     */
    public function sendPasswordResetNotification($token): void
    {
        $mail = new PasswordResetLink(
            $this,
            route('password.reset', ['token' => $token, 'email' => $this->email]),
            (int) config('auth.passwords.users.expire', 60),
        );

        defer(fn () => Mail::to($this)->send($mail));
    }

    /**
     * Does this person know their password? False for a student who joined by
     * invite link: they were given a random one and sign in with their personal
     * link, so the profile offers "Set a password" instead of asking for it.
     */
    public function hasOwnPassword(): bool
    {
        return $this->password_set_at !== null;
    }

    /**
     * Any password saved through the normal paths — registering, an admin
     * setting one, the profile pages — is one somebody chose, so it is stamped.
     * The invite-link join is the exception and says so by setting
     * password_set_at to null explicitly, which this leaves alone.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->isDirty('password') && ! $user->isDirty('password_set_at')) {
                $user->password_set_at = now();
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_set_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }
}
