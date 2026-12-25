@extends('layouts.app', ['pageTitle' => 'Некорректный запрос – Specto'])

@section('content')
    <section class="not-found">
        <span class="not-found-code">400</span>
        <h1>Некорректный запрос</h1>
        <p>Проверьте адрес страницы или задайте параметры заново через форму каталога.</p>
        <x-primary-button :href="route('catalog')">Перейти в каталог</x-primary-button>
    </section>
@endsection
