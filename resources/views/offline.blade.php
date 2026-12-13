@extends('layouts.app')

@section('title', trans('app.offline.title'))

@section('content')
    <div class="card empty">
        <h1>{{ trans('app.offline.title') }}</h1>
        <p>{{ trans('app.offline.message') }}</p>
        <p><a class="button primary" href="{{ route('search') }}">{{ trans('app.common.search') }}</a></p>
    </div>
@endsection
