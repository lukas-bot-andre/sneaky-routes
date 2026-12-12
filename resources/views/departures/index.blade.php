@extends('layouts.app')

@section('title', trans('app.departures.title'))

@section('content')
<a class="back" href="{{ route('nearby') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ trans('app.common.back') }}</a>

<h1><i class="fa-solid fa-stop" aria-hidden="true"></i> {{ $stopName }}</h1>

@if ($error)
    <div class="flash error" role="alert">{{ $error }}</div>
@elseif (count($stopTimes) === 0)
    <div class="card empty">{{ trans('app.departures.no_results') }}</div>
@else
    <table class="departures">
        <thead>
        <tr>
            <th>{{ trans('app.departures.time') }}</th>
            <th>{{ trans('app.departures.line') }}</th>
            <th>{{ trans('app.departures.direction') }}</th>
            <th>{{ trans('app.departures.track') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($stopTimes as $stopTime)
            @php
                $place = $stopTime->getPlace();
                $delay = \App\Support\Format::delay($place?->getScheduledDeparture(), $place?->getDeparture());
                $track = $place?->getTrack() ?: $place?->getScheduledTrack();
            @endphp
            <tr @class(['cancelled' => $stopTime->getCancelled()])>
                <td>
                    @if ($stopTime->getCancelled())
                        <span class="badge down">{{ trans('app.common.cancelled') }}</span>
                    @elseif ($delay !== null && $delay > 0)
                        <span class="time strike">{{ \App\Support\Format::time($place?->getScheduledDeparture()) }}</span>
                        <span class="time delayed">+{{ $delay }} · {{ \App\Support\Format::time($place?->getDeparture()) }}</span>
                    @else
                        <span class="time">{{ \App\Support\Format::time($place?->getScheduledDeparture()) }}</span>
                    @endif
                </td>
                <td><span class="line-badge">{{ $stopTime->getRouteShortName() }}</span></td>
                <td>{{ $stopTime->getHeadsign() }}</td>
                <td>{{ $track }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
@endsection
