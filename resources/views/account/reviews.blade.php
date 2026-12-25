@extends('layouts.account', ['bg' => 'cab-reviews', 'pageTitle' => 'Мои комментарии – Specto'])

@section('account')
    <livewire:account-lists section="reviews" />
@endsection
