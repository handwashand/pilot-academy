@extends('academy.layout')

@section('title', __t('academy.errors.expired.title'))

@section('content')
    @include('errors.partials.message', [
        'key' => 'expired',
        'code' => '419',
        'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'actions' => [
            [url()->previous(route('academy.home')), __t('academy.errors.go_back')],
            [route('academy.home'), __t('academy.not_found.home')],
        ],
    ])
@endsection
