<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\Settings;
use App\Models\SecurityEvent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;

/**
 * Settings → Security: failed sign-ins and refused requests, written by
 * App\Actions\RecordSecurityEvent. Counts for the chosen period, the busiest
 * addresses, then every event. Read-only: blocking an address is server work.
 *
 * Superadmins always; an admin only with the View security log right.
 */
class SecurityLog extends Page implements HasTable
{
    use InteractsWithTable;

    /** The periods offered, in days. */
    public const PERIODS = [1, 7, 30, 90];

    protected static ?string $cluster = Settings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static ?int $navigationSort = 80;

    protected static ?string $slug = 'security';

    protected string $view = 'filament.pages.security-log';

    #[Url]
    public int $days = 7;

    /** Set by the bell alert's link and the "See events" links: one address only. */
    #[Url]
    public ?string $ip = null;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->canViewSecurityLog();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public static function getNavigationLabel(): string
    {
        return __t('admin_pages.security.nav');
    }

    public function getTitle(): string
    {
        return __t('admin_pages.security.nav');
    }

    public function getSubheading(): ?string
    {
        return __t('admin_pages.security.subheading', ['days' => SecurityEvent::KEEP_DAYS]);
    }

    /** The period from the address bar, kept to the ones offered. */
    public function period(): int
    {
        return in_array($this->days, self::PERIODS, true) ? $this->days : 7;
    }

    private function since(): Carbon
    {
        return $this->period() === 1 ? now()->startOfDay() : now()->subDays($this->period());
    }

    private function events(): Builder
    {
        return SecurityEvent::query()
            ->where('created_at', '>=', $this->since())
            ->when($this->ip, fn (Builder $query, string $ip): Builder => $query->where('ip', $ip));
    }

    /** @return array<string, int> Events of each type in the period. */
    public function counts(): array
    {
        $counts = $this->events()
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return collect(SecurityEvent::TYPES)
            ->mapWithKeys(fn (string $type): array => [$type => (int) ($counts[$type] ?? 0)])
            ->all();
    }

    /** @return array<string, string> The period buttons: label => url. */
    public function periodLinks(): array
    {
        return collect(self::PERIODS)
            ->mapWithKeys(fn (int $days): array => [$days => static::getUrl(array_filter(['days' => $days, 'ip' => $this->ip]))])
            ->all();
    }

    /**
     * The ten addresses behind the most events in the period, with what they
     * tried. Grouped in PHP over one query, so it reads the same on SQLite
     * and PostgreSQL.
     *
     * @return Collection<int, array{ip: string, total: int, types: array<string, int>, emails: int, first: Carbon, last: Carbon, url: string}>
     */
    public function busiest(): Collection
    {
        $top = $this->events()
            ->whereNotNull('ip')
            ->selectRaw('ip, count(*) as total')
            ->groupBy('ip')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'ip');

        if ($top->isEmpty()) {
            return collect();
        }

        $rows = $this->events()
            ->whereIn('ip', $top->keys())
            ->get(['ip', 'type', 'email', 'created_at'])
            ->groupBy('ip');

        return $top->map(function (int $total, string $ip) use ($rows): array {
            $events = $rows[$ip];

            return [
                'ip' => $ip,
                'total' => $total,
                'types' => $events->countBy('type')->sortDesc()->all(),
                'emails' => $events->pluck('email')->filter()->unique()->count(),
                'first' => $events->min('created_at'),
                'last' => $events->max('created_at'),
                'url' => static::getUrl(['days' => $this->period(), 'ip' => $ip]),
            ];
        })->values();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => $this->events())
            ->defaultSort('created_at', 'desc')
            ->paginated([25, 50, 100])
            ->defaultPaginationPageOption(50)
            ->columns([
                TextColumn::make('created_at')
                    ->label(__t('admin_pages.security.when'))
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('type')
                    ->label(__t('admin_pages.security.type'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => SecurityEvent::typeLabels()[$state] ?? $state)
                    ->color(fn (string $state): string => in_array($state, [SecurityEvent::TYPE_LOCKOUT, SecurityEvent::TYPE_TAMPERED], true) ? 'warning' : 'gray'),

                TextColumn::make('ip')
                    ->label(__t('admin_pages.security.address'))
                    ->fontFamily('mono')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('path')
                    ->label(__t('admin_pages.security.where'))
                    ->limit(40)
                    ->placeholder('—'),

                TextColumn::make('email')
                    ->label(__t('admin_pages.security.email'))
                    ->placeholder('—')
                    // LOWER … LIKE: PostgreSQL's LIKE minds the case.
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query
                        ->whereRaw('LOWER(email) LIKE ?', ['%'.Str::lower($search).'%'])),

                TextColumn::make('user_agent')
                    ->label(__t('admin_pages.security.browser'))
                    ->limit(40)
                    ->tooltip(fn (SecurityEvent $record): ?string => $record->user_agent)
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__t('admin_pages.security.type'))
                    ->options(SecurityEvent::typeLabels()),
            ])
            ->emptyStateHeading(__t('admin_pages.security.empty'))
            ->emptyStateDescription(__t('admin_pages.security.empty_description'));
    }
}
