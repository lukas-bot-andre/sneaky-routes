<?php

declare(strict_types=1);

return [
    'common' => [
        'tagline' => 'Planificateur d’itinéraires pour les transports publics',
        'back' => 'Retour',
        'search' => 'Rechercher',
        'save' => 'Enregistrer',
        'min' => 'min',
        'h' => 'h',
        'm' => 'm',
        'km' => ':distance km',
        'cancelled' => 'Supprimé',
    ],
    'nav' => [
        'search' => 'Rechercher',
        'nearby' => 'À proximité',
        'settings' => 'Paramètres',
    ],
    'search' => [
        'heading' => 'Planifier votre trajet',
        'intro' => 'Recherchez des correspondances par station, adresse ou point sur la carte.',
        'from' => 'Départ',
        'to' => 'Arrivée',
        'from_placeholder' => 'Station ou adresse…',
        'to_placeholder' => 'Station ou adresse…',
        'when' => 'Date et heure',
        'arrive_by' => 'Arrivée à',
        'swap' => 'Échanger départ et arrivée',
        'submit' => 'Rechercher',
        'nearby_hint' => 'Vous cherchez les prochains départs autour de vous ?',
    ],
    'trip' => [
        'title' => 'Résultats du trajet',
        'heading' => ':from → :to',
        'departure' => 'départ',
        'no_results' => 'Aucune correspondance trouvée pour ce trajet.',
        'transfers' => '{0} direct|{1} 1 correspondance|[2,*] :count correspondances',
        'walk' => 'à pied',
        'intermediate' => '{1} 1 arrêt intermédiaire|[2,*] :count arrêts intermédiaires',
        'errors' => [
            'api' => 'Le serveur de calcul d’itinéraires est injoignable. Veuillez réessayer plus tard.',
            'missing_position' => 'Veuillez choisir un départ et une destination dans les suggestions.',
        ],
    ],
    'departures' => [
        'title' => 'Départs',
        'no_results' => 'Aucun départ à venir trouvé.',
        'time' => 'Heure',
        'line' => 'Ligne',
        'direction' => 'Direction',
        'track' => 'Voie',
        'errors' => [
            'api' => 'Les départs n’ont pas pu être chargés. Veuillez réessayer plus tard.',
        ],
    ],
    'nearby' => [
        'title' => 'Arrêts à proximité',
        'heading' => 'Arrêts à proximité',
        'intro' => 'Trouvez des arrêts autour d’une position et consultez leurs prochains départs.',
        'locate' => 'Utiliser ma position',
        'no_results' => 'Aucun arrêt trouvé à cette position.',
        'errors' => [
            'api' => 'Les arrêts à proximité n’ont pas pu être chargés. Veuillez réessayer plus tard.',
        ],
    ],
    'settings' => [
        'title' => 'Paramètres',
        'heading' => 'Paramètres',
        'api_heading' => 'Serveur de calcul',
        'api_intro' => 'sneaky-routes utilise un serveur MOTIS pour toutes les recherches. Vous pouvez indiquer n’importe quelle instance compatible ; l’instance publique Transitous est utilisée par défaut.',
        'current' => 'Serveur actuel',
        'healthy' => 'joignable',
        'unhealthy' => 'injoignable',
        'base_url' => 'URL de base du serveur',
        'reset' => 'Rétablir la valeur par défaut',
        'base_url_blocked' => 'Cette adresse de serveur n’est pas autorisée. Seules les adresses http(s) publiques peuvent être saisies ici.',
        'saved' => 'Paramètres enregistrés.',
        'language_heading' => 'Langue',
    ],
    'footer' => [
        'data' => 'Données de calcul par',
        'license' => 'AGPL-3.0',
    ],

    'offline' => [
        'title' => 'Hors ligne',
        'message' => 'Vous êtes hors ligne. Les pages en cache restent disponibles ; les nouvelles recherches nécessitent une connexion Internet.',
    ],
];
