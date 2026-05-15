<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Helper;

final class SettingsController extends Controller
{
    public function index(): void
    {
        $this->render('settings/index', [
            'title' => 'Paramètres',
            'api_secret_preview' => substr((string) Helper::config('api_secret', ''), 0, 6) . '…',
        ]);
    }
}
