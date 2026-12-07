<?php

namespace Tests\Feature;

use App\Actions\RecordSecurityEvent;
use App\Filament\Auth\Login;
use App\Filament\Pages\SecurityLog;
use App\Models\SecurityEvent;
use App\Models\User;
use Error;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use ReflectionProperty;
use RuntimeException;
use Tests\TestCase;
use Throwable;
use TypeError;

/**
 * Settings → Security: failed sign-ins and refused requests are written,
 * shown only to those allowed, alerted on, and cleared after 90 days.
 */
class SecurityLogTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $name, string ...$rights): User
    {
        $user = User::create([
            'name' => $name,
            'email' => Str::slug($name).'@pilot.local',
            'password' => 'password',
            'role' => $role,
        ]);

        foreach ($rights as $right) {
            $user->permissions()->create(['permission' => $right]);
        }

        return $user;
    }

    public function test_a_failed_student_sign_in_is_recorded_with_the_email_and_never_the_password(): void
    {
        $this->post('/login', ['email' => 'Someone@Example.com', 'password' => 'not-the-password'])
            ->assertSessionHasErrors('email');

        $event = SecurityEvent::sole();
        $this->assertSame(SecurityEvent::TYPE_FAILED_LOGIN, $event->type);
        $this->assertSame('someone@example.com', $event->email);
        $this->assertSame('/login', $event->path);
        $this->assertStringNotContainsString('not-the-password', json_encode($event->toArray()));
    }

    public function test_a_failed_panel_sign_in_is_recorded_and_the_rate_limit_counts_as_a_lockout(): void
    {
        $this->user(User::ROLE_ADMIN, 'Plain Admin');

        $login = Livewire::test(Login::class);

        for ($i = 0; $i < 6; $i++) {
            $login->fillForm(['email' => 'plain-admin@pilot.local', 'password' => 'wrong'])->call('authenticate');
        }

        $this->assertSame(5, SecurityEvent::where('type', SecurityEvent::TYPE_FAILED_LOGIN)->count());
        $this->assertSame(1, SecurityEvent::where('type', SecurityEvent::TYPE_LOCKOUT)->count());
    }

    public function test_the_student_sign_in_is_rate_limited_and_that_counts_as_a_lockout(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => 'x@example.com', 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => 'x@example.com', 'password' => 'wrong'])->assertStatus(429);

        $this->assertSame(1, SecurityEvent::where('type', SecurityEvent::TYPE_LOCKOUT)->count());
    }

    public function test_an_expired_page_is_recorded(): void
    {
        Route::middleware('web')->get('/_security/expired', fn () => abort(419));

        $this->get('/_security/expired')->assertStatus(419);

        $this->assertSame(SecurityEvent::TYPE_EXPIRED, SecurityEvent::sole()->type);
    }

    public function test_a_tampered_livewire_request_is_recorded_and_an_ordinary_error_is_not(): void
    {
        config(['app.debug' => false]);
        Route::middleware('web')->get('/_security/tampered', fn () => throw new CannotUpdateLockedPropertyException('discoveredSchemaNames'));
        Route::middleware('web')->get('/_security/bug', fn () => throw new RuntimeException('Our own bug'));

        $this->get('/_security/tampered')->assertStatus(419);
        $this->get('/_security/bug')->assertStatus(500);

        $this->assertSame(SecurityEvent::TYPE_TAMPERED, SecurityEvent::sole()->type);
    }

    /**
     * Reports $e as if during $request and says whether reporting carried on
     * past the security hook, to where Sentry and the log file sit.
     */
    private function reachesSentry(Throwable $e, Request $request): bool
    {
        $this->app->instance('request', $request);
        $reached = false;
        app(ExceptionHandler::class)->reportable(function (Throwable $reported) use (&$reached): void {
            $reached = true;
        });

        report($e);

        return $reached;
    }

    private function livewireRequest(string $host): Request
    {
        return Request::create("https://{$host}/livewire/update", 'POST', server: ['HTTP_X_LIVEWIRE' => '1']);
    }

    private function typeErrorInVendor(): TypeError
    {
        $error = new TypeError('Argument #1 ($notification) must be of type array, int given');
        $file = new ReflectionProperty(Error::class, 'file');
        $file->setValue($error, base_path('vendor/filament/notifications/src/Collection.php'));

        return $error;
    }

    public function test_a_forged_request_is_kept_out_of_sentry_but_recorded(): void
    {
        $this->assertFalse($this->reachesSentry(
            new CannotUpdateLockedPropertyException('discoveredSchemaNames'),
            $this->livewireRequest('67.207.166.58'),
        ));
        $this->assertSame(SecurityEvent::TYPE_TAMPERED, SecurityEvent::sole()->type);
    }

    public function test_an_ordinary_error_still_reaches_sentry(): void
    {
        $this->assertTrue($this->reachesSentry(new RuntimeException('Our own bug'), $this->livewireRequest('localhost')));
        $this->assertSame(0, SecurityEvent::count());
    }

    public function test_a_type_error_reaches_sentry_on_our_own_domain_but_not_from_a_bare_address(): void
    {
        config(['app.url' => 'https://academy.example.test']);

        $this->assertTrue($this->reachesSentry($this->typeErrorInVendor(), $this->livewireRequest('academy.example.test')));
        $this->assertFalse($this->reachesSentry($this->typeErrorInVendor(), $this->livewireRequest('67.207.166.58')));
        $this->assertSame(2, SecurityEvent::where('type', SecurityEvent::TYPE_TAMPERED)->count());
    }

    // One signed-in user per test: AuthenticateSession pins the session to the first.
    public function test_an_admin_without_the_right_cannot_open_the_page(): void
    {
        $this->actingAs($this->user(User::ROLE_ADMIN, 'Plain Admin'))
            ->get(SecurityLog::getUrl())->assertForbidden();
    }

    public function test_an_admin_given_the_right_opens_the_page(): void
    {
        $this->actingAs($this->user(User::ROLE_ADMIN, 'Trusted Admin', User::PERMISSION_SECURITY_VIEW))
            ->get(SecurityLog::getUrl())->assertOk();
    }

    public function test_a_superadmin_opens_the_page(): void
    {
        $this->actingAs($this->user(User::ROLE_SUPERADMIN, 'Super One'))
            ->get(SecurityLog::getUrl())->assertOk()->assertSee('Busiest addresses');
    }

    public function test_the_page_counts_events_and_names_the_busiest_address(): void
    {
        foreach (range(1, 3) as $i) {
            SecurityEvent::create(['type' => SecurityEvent::TYPE_FAILED_LOGIN, 'ip' => '203.0.113.48', 'email' => "a{$i}@example.com", 'created_at' => now()->subHours($i)]);
        }
        SecurityEvent::create(['type' => SecurityEvent::TYPE_TAMPERED, 'ip' => '198.51.100.7', 'created_at' => now()]);
        SecurityEvent::create(['type' => SecurityEvent::TYPE_TAMPERED, 'ip' => '198.51.100.9', 'created_at' => now()->subDays(20)]);

        Livewire::actingAs($this->user(User::ROLE_SUPERADMIN, 'Super One'))
            ->test(SecurityLog::class)
            ->assertSet('days', 7)
            ->assertSee('203.0.113.48')
            ->assertSee('3 emails')
            ->assertDontSee('198.51.100.9')
            ->call('counts')
            ->assertReturned([
                SecurityEvent::TYPE_FAILED_LOGIN => 3,
                SecurityEvent::TYPE_LOCKOUT => 0,
                SecurityEvent::TYPE_TAMPERED => 1,
                SecurityEvent::TYPE_EXPIRED => 0,
                SecurityEvent::TYPE_THROTTLED => 0,
            ]);
    }

    public function test_a_busy_address_sends_one_bell_alert_to_those_who_can_see_the_log(): void
    {
        $super = $this->user(User::ROLE_SUPERADMIN, 'Super One');
        $plain = $this->user(User::ROLE_ADMIN, 'Plain Admin');
        $request = Request::create('/admin/login', 'POST', server: ['REMOTE_ADDR' => '203.0.113.48']);

        for ($i = 0; $i < SecurityEvent::ALERT_THRESHOLD + 5; $i++) {
            app(RecordSecurityEvent::class)->handle(SecurityEvent::TYPE_TAMPERED, $request);
        }

        $this->assertSame(1, $super->notifications()->count());
        $this->assertSame(0, $plain->notifications()->count());
        $this->assertStringContainsString('203.0.113.48', $super->notifications()->first()->data['body']);
    }

    public function test_events_older_than_90_days_are_cleared(): void
    {
        SecurityEvent::create(['type' => SecurityEvent::TYPE_EXPIRED, 'ip' => '203.0.113.1', 'created_at' => now()->subDays(SecurityEvent::KEEP_DAYS + 1)]);
        Cache::forget('security-events:pruned');

        app(RecordSecurityEvent::class)->handle(SecurityEvent::TYPE_EXPIRED, Request::create('/x'));

        $this->assertSame(1, SecurityEvent::count());
        $this->assertSame('/x', SecurityEvent::sole()->path);
    }
}
