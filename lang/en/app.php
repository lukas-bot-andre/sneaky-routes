<?php

declare(strict_types=1);

return [
    'common' => [
        'tagline' => 'Route planner for public transport',
        'back' => 'Back',
        'search' => 'Search',
        'save' => 'Save',
        'min' => 'min',
        'h' => 'h',
        'm' => 'm',
        'km' => ':distance km',
        'cancelled' => 'Cancelled',
    ],
    'nav' => [
        'search' => 'Search',
        'nearby' => 'Nearby',
        'settings' => 'Settings',
    ],
    'search' => [
        'heading' => 'Plan your journey',
        'intro' => 'Search connections by station, address or point on the map.',
        'from' => 'From',
        'to' => 'To',
        'from_placeholder' => 'Station or address…',
        'to_placeholder' => 'Station or address…',
        'when' => 'Date and time',
        'arrive_by' => 'Arrive by',
        'swap' => 'Swap start and destination',
        'submit' => 'Search',
        'nearby_hint' => 'Looking for the next departures around you?',
    ],
    'trip' => [
        'title' => 'Trip results',
        'heading' => ':from → :to',
        'departure' => 'departure',
        'no_results' => 'No connections found for this trip.',
        'transfers' => '{0} direct|{1} 1 transfer|[2,*] :count transfers',
        'walk' => 'walk',
        'intermediate' => '{1} 1 intermediate stop|[2,*] :count intermediate stops',
        'errors' => [
            'api' => 'The routing server could not be reached. Please try again later.',
            'missing_position' => 'Please pick a start and destination from the suggestions.',
        ],
    ],
    'departures' => [
        'title' => 'Departures',
        'no_results' => 'No upcoming departures found.',
        'time' => 'Time',
        'line' => 'Line',
        'direction' => 'Direction',
        'track' => 'Track',
        'errors' => [
            'api' => 'Departures could not be loaded. Please try again later.',
        ],
    ],
    'nearby' => [
        'title' => 'Nearby stops',
        'heading' => 'Nearby stops',
        'intro' => 'Find stops around a position and browse their next departures.',
        'locate' => 'Use my location',
        'no_results' => 'No stops found near this position.',
        'errors' => [
            'api' => 'Nearby stops could not be loaded. Please try again later.',
        ],
    ],
    'settings' => [
        'title' => 'Settings',
        'heading' => 'Settings',
        'api_heading' => 'Routing server',
        'api_intro' => 'sneaky-routes uses a MOTIS server for all lookups. You can point it at any compatible instance; the public Transitous instance is used by default.',
        'current' => 'Current server',
        'healthy' => 'reachable',
        'unhealthy' => 'unreachable',
        'base_url' => 'Server base URL',
        'reset' => 'Reset to default',
        'base_url_blocked' => 'This server address is not allowed. Only public http(s) URLs can be set here.',
        'saved' => 'Settings saved.',
        'language_heading' => 'Language',
    ],
    'footer' => [
        'data' => 'Routing data by',
        'license' => 'AGPL-3.0',
    ],

    'offline' => [
        'title' => 'Offline',
        'message' => 'You are offline. Cached pages stay available; new searches need an internet connection.',
    ],
];
