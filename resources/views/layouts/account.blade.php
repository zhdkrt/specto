@extends('layouts.app', ['bg' => $bg ?? 'cab-profile', 'mainClass' => 'cabinet', 'pageTitle' => $pageTitle ?? null])

@section('content')
    <livewire:account-summary />
    @include('account.partials.tabs')
    @yield('account')
@endsection
