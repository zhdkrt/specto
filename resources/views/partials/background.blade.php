@php($bg = $bg ?? 'home')

<div class="page-bg">
    @switch($bg)
        @case('login')
            <div class="bg-art bg-art--login">
                <img class="bg-glow bg-glow--login-l-ring" src="{{ asset('assets/bg/auth/login-l-ring.svg') }}" alt="">
                <img class="bg-glow bg-glow--login-l-core" src="{{ asset('assets/bg/auth/login-l-core.svg') }}" alt="">
                <img class="bg-glow bg-glow--login-r-ring" src="{{ asset('assets/bg/auth/login-r-ring.svg') }}" alt="">
                <img class="bg-glow bg-glow--login-r-core" src="{{ asset('assets/bg/auth/login-r-core.svg') }}" alt="">
            </div>
        @break

        @case('register')
            <div class="bg-art bg-art--register">
                <img class="bg-glow bg-glow--register-l-ring" src="{{ asset('assets/bg/auth/register-l-ring.svg') }}"
                    alt="">
                <img class="bg-glow bg-glow--register-l-core" src="{{ asset('assets/bg/auth/register-l-core.svg') }}"
                    alt="">
                <img class="bg-glow bg-glow--register-r-ring" src="{{ asset('assets/bg/auth/register-r-ring.svg') }}"
                    alt="">
                <img class="bg-glow bg-glow--register-r-core" src="{{ asset('assets/bg/auth/register-r-core.svg') }}"
                    alt="">
            </div>
        @break

        @case('films')
            <div class="bg-art bg-art--films">
                @foreach (['140', '122', '141', '123', '142', '124', '118'] as $glow)
                    <div class="glow glow--films-{{ $glow }}">
                        <div class="glow__t">
                            <div class="glow__box"><img src="{{ asset('assets/bg/films/glow-' . $glow . '.svg') }}"
                                    alt="">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @break

        @case('film')
            <div class="bg-art bg-art--film">
                @foreach (['140', '122', '141', '123'] as $glow)
                    <div class="glow glow--film-{{ $glow }}">
                        <div class="glow__t">
                            <div class="glow__box"><img src="{{ asset('assets/bg/film/glow-' . $glow . '.svg') }}"
                                    alt="">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @break

        @case('cab-favorites')
            <div class="bg-art bg-art--cab-favorites">
                <img class="bg-glow bg-glow--favorites-ring" src="{{ asset('assets/bg/cab/favorites-ring.svg') }}"
                    alt="">
                <img class="bg-glow bg-glow--favorites-core" src="{{ asset('assets/bg/cab/favorites-core.svg') }}"
                    alt="">
            </div>
        @break

        @case('cab-reviews')
            <div class="bg-art bg-art--cab-reviews">
                <img class="bg-glow bg-glow--reviews-ring" src="{{ asset('assets/bg/cab/reviews-ring.svg') }}" alt="">
                <img class="bg-glow bg-glow--reviews-core" src="{{ asset('assets/bg/cab/reviews-core.svg') }}" alt="">
            </div>
        @break

        @case('cab-profile')
            <div class="bg-art bg-art--cab-profile">
                <img class="bg-glow bg-glow--profile-ring" src="{{ asset('assets/bg/cab/profile-ring.svg') }}" alt="">
                <img class="bg-glow bg-glow--profile-core" src="{{ asset('assets/bg/cab/profile-core.svg') }}" alt="">
            </div>
        @break

        @default
            <div class="bg-art">
                @foreach (['140', '122', '141', '123', '142', '124', '143', '125'] as $glow)
                    <div class="glow glow--{{ $glow }}">
                        <div class="glow__t">
                            <div class="glow__box"><img src="{{ asset('assets/bg/glow-' . $glow . '.svg') }}" alt="">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
    @endswitch
</div>
