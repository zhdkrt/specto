@extends('layouts.account', ['bg' => 'cab-reviews', 'pageTitle' => 'Редактирование отзыва – Specto'])

@section('account')
    <livewire:account-lists section="reviews" :initial-review-id="$review->id" />
@endsection
