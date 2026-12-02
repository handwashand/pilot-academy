{{--
    Settings → Security: counts for the period, the busiest addresses, then
    every event (the table). Layout as approved on the "Security log" canvas.
--}}
@php
    $counts = $this->counts();
    $busiest = $this->busiest();
    $types = \App\Models\SecurityEvent::typeLabels();
    $attention = [\App\Models\SecurityEvent::TYPE_LOCKOUT, \App\Models\SecurityEvent::TYPE_TAMPERED];
@endphp

<x-filament-panels::page>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @if ($this->ip)
                <x-filament::badge color="info">{{ __t('admin_pages.security.only_address', ['ip' => $this->ip]) }}</x-filament::badge>
                <x-filament::link :href="\App\Filament\Pages\SecurityLog::getUrl(['days' => $this->period()])" size="sm">
                    {{ __t('admin_pages.security.all_addresses') }}
                </x-filament::link>
            @endif
        </div>

        <x-filament::tabs :label="__t('admin_pages.security.period')">
            @foreach ($this->periodLinks() as $days => $url)
                <x-filament::tabs.item tag="a" :href="$url" :active="$this->period() === $days">
                    {{ $days === 1 ? __t('admin_pages.security.today') : __t('admin_pages.security.last_days', ['days' => $days]) }}
                </x-filament::tabs.item>
            @endforeach
        </x-filament::tabs>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($counts as $type => $count)
            @php $alert = in_array($type, $attention, true) && $count > 0; @endphp
            <section @class([
                'rounded-xl border p-5 shadow-sm',
                'border-warning-300 bg-warning-50 dark:border-warning-500/40 dark:bg-warning-500/10' => $alert,
                'border-gray-200 bg-white dark:border-white/10 dark:bg-gray-900' => ! $alert,
            ])>
                <h2 @class(['text-sm', 'text-warning-700 dark:text-warning-400' => $alert, 'text-gray-600 dark:text-gray-300' => ! $alert])>{{ $types[$type] }}</h2>
                <p class="mt-2 text-3xl font-bold tabular-nums text-gray-950 dark:text-white">{{ $count }}</p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __t("admin_pages.security.explain.{$type}") }}</p>
            </section>
        @endforeach
    </div>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
        <div class="border-b border-gray-200 px-5 py-4 dark:border-white/10">
            <h2 class="text-base font-semibold text-gray-950 dark:text-white">{{ __t('admin_pages.security.busiest') }}</h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ __t('admin_pages.security.busiest_help') }}</p>
        </div>

        @if ($busiest->isEmpty())
            <p class="px-5 py-6 text-sm text-gray-500 dark:text-gray-400">{{ __t('admin_pages.security.empty') }}</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                    <thead class="bg-gray-50 text-xs text-gray-600 dark:bg-white/5 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-3 text-start font-semibold">{{ __t('admin_pages.security.address') }}</th>
                            <th class="px-3 py-3 text-start font-semibold">{{ __t('admin_pages.security.events') }}</th>
                            <th class="px-3 py-3 text-start font-semibold">{{ __t('admin_pages.security.tried') }}</th>
                            <th class="px-3 py-3 text-start font-semibold">{{ __t('admin_pages.security.first_seen') }}</th>
                            <th class="px-3 py-3 text-start font-semibold">{{ __t('admin_pages.security.last_seen') }}</th>
                            <th class="px-5 py-3"><span class="sr-only">{{ __t('admin_pages.security.see_events') }}</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        @foreach ($busiest as $row)
                            <tr>
                                <td class="px-5 py-3 font-mono text-gray-950 dark:text-white">{{ $row['ip'] }}</td>
                                <td class="px-3 py-3">
                                    <x-filament::badge :color="$row['total'] >= \App\Models\SecurityEvent::ALERT_THRESHOLD ? 'warning' : 'info'">{{ $row['total'] }}</x-filament::badge>
                                </td>
                                <td class="px-3 py-3 text-gray-700 dark:text-gray-200">
                                    {{ collect($row['types'])->map(fn (int $n, string $type): string => ($types[$type] ?? $type).' '.$n)->implode(' · ') }}
                                    @if ($row['emails'] > 0)
                                        <span class="text-gray-500 dark:text-gray-400">· {{ __tc('admin_pages.security.emails_tried', $row['emails']) }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ $row['first']->isoFormat('lll') }}</td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ $row['last']->isoFormat('lll') }}</td>
                                <td class="px-5 py-3 text-end">
                                    <x-filament::link :href="$row['url']" size="sm">{{ __t('admin_pages.security.see_events') }}</x-filament::link>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section>
        <h2 class="mb-3 text-base font-semibold text-gray-950 dark:text-white">{{ __t('admin_pages.security.all_events') }}</h2>
        {{ $this->table }}
    </section>
</x-filament-panels::page>
