<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
?>

<section class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-[32px] font-bold">Offres & abonnements</h2>
        <p class="text-[14px] text-gp-muted">Tarifs et nombre de séances</p>
    </div>
    <a href="<?= $h(Helper::url('/packages/create')) ?>" class="h-12 px-6 inline-flex items-center rounded-[14px] bg-gp-accent font-semibold text-black shadow-gpBtn duration-200 hover:opacity-95">Nouvelle offre</a>
</section>

<div class="rounded-[20px] border border-gp-border bg-gp-card shadow-gpCard overflow-x-auto">
    <table class="w-full border-collapse text-[14px] text-left">
        <thead class="border-b border-gp-border bg-gp-surface/40 text-[12px] uppercase text-gp-muted">
        <tr>
            <th class="p-4">Nom</th>
            <th class="p-4">Prix</th>
            <th class="p-4">Séances</th>
            <th class="p-4">Durée (j)</th>
            <th class="p-4">Cible</th>
            <th class="p-4 text-right">Actions</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gp-border">
        <?php foreach ($packages as $pk): ?>
            <tr class="hover:bg-white/[0.02]">
                <td class="p-4 font-medium"><?= $h((string) ($pk['name'] ?? '')) ?></td>
                <td class="p-4 text-gp-accent font-semibold"><?= $h(number_format((float) ($pk['price'] ?? 0), 0, ',', ' ')) ?> <?= $h(Helper::currency()) ?></td>
                <td class="p-4"><?= $h((string) ($pk['sessions_count'] ?? '0')) ?></td>
                <td class="p-4 text-gp-muted"><?= $h((string) ($pk['duration_days'] ?? '0')) ?></td>
                <td class="p-4 text-[13px]">
                    <?php if (!empty((int) ($pk['subscriber_only'] ?? 0))): ?>
                        <span class="rounded-full border border-gp-accent/40 bg-gp-accent/10 px-2 py-1 font-medium text-gp-accent">Tarif abonné</span>
                    <?php else: ?>
                        <span class="text-gp-muted">Tous</span>
                    <?php endif; ?>
                </td>
                <?php $pid = (int) ($pk['id'] ?? 0); ?>
                <td class="p-4 text-right">
                    <a class="text-gp-accent text-[13px] font-semibold mr-3" href="<?= $h(Helper::url('/packages/edit/' . $pid)); ?>">Modifier</a>
                    <form class="inline" method="post" action="<?= $h(Helper::url('/packages/delete/' . $pid)); ?>" onsubmit="return confirm('Supprimer cette offre ?');">
                        <input type="hidden" name="_csrf" value="<?= $h(($csrfToken ?? Helper::csrfToken())); ?>">
                        <button type="submit" class="text-gp-danger text-[13px] underline">Suppr.</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
