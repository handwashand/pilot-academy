@extends('academy.layout')

@section('title', __t('academy.errors.too_many.title'))

@section('content')
    @include('errors.partials.message', [
        'key' => 'too_many',
        'code' => '429',
        'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'actions' => [[route('academy.home'), __t('academy.not_found.home')]],
    ])
@endsection
