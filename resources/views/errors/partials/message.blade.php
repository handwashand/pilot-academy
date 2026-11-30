{{-- The body of a student-site error page, in the style of errors/404:
     an icon tile, the status code, a heading, one sentence and buttons.
     $icon is the d attribute of a Heroicons outline path; $actions is a
     list of [url, label], the first drawn as the main button. --}}
<div class="flex flex-col items-center py-10 sm:py-16 text-center">
    <div class="mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-brand to-navy text-white shadow-sm">
        <svg class="h-10 w-10" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
        </svg>
    </div>

    <p class="mb-2 text-sm font-bold uppercase tracking-wide text-brand">{{ $code }}</p>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-navy">{{ __t('academy.errors.'.$key.'.heading') }}</h1>
    <p class="mt-3 max-w-md text-slate-500">{{ __t('academy.errors.'.$key.'.body') }}</p>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        @foreach($actions as [$url, $label])
            <a href="{{ $url }}"
               class="{{ $loop->first ? 'bg-brand text-white hover:bg-blue-700' : 'border border-slate-200 text-slate-600 hover:bg-slate-50' }} flex h-11 items-center rounded-lg px-5 font-semibold">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>
