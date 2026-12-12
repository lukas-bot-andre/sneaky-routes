@extends('layouts.app')

@section('title', trans('app.settings.title'))

@section('content')
<h1>{{ trans('app.settings.heading') }}</h1>

<section class="card">
    <h2>{{ trans('app.settings.api_heading') }}</h2>
    <p class="muted">{{ trans('app.settings.api_intro') }}</p>
    <p>
        <span class="muted">{{ trans('app.settings.current') }}:</span>
        <code>{{ $baseUrl }}</code>
        @if ($healthy)
            <span class="badge ok"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i> {{ trans('app.settings.healthy') }}</span>
        @else
            <span class="badge down"><i class="fa-solid fa-plug-circle-xmark" aria-hidden="true"></i> {{ trans('app.settings.unhealthy') }}</span>
        @endif
        @if ($realtime)
            <span class="badge">RT</span>
        @endif
        @if ($gbfs)
            <span class="badge">GBFS</span>
        @endif
    </p>

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="field">
            <label for="motis_base_url">{{ trans('app.settings.base_url') }}</label>
            <input type="url" id="motis_base_url" name="motis_base_url"
                   value="{{ old('motis_base_url', session('motis_base_url')) }}"
                   placeholder="https://api.transitous.org" maxlength="255">
            @error('motis_base_url')
                <div class="flash error" role="alert">{{ $message }}</div>
            @enderror
        </div>
        <div class="field-row">
            <button type="submit" class="button primary">{{ trans('app.common.save') }}</button>
            @if ($hasOverride)
                <button type="submit" class="button" name="motis_base_url" value="">{{ trans('app.settings.reset') }}</button>
            @endif
        </div>
    </form>
</section>

<section class="card">
    <h2>{{ trans('app.settings.language_heading') }}</h2>
    <div class="locale-list">
        @foreach (config('sneakyroutes.locales') as $locale)
            <a @class(['button', 'primary' => app()->getLocale() === $locale, 'active-locale' => app()->getLocale() === $locale])
               href="{{ route('locale.switch', $locale) }}">{{ strtoupper($locale) }}</a>
        @endforeach
    </div>
</section>
@endsection
