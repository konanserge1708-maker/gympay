<?php

declare(strict_types=1);

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

final class QrService
{
    /** @internal chemin projet */
    public static function uploadsDir(): string
    {
        $dir = dirname(__DIR__, 2) . '/public/uploads/qrcodes';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    public static function pathForMember(int $memberId, string $qrPayload): string
    {
        $path = self::uploadsDir() . '/member_' . $memberId . '.png';
        $png = Builder::create()
            ->writer(new PngWriter())
            ->data($qrPayload)
            ->size(320)
            ->margin(16)
            ->build()
            ->getString();
        file_put_contents($path, $png);
        return 'uploads/qrcodes/member_' . $memberId . '.png';
    }

    /** Data URI pour embeddings HTML/PDF sans fichier */
    public static function dataUri(string $payload): string
    {
        $png = Builder::create()
            ->writer(new PngWriter())
            ->data($payload)
            ->size(240)
            ->margin(8)
            ->build()
            ->getString();
        return 'data:image/png;base64,' . base64_encode($png);
    }
}
