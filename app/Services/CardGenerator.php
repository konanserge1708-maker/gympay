<?php

declare(strict_types=1);

namespace App\Services;

/** Génération carte membre (PDF) */
final class CardGenerator
{
    /** @return array{club:string,accent:string,dark:string} */
    private static function brand(): array
    {
        $envClub = getenv('GYMPAY_CLUB_NAME');

        return [
            'club' => is_string($envClub) && $envClub !== '' ? $envClub : 'Fitness Club',
            'accent' => '#00E676',
            'dark' => '#121821',
        ];
    }

    /**
     * @param array<string,mixed> $member
     */
    public static function memberCardHtml(array $member): string
    {
        $brand = self::brand();
        $club = htmlspecialchars($brand['club'], ENT_QUOTES, 'UTF-8');
        $accent = htmlspecialchars($brand['accent'], ENT_QUOTES, 'UTF-8');
        $dark = htmlspecialchars($brand['dark'], ENT_QUOTES, 'UTF-8');

        $qrVal = is_string($member['qr_code'] ?? null) ? (string) $member['qr_code'] : '';
        $photoHtml = self::photoMarkup($member);
        $qr = QrService::dataUri($qrVal);
        $name = htmlspecialchars((string) ($member['full_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $tid = htmlspecialchars((string) ($member['id'] ?? ''), ENT_QUOTES, 'UTF-8');
        $sub = htmlspecialchars((string) ($member['membership_type'] ?? '-'), ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<style>
  body { margin: 0; font-family: DejaVu Sans, Helvetica, sans-serif; background: {$dark}; color: #fff; padding:24px;}
  .card{
    width: 360px; border-radius: 20px; padding:24px;
    background: linear-gradient(135deg,#1A2330,#121821); box-shadow:0 10px 30px rgba(0,0,0,0.35);
    border:1px solid #2A3441;
  }
  .badge{ font-size:10px;color:#AAB2BF; letter-spacing:.1em;text-transform:uppercase;}
  h1{font-size:20px;margin:8px 0 4px;color: {$accent};}
  .row{display:flex;justify-content:space-between;gap:16px;align-items:center;margin-top:16px;}
  .muted{color:#AAB2BF;font-size:12px;margin-top:4px;}
</style></head>
<body><div class="card">
<p class="badge">{$club}</p>
<h1>{$name}</h1>
<p class="muted">ID membre #{$tid}</p>
<p style="margin:8px 0 4px;"><strong>Type :</strong> {$sub}</p>
<div class="row">
{$photoHtml}
<img src="{$qr}" width="112" height="112" alt="QR" />
</div>
</div></body></html>
HTML;
    }

    /** @param array<string,mixed> $member */
    private static function photoMarkup(array $member): string
    {
        $photoPath = isset($member['photo']) ? (string) $member['photo'] : '';

        $placeholder = '<div style="width:92px;height:92px;border-radius:12px;background:#1A2330"></div>';

        if ($photoPath === '') {
            return $placeholder;
        }

        $root = dirname(__DIR__, 2);
        $disk = $root . '/public/' . ltrim(str_replace('\\', '/', $photoPath), '/');

        if (is_file($disk)) {
            $mime = strtolower((string) pathinfo($disk, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';
            $raw = file_get_contents($disk);
            if ($raw !== false) {
                $dataUri = 'data:' . $mime . ';base64,' . base64_encode($raw);

                return '<img src="' . htmlspecialchars($dataUri, ENT_QUOTES, 'UTF-8') . '" alt="" width="92" height="92" style="border-radius:12px"/>';
            }
        }

        if (preg_match('#^https?://#', $photoPath)) {
            return '<img src="' . htmlspecialchars($photoPath, ENT_QUOTES, 'UTF-8') . '" alt="" width="92" height="92" style="border-radius:12px"/>';
        }

        return $placeholder;
    }

    /** @param array<string,mixed> $member */
    public static function streamPdf(array $member): void
    {
        $html = self::memberCardHtml($member);
        $root = dirname(__DIR__, 2);
        $options = new \Dompdf\Options();
        $options->setChroot($root);
        $options->setDefaultFont('Helvetica');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper([0.0, 0.0, 280.0, 420.0], 'portrait');
        $dompdf->render();
        $mid = isset($member['id']) ? (int) $member['id'] : 0;
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="carte_membre_' . $mid . '.pdf"');
        echo $dompdf->output();
    }
}
