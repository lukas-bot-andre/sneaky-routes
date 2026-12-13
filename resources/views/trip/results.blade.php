@extends('layouts.app')

@section('title', trans('app.trip.title'))

@section('content')
<a class="back" href="{{ route('search') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ trans('app.common.back') }}</a>

<h1>{{ trans('app.trip.heading', ['from' => $from, 'to' => $to]) }}</h1>
<p class="muted trip-meta">
    {{ $arriveBy ? trans('app.search.arrive_by') : trans('app.trip.departure') }}:
    {{ \App\Support\Format::date($when) }}, {{ \App\Support\Format::time($when) }}
</p>

<div id="map" class="map" data-geo='@json($mapData)'></div>

@if (count($itineraries) === 0)
    <div class="card empty">{{ trans('app.trip.no_results') }}</div>
@else
    @foreach ($itineraries as $index => $itinerary)
        @php
            $transfers = (int) ($itinerary->getTransfers() ?? 0);
        @endphp
        <article class="card itinerary">
            <header class="itinerary-header">
                <span class="itinerary-number">#{{ $index + 1 }}</span>
                <span class="itinerary-time">
                    {{ \App\Support\Format::time($itinerary->getStartTime()) }}
                    –
                    {{ \App\Support\Format::time($itinerary->getEndTime()) }}
                </span>
                <span class="badge">{{ \App\Support\Format::duration($itinerary->getDuration()) }}</span>
                <span class="muted">{{ trans_choice('app.trip.transfers', $transfers, ['count' => $transfers]) }}</span>
            </header>
            <ol class="legs">
                @foreach ($itinerary->getLegs() ?? [] as $leg)
                    @php
                        $intermediate = $leg->getIntermediateStops() ?? [];
                        $line = $leg->getRouteShortName() ?: $leg->getDisplayName();
                        $mode = (string) $leg->getMode();
                    @endphp
                    <li class="leg">
                        <span class="leg-icon" title="{{ $mode }}">
                            @if ($mode === 'WALK')
                                <i class="fa-solid fa-person-walking" aria-hidden="true"></i>
                            @elseif ($mode === 'BIKE')
                                <i class="fa-solid fa-person-biking" aria-hidden="true"></i>
                            @elseif (in_array($mode, ['CAR', 'ODM']))
                                <i class="fa-solid fa-car" aria-hidden="true"></i>
                            @elseif (in_array($mode, ['BUS', 'COACH']))
                                <i class="fa-solid fa-bus" aria-hidden="true"></i>
                            @elseif (in_array($mode, ['SUBWAY', 'METRO']))
                                <i class="fa-solid fa-train-subway" aria-hidden="true"></i>
                            @elseif ($mode === 'TRAM')
                                <i class="fa-solid fa-train-tram" aria-hidden="true"></i>
                            @elseif ($mode === 'FERRY')
                                <i class="fa-solid fa-ship" aria-hidden="true"></i>
                            @elseif (in_array($mode, ['FUNICULAR', 'GONDOLA', 'CABLE_CAR', 'AERIAL_LIFT']))
                                <i class="fa-solid fa-cable-car" aria-hidden="true"></i>
                            @else
                                <i class="fa-solid fa-train" aria-hidden="true"></i>
                            @endif
                        </span>
                        <div class="leg-body">
                            <div class="leg-head">
                                <strong>{{ \App\Support\Format::time($leg->getStartTime()) }}</strong>
                                <span>{{ $leg->getFrom()?->getName() }}</span>
                                @if ($line)
                                    <span class="line-badge" @if ($leg->getRouteColor()) style="background:#{{ $leg->getRouteColor() }}" @endif>{{ $line }}</span>
                                @endif
                                @if ($leg->getHeadsign())
                                    <span class="muted">→ {{ $leg->getHeadsign() }}</span>
                                @endif
                            </div>
                            @if ($mode === 'WALK' && $leg->getDistance())
                                <div class="muted leg-detail">
                                    {{ \App\Support\Format::distance($leg->getDistance()) }} {{ trans('app.trip.walk') }}
                                </div>
                            @endif
                            @if (count($intermediate) > 0)
                                <details class="leg-detail">
                                    <summary>{{ trans_choice('app.trip.intermediate', count($intermediate), ['count' => count($intermediate)]) }}</summary>
                                    <ul>
                                        @foreach ($intermediate as $stop)
                                            <li>{{ \App\Support\Format::time($stop->getArrival() ?? $stop->getDeparture()) }} {{ $stop->getName() }}</li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                            <div class="leg-tail">
                                <strong>{{ \App\Support\Format::time($leg->getEndTime()) }}</strong>
                                <span>{{ $leg->getTo()?->getName() }}</span>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </article>
    @endforeach
@endif
@endsection
