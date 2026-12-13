<?php

declare(strict_types=1);

return [
    'common' => [
        'tagline' => 'Planificador de rutas para el transporte público',
        'back' => 'Volver',
        'search' => 'Buscar',
        'save' => 'Guardar',
        'min' => 'min',
        'h' => 'h',
        'm' => 'm',
        'km' => ':distance km',
        'cancelled' => 'Cancelado',
    ],
    'nav' => [
        'search' => 'Buscar',
        'nearby' => 'Cerca',
        'settings' => 'Ajustes',
    ],
    'search' => [
        'heading' => 'Planifica tu viaje',
        'intro' => 'Busca conexiones por estación, dirección o punto del mapa.',
        'from' => 'Desde',
        'to' => 'Hasta',
        'from_placeholder' => 'Estación o dirección…',
        'to_placeholder' => 'Estación o dirección…',
        'when' => 'Fecha y hora',
        'arrive_by' => 'Llegada',
        'swap' => 'Intercambiar origen y destino',
        'submit' => 'Buscar',
        'nearby_hint' => '¿Buscas las próximas salidas a tu alrededor?',
    ],
    'trip' => [
        'title' => 'Resultados del trayecto',
        'heading' => ':from → :to',
        'departure' => 'salida',
        'no_results' => 'No se encontraron conexiones para este trayecto.',
        'transfers' => '{0} directo|{1} 1 transbordo|[2,*] :count transbordos',
        'walk' => 'a pie',
        'intermediate' => '{1} 1 parada intermedia|[2,*] :count paradas intermedias',
        'errors' => [
            'api' => 'No se pudo conectar con el servidor de rutas. Inténtalo de nuevo más tarde.',
            'missing_position' => 'Elige un origen y un destino de las sugerencias.',
        ],
    ],
    'departures' => [
        'title' => 'Salidas',
        'no_results' => 'No se encontraron próximas salidas.',
        'time' => 'Hora',
        'line' => 'Línea',
        'direction' => 'Dirección',
        'track' => 'Andén',
        'errors' => [
            'api' => 'No se pudieron cargar las salidas. Inténtalo de nuevo más tarde.',
        ],
    ],
    'nearby' => [
        'title' => 'Paradas cercanas',
        'heading' => 'Paradas cercanas',
        'intro' => 'Encuentra paradas alrededor de una posición y consulta sus próximas salidas.',
        'locate' => 'Usar mi ubicación',
        'no_results' => 'No se encontraron paradas cerca de esta posición.',
        'errors' => [
            'api' => 'No se pudieron cargar las paradas cercanas. Inténtalo de nuevo más tarde.',
        ],
    ],
    'settings' => [
        'title' => 'Ajustes',
        'heading' => 'Ajustes',
        'api_heading' => 'Servidor de rutas',
        'api_intro' => 'sneaky-routes utiliza un servidor MOTIS para todas las búsquedas. Puedes usar cualquier instancia compatible; por defecto se usa la instancia pública de Transitous.',
        'current' => 'Servidor actual',
        'healthy' => 'accesible',
        'unhealthy' => 'inaccesible',
        'base_url' => 'URL base del servidor',
        'reset' => 'Restablecer valor por defecto',
        'base_url_blocked' => 'Esta dirección de servidor no está permitida. Aquí solo se pueden introducir direcciones http(s) públicas.',
        'saved' => 'Ajustes guardados.',
        'language_heading' => 'Idioma',
    ],
    'footer' => [
        'data' => 'Datos de rutas de',
        'license' => 'AGPL-3.0',
    ],

    'offline' => [
        'title' => 'Sin conexión',
        'message' => 'Estás sin conexión. Las páginas en caché siguen disponibles; las nuevas búsquedas requieren conexión a internet.',
    ],
];
