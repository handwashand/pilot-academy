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
        Integration::handles($exceptions);

        // Settings → Security. Tampered requests are caught where errors are
        // reported: Livewire answers some of them with its own 419 in
        // production, so they never reach a render hook. Expired pages and
        // rate limits are never reported, so they are caught while rendering.
        // Neither hook answers; the normal error page and Sentry carry on.
        $exceptions->report(function (Throwable $e): void {
            if (RecordSecurityEvent::typeFor($e, request()) === SecurityEvent::TYPE_TAMPERED) {
                app(RecordSecurityEvent::class)->handle(SecurityEvent::TYPE_TAMPERED, request());
            }
        });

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
