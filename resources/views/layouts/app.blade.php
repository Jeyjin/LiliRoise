<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="height: 100%;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Лили Роуз</title>

    <!-- Scripts -->
    <script src="{{ asset('public/js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('css/cart.css') }}" rel="stylesheet">
    <link href="{{ asset('css/catalog.css') }}" rel="stylesheet">
    <link href="{{ asset('css/product.css') }}" rel="stylesheet">
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet">
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <link href="{{ asset('css/checkout.css') }}" rel="stylesheet">
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh; margin: 0;">
<div class="container-xxl">
    <nav class="navbar navbar-expand-lg bg-body-tertiary" style="background-color: transparent !important;">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('landing.home') }}">Лили Роуз</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link{{ request()->routeIs('landing.catalog') ? ' active' : '' }}" href="{{ route('landing.catalog') }}">Каталог</a>
                    <a class="nav-link{{ request()->routeIs('landing.contact') ? ' active' : '' }}" href="{{ route('landing.contact') }}">Где мы находимся?</a>
                    @auth
                        <a class="nav-link{{ request()->routeIs('cart') ? ' active' : '' }}" href="{{ route('cart') }}">
                            Корзина
                        </a>
                    @endauth
                </div>
            </div>
            @auth
                <div class="d-flex gap-2">
                    @if(Auth::user()->isAdmin())
                        <a class="btn btn-outline-secondary" href="{{ route('admin') }}">Админка</a>
                    @endif
                    <a class="btn btn-outline-secondary" href="{{ route('landing.profile') }}">Профиль</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark">Выйти</button>
                    </form>
                </div>
            @else
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-secondary" href="{{ route('login') }}">Войти</a>
                    <a class="btn btn-dark" href="{{ route('register') }}">Регистрация</a>
                </div>
            @endauth
        </div>
    </nav>
</div>

<main class="py-4" style="flex: 1;">
    @yield('content')
</main>

<footer style="background-color: #ffd6e7; padding: 1rem 0; text-align: center; width: 100%;">
    <div class="container-xxl">
        <p style="color: #333; margin: 0; font-weight: 500;">
            © 2026 Лили Роуз. Все права защищены.
        </p>
    </div>
</footer>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
