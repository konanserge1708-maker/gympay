<?php

declare(strict_types=1);

$config = require __DIR__ . '/config/app.php';

use App\Core\Database;
use App\Helpers\Helper;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set($config['timezone'] ?? 'Europe/Paris');

Database::init(require __DIR__ . '/config/database.php');
Helper::setAppConfig($config);
