<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', trans('app.common.tagline')) · {{ config('app.name') }}</title>
    <meta name="description" content="{{ trans('app.common.tagline') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <nav class="container nav">
        <a class="brand" href="{{ route('search') }}">
            <i class="fa-solid fa-route" aria-hidden="true"></i>
            <span>{{ config('app.name') }}</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('search') }}" @class(['active' => request()->routeIs('search', 'trip.search')])>
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <span>{{ trans('app.nav.search') }}</span>
            </a>
            <a href="{{ route('nearby') }}" @class(['active' => request()->routeIs('nearby', 'departures.show')])>
                <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
                <span>{{ trans('app.nav.nearby') }}</span>
            </a>
            <a href="{{ route('settings.edit') }}" @class(['active' => request()->routeIs('settings.*')])>
                <i class="fa-solid fa-gear" aria-hidden="true"></i>
                <span>{{ trans('app.nav.settings') }}</span>
            </a>
        </div>
    </nav>
</header>
<main class="container">
    @if (session('status'))
        <div class="flash ok" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ session('status') }}</div>
    @endif
    @if (session('trip_error'))
        <div class="flash error" role="alert"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> {{ session('trip_error') }}</div>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container">
        <p>
            <strong>{{ config('app.name') }}</strong> {{ config('sneakyroutes.version') }} ·
            {{ trans('app.footer.data') }} <a href="https://transitous.org" rel="noopener">Transitous</a> ·
            <a href="{{ config('sneakyroutes.repo_url') }}" rel="noopener">GitHub</a> ·
            {{ trans('app.footer.license') }}
        </p>
    </div>
</footer>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
