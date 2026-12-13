<?php

declare(strict_types=1);

return [
    'common' => [
        'tagline' => 'Routenplaner für öffentliche Verkehrsmittel',
        'back' => 'Zurück',
        'search' => 'Suchen',
        'save' => 'Speichern',
        'min' => 'Min.',
        'h' => 'Std.',
        'm' => 'm',
        'km' => ':distance km',
        'cancelled' => 'Fällt aus',
    ],
    'nav' => [
        'search' => 'Suchen',
        'nearby' => 'In der Nähe',
        'settings' => 'Einstellungen',
    ],
    'search' => [
        'heading' => 'Reise planen',
        'intro' => 'Suche Verbindungen nach Haltestelle, Adresse oder Kartenpunkt.',
        'from' => 'Von',
        'to' => 'Nach',
        'from_placeholder' => 'Haltestelle oder Adresse…',
        'to_placeholder' => 'Haltestelle oder Adresse…',
        'when' => 'Datum und Uhrzeit',
        'arrive_by' => 'Ankunft',
        'swap' => 'Start und Ziel tauschen',
        'submit' => 'Suchen',
        'nearby_hint' => 'Du suchst die nächsten Abfahrten in deiner Umgebung?',
    ],
    'trip' => [
        'title' => 'Verbindungsergebnisse',
        'heading' => ':from → :to',
        'departure' => 'Abfahrt',
        'no_results' => 'Für diese Verbindung wurden keine Verbindungen gefunden.',
        'transfers' => '{0} direkt|{1} 1 Umstieg|[2,*] :count Umstiege',
        'walk' => 'Fußweg',
        'intermediate' => '{1} 1 Zwischenhalt|[2,*] :count Zwischenhalte',
        'errors' => [
            'api' => 'Der Routing-Server ist nicht erreichbar. Bitte später erneut versuchen.',
            'missing_position' => 'Bitte Start und Ziel aus den Vorschlägen auswählen.',
        ],
    ],
    'departures' => [
        'title' => 'Abfahrten',
        'no_results' => 'Keine kommenden Abfahrten gefunden.',
        'time' => 'Zeit',
        'line' => 'Linie',
        'direction' => 'Richtung',
        'track' => 'Gleis',
        'errors' => [
            'api' => 'Abfahrten konnten nicht geladen werden. Bitte später erneut versuchen.',
        ],
    ],
    'nearby' => [
        'title' => 'Haltestellen in der Nähe',
        'heading' => 'Haltestellen in der Nähe',
        'intro' => 'Finde Haltestellen um eine Position und sieh dir deren nächste Abfahrten an.',
        'locate' => 'Meinen Standort verwenden',
        'no_results' => 'Keine Haltestellungen an dieser Position gefunden.',
        'errors' => [
            'api' => 'Haltestellen konnten nicht geladen werden. Bitte später erneut versuchen.',
        ],
    ],
    'settings' => [
        'title' => 'Einstellungen',
        'heading' => 'Einstellungen',
        'api_heading' => 'Routing-Server',
        'api_intro' => 'sneaky-routes nutzt einen MOTIS-Server für alle Abfragen. Du kannst jede kompatible Instanz eintragen; standardmäßig wird die öffentliche Transitous-Instanz verwendet.',
        'current' => 'Aktueller Server',
        'healthy' => 'erreichbar',
        'unhealthy' => 'nicht erreichbar',
        'base_url' => 'Server-Basis-URL',
        'reset' => 'Auf Standard zurücksetzen',
        'base_url_blocked' => 'Diese Serveradresse ist nicht erlaubt. Hier können nur öffentliche http(s)-Adressen eingetragen werden.',
        'saved' => 'Einstellungen gespeichert.',
        'language_heading' => 'Sprache',
    ],
    'footer' => [
        'data' => 'Routing-Daten von',
        'license' => 'AGPL-3.0',
    ],

    'offline' => [
        'title' => 'Offline',
        'message' => 'Du bist offline. Zwischengespeicherte Seiten bleiben verfügbar; neue Suchen benötigen eine Internetverbindung.',
    ],
];
