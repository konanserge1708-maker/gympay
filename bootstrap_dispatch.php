<?php

declare(strict_types=1);

/**
 * Point d’entrée unique : charge l’application (sans framework).
 * Utilisé par index.php à la racine et par public/index.php pour compatibilité.
 */
if (!defined('GYMPAY_ROOT')) {
    define('GYMPAY_ROOT', __DIR__);
}

require GYMPAY_ROOT . '/vendor/autoload.php';
require GYMPAY_ROOT . '/app/bootstrap.php';

use App\Core\Router;

$router = new Router();
require GYMPAY_ROOT . '/routes.php';

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
