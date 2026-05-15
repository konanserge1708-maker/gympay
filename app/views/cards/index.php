<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
$page = (int) ($pager['page'] ?? 1);
$pages = (int) ($pager['pages'] ?? 1);
?>

<section class="mb-8">
    <h2 class="text-[32px] font-bold">Cartes membres</h2>
    <p class="text-[14px] text-gp-muted"><?= $h((string) ($pager['total'] ?? 0)); ?> carte(s)</p>
</section>

<form method="get" class="mb-6 flex gap-3 flex-wrap items-center">
    <input type="hidden" name="page" value="1">
    <input name="q" value="<?= $h((string) ($searchQ ?? '')); ?>" placeholder="Rechercher…"
           class="h-[50px] flex-1 min-w-[220px] max-w-md rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none duration-200">
    <button type="submit" class="h-[50px] rounded-[14px] border border-gp-border px-6 text-sm font-semibold hover:bg-white/5">Filtrer</button>
</form>

<ul class="space-y-3">
    <?php foreach ($pager['items'] ?? [] as $row): ?>
        <?php $id = (int) ($row['id'] ?? 0); ?>
        <li class="flex flex-wrap items-center justify-between gap-4 rounded-[20px] border border-gp-border bg-gp-card px-6 py-4 shadow-gpCard duration-200 hover:-translate-y-0.5">
            <div>
                <p class="font-semibold text-[14px]"><?= $h((string) ($row['full_name'] ?? '')); ?></p>
                <p class="text-[12px] text-gp-muted"><?= $h((string) ($row['qr_code'] ?? '')); ?></p>
            </div>
            <div class="flex gap-4">
                <?php $cardUrl = Helper::url('/members/card/' . $id); ?>
                <a target="_blank" href="<?= $h($cardUrl); ?>" class="inline-flex h-12 items-center rounded-[14px] bg-gp-accent px-5 text-[13px] font-semibold text-black shadow-gpBtn hover:opacity-95">PDF</a>
                <a href="<?= $h(Helper::url('/members/edit/' . $id)); ?>" class="inline-flex h-12 items-center rounded-[14px] border border-gp-border px-5 text-[13px] font-medium hover:bg-white/5">Fiche membre</a>
            </div>
        </li>
    <?php endforeach; ?>
</ul>

<?php if ($pages > 1): ?>
    <nav class="mt-10 flex flex-wrap gap-2" aria-label="Pagination">
        <?php $qTail = (($searchQ ?? '') !== '') ? '&q=' . urlencode((string) $searchQ) : ''; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="<?= $h(Helper::url('/cards?page=' . $i . $qTail)); ?>"
               class="rounded-[12px] border px-3 py-2 text-[14px] <?= $i === $page ? 'border-gp-accent text-gp-accent bg-gp-surface/40' : 'border-gp-border hover:bg-white/5' ?>">
                <?= $i; ?>
            </a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
