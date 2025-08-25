<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'administrateurs',
        ],
        'etudiant' => [
            'driver' => 'session',
            'provider' => 'etudiants',
        ],
        'encadrant' => [
            'driver' => 'session',
            'provider' => 'encadrants',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
        'administrateurs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Administrateur::class,
        ],
        'etudiants' => [
            'driver' => 'eloquent',
            'model' => App\Models\Etudiant::class,
        ],
        'encadrants' => [
            'driver' => 'eloquent',
            'model' => App\Models\Encadrant::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
        // Vous pouvez ajouter des configurations spécifiques pour admin, etudiant, encadrant si nécessaire
    ],
];