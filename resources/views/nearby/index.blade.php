@extends('layouts.app')

@section('title', trans('app.nearby.title'))

@section('content')
<h1>{{ trans('app.nearby.heading') }}</h1>
<p class="muted">{{ trans('app.nearby.intro') }}</p>

<section class="card">
    <form method="GET" action="{{ route('nearby') }}" class="nearby-form">
        <div class="field">
            <label for="lat">Latitude</label>
            <input type="number" step="any" min="-90" max="90" id="lat" name="lat"
                   value="{{ old('lat', $lat ?? '') }}" @if(! isset($stops)) required @endif>
        </div>
        <div class="field">
            <label for="lon">Longitude</label>
            <input type="number" step="any" min="-180" max="180" id="lon" name="lon"
                   value="{{ old('lon', $lon ?? '') }}" @if(! isset($stops)) required @endif>
        </div>
        <button type="button" class="button" id="geolocate">
            <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
            {{ trans('app.nearby.locate') }}
        </button>
        <button type="submit" class="button primary">{{ trans('app.common.search') }}</button>
    </form>
</section>

@if ($error ?? null)
    <div class="flash error" role="alert">{{ $error }}</div>
@endif

@if (isset($stops))
    @if (count($stops) === 0)
        <div class="card empty">{{ trans('app.nearby.no_results') }}</div>
    @else
        <ul class="stop-list">
            @foreach ($stops as $stop)
                <li class="card stop-item">
                    <i class="fa-solid fa-bus stop-icon" aria-hidden="true"></i>
                    <div>
                        <a class="stop-name"
                           href="{{ route('departures.show', ['stopId' => $stop->getId(), 'name' => $stop->getName()]) }}">
                            {{ $stop->getName() }}
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endif
@endsection
