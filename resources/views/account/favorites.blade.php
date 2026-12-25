@extends('layouts.account', ['bg' => 'cab-favorites', 'pageTitle' => 'Избранное – Specto'])

@section('account')
    <livewire:account-lists section="favorites" />
@endsection
