<?php

declare(strict_types=1);

use App\Helpers\Helper;

$p = $pkg ?? [];
$h = fn (?string $s): string => Helper::e($s);
$editing = isset($p['id']);
$url = $editing ? Helper::url('/packages/update/' . (int) $p['id']) : Helper::url('/packages');
?>

<section class="max-w-xl">
    <h2 class="text-[32px] font-bold mb-6"><?= $editing ? 'Modifier l’offre' : 'Nouvelle offre'; ?></h2>
    <form method="post" action="<?= $h($url); ?>" class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard space-y-4">
        <input type="hidden" name="_csrf" value="<?= $h($csrfToken ?? Helper::csrfToken()); ?>">
        <div>
            <label class="block text-[14px] font-medium text-gp-muted mb-2">Nom</label>
            <input name="name" required value="<?= $h($p['name'] ?? '') ?>"
                   class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
        </div>
        <div>
            <label class="block text-[14px] font-medium text-gp-muted mb-2">Prix (<?= $h(Helper::currency()) ?>)</label>
            <input name="price" type="number" step="0.01" required value="<?= $h(isset($p['price']) ? (string) $p['price'] : '') ?>"
                   class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[14px] font-medium text-gp-muted mb-2">Nombre de séances</label>
                <input name="sessions_count" type="number" min="0" required value="<?= $h((string) ($p['sessions_count'] ?? '1')) ?>"
                       class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
                <p class="text-[12px] text-gp-muted mt-1">9999 = illimité (abonnements)</p>
            </div>
            <div>
                <label class="block text-[14px] font-medium text-gp-muted mb-2">Durée (jours)</label>
                <input name="duration_days" type="number" min="1" required value="<?= $h((string) ($p['duration_days'] ?? '30')) ?>"
                       class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[14px] font-medium text-gp-muted mb-2">Ordre d’affichage</label>
                <input name="sort_order" type="number" required value="<?= $h((string) ($p['sort_order'] ?? '0')); ?>"
                       class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
                <p class="text-[12px] text-gp-muted mt-1">Plus petit = affiché en premier parmi même groupe</p>
            </div>
            <label class="flex items-end gap-3 pb-3 cursor-pointer">
                <input type="checkbox" name="subscriber_only" value="1" <?= !empty((int) ($p['subscriber_only'] ?? 0)) ? 'checked' : '' ?>
                       class="h-5 w-5 shrink-0 rounded border-gp-border bg-gp-surface text-gp-accent focus:ring-gp-accent/40">
                <span class="text-[14px] leading-snug">Réservé aux membres <strong>sous abonnement actif</strong> — pas après une « séance sans abonnement » seule.</span>
            </label>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit" class="h-12 px-8 rounded-[14px] bg-gp-accent font-semibold text-black shadow-gpBtn duration-200 hover:opacity-95">Enregistrer</button>
            <a href="<?= $h(Helper::url('/packages')); ?>" class="h-12 inline-flex items-center px-8 rounded-[14px] border border-gp-border font-medium hover:bg-white/5">Retour</a>
        </div>
    </form>
</section>
