<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\AccountProfile;
use App\Filament\Pages\AdminGuide;
use App\Filament\Pages\Dashboard;
use App\Http\Middleware\AdvanceDescriptTranslations;
use App\Http\Middleware\SetLocale;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            // Internal links (sidebar, Settings' tab strip, resource tables, …)
            // navigate through Livewire instead of a full browser reload — the
            // sidebar and topbar stay put and only the content area swaps.
            // This is what makes clicking a Settings tab feel instant instead
            // of reloading the whole app. Panel-wide, not just Settings: there
            // was no narrower switch to reach for.
            ->spa()
            // "Profile" in the account menu: your own photo, name, email and
            // password. Creators have no access to Users, so without this
            // they had no way to change their own password at all. Not the
            // simple layout, so the page keeps the sidebar like every other
            // panel screen. AccountProfile is Filament's own EditProfile plus
            // a photo field — see its docblock for why it is not merged with
            // Settings → Profile.
            ->profile(AccountProfile::class, isSimple: false)
            // The guide in the account menu as well as under Docs: someone who
            // is stuck reaches for the menu with their own name on it.
            ->userMenuItems([
                'guide' => Action::make('guide')
                    ->label(fn (): string => __t('admin_nav.account.guide'))
                    ->icon(Heroicon::OutlinedBookOpen)
                    ->url(fn (): string => AdminGuide::getUrl()),
                // The way back to what students see, to check a change as a
                // student would meet it.
                'studentSite' => Action::make('studentSite')
                    ->label(fn (): string => __t('admin_nav.account.student_site'))
                    // Leaving the panel; the graduation cap is Certificates.
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (): string => route('academy.home')),
            ])
            ->colors([
                'primary' => Color::Amber,
            ])
            ->brandName('Pilot Academy')
            // Without a theme the panel loads only Filament's own precompiled
            // stylesheet, which has no Tailwind utility layer: a utility class
            // in one of our panel views compiles to nothing and does nothing,
            // silently. The theme is built by CI into the committed bundle
            // along with the rest of resources/ — see build-assets.yml.
            ->viteTheme('resources/css/filament/admin/theme.css')
            // Filament's own brand API rather than a custom view: it applies the
            // height as an inline style and swaps the dark lockup through its
            // fi-logo-light/fi-logo-dark classes. The panel stylesheet carries no
            // Tailwind utility layer, so h-*/dark:* classes inside a custom view
            // are inert — the logo was falling back to Filament's default 1.5rem
            // box with both lockups stacked inside it.
            //
            // A missing file gives null, which makes Filament print the brand name.
            ->brandLogo(fn (): ?string => self::brandAsset('img/pilot-logo.png'))
            ->darkModeBrandLogo(fn (): ?string => self::brandAsset('img/pilot-logo-white.png'))
            // Sized for the job it is doing. In the panel chrome the logo is a
            // wayfinding mark beside the navigation and should stay quiet; on the
            // sign-in screen it is the only brand element on the page, and at
            // sidebar size it sat below the 24px "Sign in" heading in the visual
            // hierarchy — the utility label out-ranking the brand.
            ->brandLogoHeight(fn (): string => request()->routeIs('filament.*.auth.*') ? '3rem' : '1.75rem')
            ->favicon(asset('img/pilot-mark.svg').'?v='.config('app.version'))
            // The bell, top right. First use: telling a course's owner when a
            // change leaves it broken for students (App\Actions\NotifyContentOwners).
            ->databaseNotifications()
            // What a failed action shows when APP_DEBUG is off (production): a
            // short notice instead of the error page. With debug on, Filament
            // shows the full error, SQL included — never in production.
            ->registerErrorNotification(
                fn (): string => __t('admin_common.error_title'),
                fn (): string => __t('admin_common.error_body'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            // The Settings cluster: Profile, Integrations, Mail, Translations
            // and Languages as one sidebar entry with a tab strip across the
            // top of each (Settings::$subNavigationPosition), rather than
            // five separate sidebar links. discoverClusters() also re-scans
            // this directory for Page/Resource subclasses, but there are none
            // here — every clustered page/resource lives in its own usual
            // folder (Filament/Pages, Filament/Resources/…) and just carries
            // a $cluster property.
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
            ->pages([
                Dashboard::class,
            ])
            // The sidebar is grouped by job — build the training, look after the
            // people taking it, see what came of it, read how it all works —
            // and in that order. Items declare their group by name; this fixes
            // the order the groups appear in. Labels are closures: they are read
            // per request, after SetLocale, so the menu is in the admin's language
            // — each page's getNavigationGroup() returns the same translation.
            ->navigationGroups(collect(['content', 'people', 'results', 'docs', 'settings'])
                ->map(fn (string $group): NavigationGroup => NavigationGroup::make()
                    ->label(fn (): string => __t("admin_nav.groups.{$group}")))
                ->all())
            // The dashboard shows the academy, not the panel. Filament's
            // account and version cards are deliberately left off: signing out
            // belongs in the profile menu, top right, where people look for it.
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            // The release number at the very bottom of the sidebar, so anyone
            // can answer "which version is this?" without opening a terminal.
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): string => view('filament.sidebar-version')->render(),
            )
            // What's new, one click from any page: an icon beside search.
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                fn (): string => view('filament.topbar-whats-new')->render(),
            )
            // The language button, at the far right past the account menu.
            // USER_MENU_AFTER stays inside the top bar's control cluster;
            // TOPBAR_END would sit beside it and shift the whole bar.
            ->renderHook(
                PanelsRenderHook::USER_MENU_AFTER,
                fn (): string => view('filament.topbar-language-switcher')->render(),
            )
            // "Forgot password?" under the panel's own login form, pointing at
            // the same reset pages the student site uses.
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => view('filament.login-forgot-password')->render(),
            )
            ->sidebarWidth('18rem')
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                SetLocale::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                AdvanceDescriptTranslations::class,
            ]);
    }

    /** Absolute URL for a brand image, or null when that file has not been added. */
    private static function brandAsset(string $path): ?string
    {
        return is_file(public_path($path)) ? asset($path) : null;
    }
}
