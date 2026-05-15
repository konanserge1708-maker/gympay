<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\SaleService;

final class SaleApiController extends Controller
{
    public function store(): void
    {
        $body = Request::body();
        if (!is_array($body)) {
            $this->json(['error' => 'invalid_json'], 400);
        }

        /** @var array<string,mixed> $body */
        $memberId = isset($body['member_id']) ? (int) $body['member_id'] : 0;
        $packageId = isset($body['package_id']) ? (int) $body['package_id'] : 0;
        $payment = isset($body['payment_method']) ? (string) $body['payment_method'] : 'cash';

        if ($memberId < 1 || $packageId < 1) {
            $this->json(['error' => 'member_id_et_package_id_requis'], 422);
        }

        try {
            $res = SaleService::complete($memberId, $packageId, $payment);
            $this->json(['ok' => true, 'sale_id' => $res['sale_id']]);
        } catch (\Throwable $e) {
            $this->json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
