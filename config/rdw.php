<?php

return [
    'base_url' => 'https://opendata.rdw.nl/resource',
    'datasets' => [
        'voertuigen' => 'm9d7-ebf2',   // Gekentekende voertuigen
        'brandstof' => '8ys7-d773',    // Gekentekende voertuigen brandstof
    ],
    'app_token' => env('RDW_APP_TOKEN'),
    'timeout' => 10,
    'cache_minuten' => 60,
];
