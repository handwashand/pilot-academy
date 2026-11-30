{{-- Layout for 500 and 503. These show when the app itself is broken or
     down for maintenance, so this page must not need the database, the
     session, the routes' middleware or the built CSS bundle: no site
     header, no __t() (it reads the translations table), plain __() from the
     shipped lang files, and inline styles. --}}
@php
    $locale = app()->getLocale();
    $rtl = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('academy.errors.'.$key.'.title') }}</title>
    <link rel="icon" href="{{ asset('img/pilot-mark.svg') }}" type="image/svg+xml">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 16px; box-sizing: border-box; background: #f8fafc; color: #1e293b; font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; text-align: center; }
        .logo { height: 48px; width: auto; margin-bottom: 40px; }
        .tile { width: 80px; height: 80px; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #fff; background: linear-gradient(to bottom right, #1463ff, #0a2540); margin-bottom: 24px; }
        .code { margin: 0 0 8px; font-size: 14px; font-weight: 700; letter-spacing: .05em; color: #1463ff; }
        h1 { margin: 0; font-size: 28px; font-weight: 800; color: #0a2540; }
        p.body { margin: 12px 0 0; max-width: 28rem; color: #64748b; line-height: 1.5; }
        .actions { margin-top: 32px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        .btn { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border-radius: 8px; font-weight: 600; text-decoration: none; }
        .btn-main { background: #1463ff; color: #fff; }
        .btn-main:hover { background: #1d4ed8; }
        .btn-plain { border: 1px solid #e2e8f0; color: #475569; }
        .btn-plain:hover { background: #f1f5f9; }
    </style>
</head>
<body>
    <img class="logo" src="{{ asset('img/pilot-logo.png') }}" alt="Pilot Academy">
    <main>
        <div class="tile" style="margin-inline: auto">
            <svg width="40" height="40" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
        </div>
        <p class="code">{{ $code }}</p>
        <h1>{{ __('academy.errors.'.$key.'.heading') }}</h1>
        <p class="body">{{ __('academy.errors.'.$key.'.body') }}</p>
        <div class="actions">
            <a class="btn btn-main" href="{{ url()->current() }}">{{ __('academy.errors.try_again') }}</a>
            @if($home ?? false)
                <a class="btn btn-plain" href="{{ url('/') }}">{{ __('academy.not_found.home') }}</a>
            @endif
        </div>
    </main>
</body>
</html>
