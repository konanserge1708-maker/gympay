<?php

declare(strict_types=1);

/**
 * Racine HTTP (pour les liens Helper::url) : déduit de SCRIPT_NAME.
 * WAMP : si DocumentRoot = dossier projet (avec index.php à la racine), URL type http://localhost/gympay/
 * Si vous ne gardez que public/ en racine, l’URL contiendra .../public/ et base_path s’adapte.
 */
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$basePath = str_replace('\\', '/', dirname($scriptName));
$basePath = rtrim($basePath === '/' ? '' : $basePath, '/');

return [
    'name' => 'GymPay',
    'timezone' => 'Europe/Paris',
    'base_path' => $basePath ?: '',
    'debug' => true,
    /** Clé optionnelle pour appels API (scanner / intégrations) */
    'api_secret' => getenv('GYMPAY_API_SECRET') !== false && getenv('GYMPAY_API_SECRET') !== ''
        ? getenv('GYMPAY_API_SECRET')
        : 'dev-change-me-in-production',
    /** Affichage montants (Franc CFA) */
    'currency' => 'FCFA',
];
