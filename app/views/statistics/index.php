<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
?>

<section class="mb-8">
    <h2 class="text-[32px] font-bold"><?= $h($title ?? 'Statistiques'); ?></h2>
    <p class="text-[14px] text-gp-muted mt-1">Synthèses par pack et chiffres du mois</p>
</section>

<div class="mb-8 grid gap-6 sm:grid-cols-2">
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard">
        <p class="text-xs uppercase text-gp-muted">Revenus du mois courant</p>
        <p class="mt-2 text-[32px] font-bold text-gp-accent"><?= $h(number_format((float) ($monthly ?? 0), 0, ',', ' ')); ?> <?= $h(Helper::currency()) ?></p>
    </article>
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard">
        <p class="text-xs uppercase text-gp-muted">Membres actifs (liste)</p>
        <p class="mt-2 text-[32px] font-bold text-gp-blue"><?= $h((string) (int) ($active_members ?? 0)); ?></p>
    </article>
</div>

<div class="rounded-[20px] border border-gp-border bg-gp-card shadow-gpCard overflow-x-auto">
    <table class="w-full border-collapse text-left text-[14px]">
        <thead class="border-b border-gp-border bg-gp-surface/40 text-[12px] uppercase text-gp-muted">
        <tr>
            <th class="p-4">Offre</th>
            <th class="p-4 text-right">Ventes</th>
            <th class="p-4 text-right">Total <?= $h(Helper::currency()) ?></th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gp-border">
        <?php foreach (($by_package ?? []) as $row): ?>
            <tr class="hover:bg-white/[0.02] duration-200">
                <td class="p-4 font-medium"><?= $h((string) ($row['name'] ?? '')); ?></td>
                <td class="p-4 text-right text-gp-muted"><?= $h((string) ($row['cnt'] ?? '0')); ?></td>
                <td class="p-4 text-right font-semibold text-gp-accent"><?= $h(number_format((float) ($row['total'] ?? 0), 0, ',', ' ')); ?> <?= $h(Helper::currency()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
