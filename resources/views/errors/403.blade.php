@extends('layouts.app', ['pageTitle' => 'Доступ запрещён – Specto'])
@section('content')
    <section class="access-error">
        <div>
            <h1>Доступ запрещён</h1>
            <p>У вас нет прав для выполнения этого действия или просмотра страницы.</p>
            <x-primary-button :href="route('home')">На главную</x-primary-button>
        </div><span class="access-error-code">403</span>
    </section>
@endsection
