@extends('layouts.app')

@section('title', trans('app.nav.search'))

@section('content')
<section class="card search-card">
    <h1>{{ trans('app.search.heading') }}</h1>
    <p class="muted">{{ trans('app.search.intro') }}</p>

    <form method="GET" action="{{ route('trip.search') }}" id="trip-form" autocomplete="off">
        <div class="field-group">
            <div class="field" data-autocomplete>
                <label for="from">{{ trans('app.search.from') }}</label>
                <div class="input-row">
                    <i class="fa-solid fa-location-dot field-icon" aria-hidden="true"></i>
                    <input type="text" id="from" name="from" required maxlength="200"
                           value="{{ old('from') }}"
                           placeholder="{{ trans('app.search.from_placeholder') }}">
                </div>
                <input type="hidden" name="from_stop_id" value="{{ old('from_stop_id') }}">
                <input type="hidden" name="from_lat" value="{{ old('from_lat') }}">
                <input type="hidden" name="from_lon" value="{{ old('from_lon') }}">
                <ul class="autocomplete" hidden></ul>
            </div>
            <button type="button" class="swap" id="swap" title="{{ trans('app.search.swap') }}" aria-label="{{ trans('app.search.swap') }}">
                <i class="fa-solid fa-arrow-down-up-across-line" aria-hidden="true"></i>
            </button>
            <div class="field" data-autocomplete>
                <label for="to">{{ trans('app.search.to') }}</label>
                <div class="input-row">
                    <i class="fa-solid fa-location-dot field-icon" aria-hidden="true"></i>
                    <input type="text" id="to" name="to" required maxlength="200"
                           value="{{ old('to') }}"
                           placeholder="{{ trans('app.search.to_placeholder') }}">
                </div>
                <input type="hidden" name="to_stop_id" value="{{ old('to_stop_id') }}">
                <input type="hidden" name="to_lat" value="{{ old('to_lat') }}">
                <input type="hidden" name="to_lon" value="{{ old('to_lon') }}">
                <ul class="autocomplete" hidden></ul>
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="when">{{ trans('app.search.when') }}</label>
                <input type="datetime-local" id="when" name="when" value="{{ old('when') }}">
            </div>
            <div class="field checkbox-field">
                <label>
                    <input type="checkbox" name="arrive_by" value="1" @checked(old('arrive_by'))>
                    {{ trans('app.search.arrive_by') }}
                </label>
            </div>
            <button type="submit" class="button primary">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                {{ trans('app.search.submit') }}
            </button>
        </div>
    </form>
</section>

<section class="card">
    <h2>{{ trans('app.nearby.heading') }}</h2>
    <p class="muted">{{ trans('app.search.nearby_hint') }}</p>
    <a class="button" href="{{ route('nearby') }}">
        <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
        {{ trans('app.nearby.locate') }}
    </a>
</section>
@endsection
