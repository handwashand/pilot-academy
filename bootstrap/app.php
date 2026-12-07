<?php

use App\Actions\RecordSecurityEvent;
use App\Http\Middleware\SetLocale;
use App\Models\SecurityEvent;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Sentry\Laravel\Integration;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Settings → Security. Tampered requests are caught where errors are
        // reported: Livewire answers some of them with its own 419 in
        // production, so they never reach a render hook. Expired pages and
        // rate limits are never reported, so they are caught while rendering.
        //
        // A forged request is not a fault in the academy, so once it is in the
        // Security log it stops here (false), before Sentry and the log file:
        // scanners would otherwise fill Sentry with it. A TypeError on our own
        // domain still goes on, since there it could be a real bug. This must
        // stay above Integration::handles, which reports in the order added.
        $exceptions->report(function (Throwable $e): ?bool {
            $request = request();

            if (RecordSecurityEvent::typeFor($e, $request) !== SecurityEvent::TYPE_TAMPERED) {
                return null;
            }

            app(RecordSecurityEvent::class)->handle(SecurityEvent::TYPE_TAMPERED, $request);

            $ownDomain = $request->getHost() === parse_url((string) config('app.url'), PHP_URL_HOST);

            return $e instanceof TypeError && $ownDomain ? null : false;
        });

        Integration::handles($exceptions);

        $exceptions->render(function (Throwable $e, Request $request) {
            $type = RecordSecurityEvent::typeFor($e, $request);

            if ($type !== null && $type !== SecurityEvent::TYPE_TAMPERED) {
                app(RecordSecurityEvent::class)->handle($type, $request);
            }

            return null;
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
