@extends('academy.layout')

@section('title', __t('academy.errors.forbidden.title'))

@section('content')
    @include('errors.partials.message', [
        'key' => 'forbidden',
        'code' => '403',
        'icon' => 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z',
        'actions' => auth()->check()
            ? [[route('academy.home'), __t('academy.not_found.home')]]
            : [[route('academy.home'), __t('academy.not_found.home')], [route('login'), __t('academy.errors.log_in')]],
    ])
@endsection
