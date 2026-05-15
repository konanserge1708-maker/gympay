<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
$page = (int) ($pager['page'] ?? 1);
$pages = (int) ($pager['pages'] ?? 1);

/** Status badge */
$bStatus = static function (?string $s) use ($h): string {
    $s = strtolower((string) ($s ?? ''));
    $cls = $s === 'active' ? 'text-gp-accent border-gp-accent/40' : 'text-gp-warn border-gp-warn/40';

    /** @phpstan-ignore-next-line */
    return '<span class="inline-flex rounded-full border px-2 py-1 text-[12px] ' . htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') . '">' . $h($s ?: '-') . '</span>';
};
?>

<section class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-[32px] font-bold">Membres</h2>
        <p class="text-[14px] text-gp-muted"><?= $h((string) ($pager['total'] ?? 0)); ?> fiche(s)</p>
    </div>
    <a href="<?= $h(Helper::url('/members/create')) ?>" class="inline-flex h-12 items-center rounded-[14px] bg-gp-accent px-5 text-sm font-semibold text-black shadow-gpBtn duration-200 ease-in-out hover:opacity-95 hover:-translate-y-px">Nouveau</a>
</section>

<form method="get" class="mb-6 flex flex-wrap gap-3">
    <input type="hidden" name="page" value="1">
    <input name="q" value="<?= $h(($searchQ ?? '') !== null ? (string) $searchQ : '') ?>" placeholder="Téléphone, nom..."
           class="h-[50px] flex-1 min-w-[220px] max-w-xl rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none shadow-[0_0_0_0_rgba(0,230,118,0.15)] focus:shadow-[0_0_0_4px_rgba(0,230,118,.15)] transition duration-200">
    <button type="submit" class="rounded-[14px] border border-gp-border bg-gp-card px-5 text-sm font-semibold hover:bg-white/5 duration-200">Chercher</button>
</form>

<div class="hidden md:block rounded-[20px] border border-gp-border bg-gp-card shadow-gpCard overflow-x-auto">
    <table class="w-full border-collapse text-left text-[14px]">
        <thead class="border-b border-gp-border bg-gp-surface/40 text-[12px] uppercase tracking-wide text-gp-muted">
        <tr>
            <th class="p-4">Photo</th>
            <th class="p-4">Nom</th>
            <th class="p-4">Tél.</th>
            <th class="p-4">Abonnement</th>
            <th class="p-4">Séances</th>
            <th class="p-4">Expiration</th>
            <th class="p-4">Statut</th>
            <th class="p-4 text-right">Actions</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gp-border">
        <?php foreach ($pager['items'] as $row): ?>
            <?php
            /** @phpstan-ignore-next-line */
            $photo = isset($row['photo']) ? (string) $row['photo'] : '';

            /** @phpstan-ignore-next-line */
            $thumb = '';

            /** @phpstan-ignore-next-line */
            if ($photo !== '') {

                /** @phpstan-ignore-next-line */
                $thumb = Helper::url($photo);
            }
            ?>
            <tr class="hover:bg-white/[0.02] transition duration-200">
                <td class="p-4"><?php if ($thumb !== ''): ?><img src="<?= $h($thumb) ?>" alt="" width="44" height="44" class="rounded-xl object-cover h-11 w-11 border border-gp-border"/><?php else: ?><span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gp-surface border border-gp-border text-[10px] text-gp-muted">—</span><?php endif ?></td>
                <td class="p-4 font-medium"><?= $h((string) ($row['full_name'] ?? '')) ?></td>
                <td class="p-4 text-gp-muted"><?= $h((string) ($row['phone'] ?? '')) ?></td>
                <td class="p-4"><?= $h((string) ($row['membership_type'] ?? '-')) ?></td>
                <td class="p-4"><?= $h((string) ($row['sessions_remaining'] ?? '0')) ?></td>
                <td class="p-4 text-gp-muted text-[13px]"><?= $h((string) ($row['expires_at'] ?? '—')) ?></td>
                <td class="p-4"><?php echo $bStatus(isset($row['status']) ? (string) $row['status'] : null); ?></td>
                <?php $id = (int) ($row['id'] ?? 0); ?>
                <td class="p-4 text-right">
                    <a class="mr-3 text-xs font-semibold text-gp-accent" href="<?= $h(Helper::url('/members/edit/' . $id)); ?>">Modifier</a>
                    <a class="mr-3 text-xs text-gp-muted underline" href="<?= $h(Helper::url('/members/card/' . $id)); ?>" target="_blank">Carte</a>
                    <form class="inline" method="post" action="<?= $h(Helper::url('/members/delete/' . $id)); ?>" onsubmit="return confirm('Supprimer ce membre ?');">
                        <input type="hidden" name="_csrf" value="<?= $h(($csrfToken ?? Helper::csrfToken())); ?>">
                        <button type="submit" class="text-xs text-gp-danger underline">Suppr.</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="space-y-4 md:hidden">
    <?php foreach ($pager['items'] as $row): ?>
        <?php $id = (int) ($row['id'] ?? 0);
        /** @phpstan-ignore-next-line */
        $photo = isset($row['photo']) ? (string) $row['photo'] : '';

        /** @phpstan-ignore-next-line */
        $thumb = ($photo !== '') ? Helper::url($photo) : '';
        ?>
        <article class="rounded-[20px] border border-gp-border bg-gp-card p-4 shadow-gpCard">
            <div class="flex gap-4">
                <?php if ($thumb !== ''): ?>
                    <img src="<?= $h($thumb); ?>" alt="" class="h-14 w-14 rounded-xl border border-gp-border object-cover"/>
                <?php else: ?>
                    <span class="h-14 w-14 rounded-xl bg-gp-surface border border-gp-border shrink-0"></span>
                <?php endif ?>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold truncate"><?= $h((string) ($row['full_name'] ?? '')) ?></p>
                    <p class="text-sm text-gp-muted"><?= $h((string) ($row['phone'] ?? '')) ?></p>
                    <p class="mt-2 text-[13px]"><?= $h((string) ($row['membership_type'] ?? '-')); ?> · séances <?= $h((string) ($row['sessions_remaining'] ?? '0')) ?></p>
                    <p class="text-[13px] text-gp-muted">Exp : <?= $h((string) ($row['expires_at'] ?? '—')) ?></p>
                    <?php echo $bStatus(isset($row['status']) ? (string) $row['status'] : null); ?>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-3 text-[13px]">
                <a class="font-semibold text-gp-accent" href="<?= $h(Helper::url('/members/edit/' . $id)); ?>">Modifier</a>
                <a class="text-gp-muted" href="<?= $h(Helper::url('/members/card/' . $id)); ?>" target="_blank">Carte</a>
                <form method="post" action="<?= $h(Helper::url('/members/delete/' . $id)); ?>" class="inline" onsubmit="return confirm('Supprimer ?');">
                    <input type="hidden" name="_csrf" value="<?= $h(($csrfToken ?? Helper::csrfToken())); ?>">
                    <button type="submit" class="text-gp-danger underline">Suppr.</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
    <nav class="mt-8 flex flex-wrap items-center gap-2 text-[14px]" aria-label="Pagination">
        <?php $qSuffix = (($searchQ ?? '') !== null && ($searchQ ?? '') !== '') ? '&q=' . urlencode((string) $searchQ) : ''; ?>
        <?php for ($i = 1; $i <= $pages; $i++) : ?>
            <a href="<?= $h(Helper::url('/members?page=' . $i . $qSuffix)); ?>" class="rounded-[12px] border px-3 py-2 <?= $i === $page ? 'border-gp-accent text-gp-accent bg-gp-surface/30' : 'border-gp-border hover:bg-white/5' ?>">
                <?= $i; ?>
            </a>
        <?php endfor ?>
    </nav>
<?php endif ?>
