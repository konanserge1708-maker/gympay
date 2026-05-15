<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Checkin;
use App\Models\Member;

final class CheckinService
{
    /**
     * @return array{ok:bool,message:string,member?:array<string,mixed>}
     */
    public static function process(string $qrPayload): array
    {
        $qr = trim($qrPayload);
        if ($qr === '') {
            return ['ok' => false, 'message' => 'QR invalide.'];
        }

        $m = Member::findByQr($qr);
        if ($m === null && $qr !== '') {
            $guess = Member::search($qr, 2);
            if (\count($guess) === 1) {
                $m = $guess[0];
            }
        }
        if ($m === null) {
            return ['ok' => false, 'message' => 'Membre introuvable.'];
        }

        $expires = isset($m['expires_at']) && is_string($m['expires_at']) ? $m['expires_at'] : null;
        $sessions = (int) ($m['sessions_remaining'] ?? 0);

        $expiredDate = false;
        if ($expires !== null && $expires !== '') {
            try {
                $expiredDate = new \DateTimeImmutable() > new \DateTimeImmutable($expires);
            } catch (\Exception) {
                $expiredDate = false;
            }
        }

        $unlimited = $sessions >= 9990;

        if (!$unlimited && $sessions <= 0) {
            return ['ok' => false, 'message' => '❌ Plus de séances disponibles.', 'member' => $m];
        }

        if ($expiredDate) {
            return ['ok' => false, 'message' => '❌ Abonnement expiré.', 'member' => $m];
        }

        if (!$unlimited) {
            Member::decrementSession((int) $m['id']);
        }

        Checkin::log((int) $m['id']);

        $m2 = Member::find((int) $m['id']) ?? $m;

        return ['ok' => true, 'message' => '✅ Accès autorisé', 'member' => $m2];
    }
}
