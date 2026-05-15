<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Member;
use App\Models\Package;
use App\Models\Sale;

final class SaleService
{
    /**
     * @return array{sale_id:int}
     */
    public static function complete(int $memberId, int $packageId, string $paymentMethod): array
    {
        $pkg = Package::find($packageId);
        if ($pkg === null) {
            throw new \InvalidArgumentException('Offre introuvable.');
        }

        if (!empty((int) ($pkg['subscriber_only'] ?? 0))) {
            $mbr = Member::find($memberId);
            if ($mbr === null || !Member::qualifiesForSubscriberPricing($mbr)) {
                throw new \InvalidArgumentException(
                    'Ce pack à tarif abonné est réservé aux membres sous abonnement actif et hors séance hors abonnement.'
                );
            }
        }

        $amount = (string) $pkg['price'];
        $label = (string) $pkg['name'];
        $sessions = (int) $pkg['sessions_count'];
        $days = (int) $pkg['duration_days'];

        $pdo = \App\Core\Database::pdo();
        $pdo->beginTransaction();
        try {
            $saleId = Sale::create($memberId, $packageId, $amount, $paymentMethod);
            Member::applyPackage($memberId, $label, $sessions, $days);
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        $m = Member::find($memberId);
        if ($m !== null && isset($m['qr_code']) && is_string($m['qr_code'])) {
            QrService::pathForMember($memberId, $m['qr_code']);
        }

        return ['sale_id' => $saleId];
    }
}
