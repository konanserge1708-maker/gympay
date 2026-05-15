<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CheckinService;

final class CheckinApiController extends Controller
{
    public function store(): void
    {
        $body = Request::body();
        $code = '';
        if (is_array($body) && isset($body['code'])) {
            $code = (string) $body['code'];
        }
        if ($code === '' && isset($_POST['code'])) {
            $code = (string) $_POST['code'];
        }

        $result = CheckinService::process($code);
        $this->json($result, $result['ok'] ? 200 : 422);
    }
}
