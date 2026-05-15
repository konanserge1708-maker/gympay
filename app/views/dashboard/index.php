<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
?>
<section class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-[32px] font-bold"><?= $h($title ?? 'Dashboard') ?></h2>
        <p class="text-sm text-gp-muted mt-1">Synthèse accueil — actions rapides</p>
    </div>
    <a href="<?= $h(Helper::url('/sales/create')) ?>" class="inline-flex h-12 items-center justify-center rounded-[14px] bg-gp-accent px-6 text-sm font-semibold text-black shadow-gpBtn duration-200 ease-in-out hover:opacity-95 hover:-translate-y-px">
        Nouvelle vente
    </a>
</section>

<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-5">
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard duration-200 ease-in-out hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wide text-gp-muted">Ventes du jour</p>
        <p class="mt-3 text-[32px] font-bold text-gp-accent"><?= $h(number_format((float) ($stats['sales_today'] ?? 0), 0, ',', ' ')); ?> <?= $h(Helper::currency()) ?></p>
        <p class="mt-1 text-[12px] text-gp-muted">Encaissement aujourd’hui</p>
    </article>
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard duration-200 ease-in-out hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wide text-gp-muted">Membres actifs</p>
        <p class="mt-3 text-[32px] font-bold text-gp-accent"><?= $h((string) (int) ($stats['members_active'] ?? 0)); ?></p>
        <p class="mt-1 text-[12px] text-gp-muted">Abonnements suivis comme actifs</p>
    </article>
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard duration-200 ease-in-out hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wide text-gp-muted">À surveiller</p>
        <p class="mt-3 text-[32px] font-bold text-gp-warn"><?= $h((string) (int) ($stats['expired'] ?? 0)); ?></p>
        <p class="mt-1 text-[12px] text-gp-muted">Sans séances ou date passée</p>
    </article>
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard duration-200 ease-in-out hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wide text-gp-muted">Revenus du mois</p>
        <p class="mt-3 text-[32px] font-bold text-gp-accent"><?= $h(number_format((float) ($stats['monthly_revenue'] ?? 0), 0, ',', ' ')); ?> <?= $h(Helper::currency()) ?></p>
        <p class="mt-1 text-[12px] text-gp-muted">Toutes ventes incluses</p>
    </article>
    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard duration-200 ease-in-out hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wide text-gp-muted">Check-ins aujourd’hui</p>
        <p class="mt-3 text-[32px] font-bold text-gp-blue"><?= $h((string) (int) ($stats['checkins_today'] ?? 0)); ?></p>
        <p class="mt-1 text-[12px] text-gp-muted">Passes ce jour</p>
    </article>
</div>

<div class="mt-10 grid gap-8 lg:grid-cols-2">
    <div class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard">
        <div class="mb-6 flex justify-between gap-4">
            <div>
                <h3 class="text-[24px] font-semibold">Dernières ventes</h3>
                <p class="text-sm text-gp-muted mt-1">Historique synthétique</p>
            </div>
            <a href="<?= $h(Helper::url('/sales/create')) ?>" class="text-xs font-semibold text-gp-accent">Workflow</a>
        </div>
        <div class="space-y-3">
            <?php foreach ($recent_sales as $s): ?>
                <div class="flex items-center justify-between rounded-[14px] border border-gp-border bg-gp-surface/40 px-4 py-3 text-sm">
                    <div>
                        <p class="font-medium"><?= $h((string) ($s['member_name'] ?? '-')) ?></p>
                        <p class="text-[12px] text-gp-muted"><?= $h((string) ($s['created_at'] ?? '')) ?> · <?= $h((string) ($s['payment_method'] ?? '-')) ?></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gp-accent"><?= $h(number_format((float) ($s['amount'] ?? 0), 0, ',', ' ')) ?> <?= $h(Helper::currency()) ?></p>
                        <?php $sid = (int) ($s['id'] ?? 0); ?>
                        <?php if ($sid > 0): ?>
                            <a class="block text-[12px] text-gp-muted underline hover:text-white" href="<?= $h(Helper::url('/sales/receipt/' . $sid)); ?>">Reçu PDF</a>
                        <?php endif ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard">
        <div class="mb-6">
            <h3 class="text-[24px] font-semibold">Check-ins récents</h3>
            <p class="text-sm text-gp-muted mt-1">Passes scannées</p>
        </div>
        <div class="space-y-3">
            <?php foreach ($recent_checkins as $c): ?>
                <div class="rounded-[14px] border border-gp-border bg-gp-surface/40 px-4 py-3 text-sm flex justify-between">
                    <span class="font-medium"><?= $h((string) ($c['full_name'] ?? '-')) ?></span>
                    <span class="text-[12px] text-gp-muted"><?= $h((string) ($c['checked_at'] ?? '')) ?></span>
                </div>
            <?php endforeach; ?>
            <a href="<?= $h(Helper::url('/checkin/scanner')); ?>" class="mt-6 inline-flex justify-center rounded-[14px] border border-gp-border px-4 py-3 text-sm font-medium text-white w-full duration-200 ease-in-out hover:bg-white/5">
                Scanner QR
            </a>
        </div>
    </div>
</div>
