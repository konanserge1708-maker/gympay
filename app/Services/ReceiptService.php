<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Helper;

final class ReceiptService
{
    /**
     * @param array<string, mixed> $sale
     * @param array<string, mixed>|null $member
     */
    public static function streamPdf(array $sale, ?array $member): void
    {
        $html = self::htmlTemplate($sale, $member ?? []);
        $root = dirname(__DIR__, 2);
        $options = new \Dompdf\Options();
        $options->setChroot($root);
        $options->set('isHtml5ParserEnabled', true);
        $options->setDefaultFont('Helvetica');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4');
        $dompdf->render();
        $filename = 'recu_sale_' . ((int) ($sale['id'] ?? 0)) . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $filename . '"');
        echo $dompdf->output();
    }

    /**
     * @param array<string, mixed> $sale
     * @param array<string, mixed> $member
     */
    private static function htmlTemplate(array $sale, array $member): string
    {
        $name = htmlspecialchars((string) ($member['full_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $pkg = htmlspecialchars((string) ($sale['package_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $amt = htmlspecialchars(number_format((float) ($sale['amount'] ?? 0), 0, ',', ' '), ENT_QUOTES, 'UTF-8');
        $method = htmlspecialchars((string) ($sale['payment_method'] ?? ''), ENT_QUOTES, 'UTF-8');
        $when = htmlspecialchars((string) ($sale['created_at'] ?? ''), ENT_QUOTES, 'UTF-8');
        $tid = (int) ($sale['id'] ?? 0);
        $cur = htmlspecialchars(Helper::currency(), ENT_QUOTES, 'UTF-8');
        ob_start(); ?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, Helvetica, sans-serif; background:#fff; color:#111; padding:48px;}
h1 { font-size:22px;}
.box { margin-top:24px; border:1px solid #eee; padding:16px;border-radius:8px;}
.small {color:#444;font-size:12px;margin-top:32px;}
</style></head>
<body>
<h1>GymPay — Reçu de vente #<?php echo $tid; ?></h1>
<div class="box">
<p><strong>Client :</strong> <?php echo $name; ?></p>
<p><strong>Offre :</strong> <?php echo $pkg; ?></p>
<p><strong>Montant :</strong> <?php echo $amt; ?> <?php echo $cur; ?></p>
<p><strong>Paiement :</strong> <?php echo $method; ?></p>
<p><strong>Date :</strong> <?php echo $when; ?></p>
</div>
<p class="small">Merci pour votre confiance.</p>
</body></html>
        <?php
        return (string) ob_get_clean();
    }
}
