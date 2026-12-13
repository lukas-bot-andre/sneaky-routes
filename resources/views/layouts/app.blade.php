<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', trans('app.common.tagline')) · {{ config('app.name') }}</title>
    <meta name="description" content="{{ trans('app.common.tagline') }}">
    <meta name="theme-color" content="#005eb8">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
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
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script type="module" src="{{ asset('js/app.js') }}"></script>
</body>
</html>
