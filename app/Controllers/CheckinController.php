<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class CheckinController extends Controller
{
    public function scanner(): void
    {
        $this->render('checkin/scanner', ['title' => 'Scanner QR'], null);
    }

    public function verify(): void
    {
        $raw = \App\Core\Request::body();
        $code = is_array($raw) && isset($raw['code']) ? (string) $raw['code'] : (string) \App\Helpers\Helper::input('code', '');

        $result = \App\Services\CheckinService::process($code);
        $this->json($result, $result['ok'] ? 200 : 422);
    }
}
