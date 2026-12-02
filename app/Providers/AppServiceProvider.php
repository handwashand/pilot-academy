<?php

namespace App\Providers;

use App\Actions\RecordSecurityEvent;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Services\Translator;
use Filament\Actions\AttachAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachBulkAction;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Translator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->sentenceCaseModalHeadings();

        // Every sign-in stamps Last login: the student site, magic links, the
        // admin panel's own login page, and a remember-me cookie bringing
        // someone back. Stamped here once rather than in each controller —
        // the panel's login never went through them, so admins and creators
        // had no Last login at all.
        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User) {
                $event->user->recordLogin();
            }
        });

        // A wrong email or password, on either login page: both go through
        // Auth::attempt, which fires Failed. Only the email is kept.
        Event::listen(Failed::class, function (Failed $event): void {
            app(RecordSecurityEvent::class)->handle(
                SecurityEvent::TYPE_FAILED_LOGIN,
                request(),
                is_string($event->credentials['email'] ?? null) ? $event->credentials['email'] : null,
            );
        });

        View::composer('*', function ($view): void {
            // The 500 and 503 pages must render with the database down.
            if (in_array($view->name(), ['errors.500', 'errors.503', 'errors.partials.standalone'], true)) {
                return;
            }

            $translator = app(Translator::class);

            $view->with('locale', [
                'current' => app()->getLocale(),
                'direction' => $translator->direction(),
                'available' => $translator->activeLanguages(),
                'default' => $translator->defaultCode(),
            ]);
        });
    }

    /**
     * Filament Title-Cases the record name inside these modal headings —
     * "Attach Question", "Удалить выбранные Курсы" — which is English style and
     * wrong in Russian or French. Same Filament strings, plain label. Runs after
     * each action's own setUp, and a heading set on the action itself still wins.
     * Resource page headings are handled by HasSentenceCaseLabels.
     */
    private function sentenceCaseModalHeadings(): void
    {
        CreateAction::configureUsing(fn (CreateAction $action) => $action->modalHeading(
            fn (CreateAction $action): string => __('filament-actions::create.single.modal.heading', ['label' => $action->getModelLabel()]),
        ));

        AttachAction::configureUsing(fn (AttachAction $action) => $action->modalHeading(
            fn (AttachAction $action): string => __('filament-actions::attach.single.modal.heading', ['label' => $action->getModelLabel()]),
        ));

        DeleteBulkAction::configureUsing(fn (DeleteBulkAction $action) => $action->modalHeading(
            fn (DeleteBulkAction $action): string => __('filament-actions::delete.multiple.modal.heading', ['label' => $action->getPluralModelLabel()]),
        ));

        DetachBulkAction::configureUsing(fn (DetachBulkAction $action) => $action->modalHeading(
            fn (DetachBulkAction $action): string => __('filament-actions::detach.multiple.modal.heading', ['label' => $action->getPluralModelLabel()]),
        ));
    }
}
