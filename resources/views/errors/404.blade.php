@extends('layouts.app', ['pageTitle' => 'Страница не найдена – Specto'])

@section('content')
    <section class="not-found">
        <span class="not-found-code">404</span>
        <h1>Страница не найдена</h1>
        <p>Возможно, она была перемещена, или вы просто неверно указали адрес страницы.</p>
        <x-primary-button :href="route('home')">На главную</x-primary-button>
    </section>
@endsection
