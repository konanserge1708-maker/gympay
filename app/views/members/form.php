<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
$m = $member ?? [];
$isEdit = isset($m['id']);
$action = $isEdit
    ? Helper::url('/members/update/' . (int) $m['id'])
    : Helper::url('/members');
$exp = '';
if (!empty($m['expires_at']) && is_string($m['expires_at'])) {
    try {
        $exp = (new \DateTimeImmutable($m['expires_at']))->format('Y-m-d\TH:i');
    } catch (\Exception) {
        $exp = '';
    }
}
?>
<section class="max-w-3xl">
    <div class="mb-8">
        <h2 class="text-[32px] font-bold"><?= $isEdit ? 'Modifier le membre' : 'Nouveau membre'; ?></h2>
        <p class="text-[14px] text-gp-muted mt-1"><?= $isEdit ? '' : 'Ajout rapide accueil'; ?></p>
    </div>

    <form method="post" enctype="multipart/form-data" action="<?= $h($action); ?>" class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard space-y-5">
        <input type="hidden" name="_csrf" value="<?= $h($csrfToken ?? Helper::csrfToken()); ?>">

        <div>
            <label class="text-[14px] font-medium text-gp-muted block mb-2">Nom complet</label>
            <input name="full_name" required value="<?= $h($m['full_name'] ?? ''); ?>"
                   class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none focus:shadow-[0_0_0_4px_rgba(0,230,118,.15)] transition duration-200">
        </div>
        <div>
            <label class="text-[14px] font-medium text-gp-muted block mb-2">Téléphone</label>
            <input name="phone" required type="tel" value="<?= $h($m['phone'] ?? ''); ?>"
                   class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none focus:shadow-[0_0_0_4px_rgba(0,230,118,.15)] transition duration-200">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-[14px] font-medium text-gp-muted block mb-2">Type d’abonnement (étiquette)</label>
                <input name="membership_type" value="<?= $h($m['membership_type'] ?? '-'); ?>"
                       class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
            </div>
            <div>
                <label class="text-[14px] font-medium text-gp-muted block mb-2">Séances restantes</label>
                <input name="sessions_remaining" type="number" min="0" value="<?= $h(isset($m['sessions_remaining']) ? (string) $m['sessions_remaining'] : '0'); ?>"
                       class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-[14px] font-medium text-gp-muted block mb-2">Expiration</label>
                <input name="expires_at" type="datetime-local" value="<?= $h($exp); ?>"
                       class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
            </div>
            <div>
                <label class="text-[14px] font-medium text-gp-muted block mb-2">Statut</label>
                <select name="status" class="w-full h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
                    <?php foreach (['active' => 'Actif', 'expired' => 'Expiré'] as $k => $label): ?>
                        <option value="<?= $h($k); ?>" <?= ($m['status'] ?? 'active') === $k ? 'selected' : ''; ?>><?= $h($label); ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div>
            <label class="text-[14px] font-medium text-gp-muted block mb-2">Photo (JPG/PNG/WebP, max 2 Mo)</label>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-[12px] border border-dashed border-gp-border bg-gp-surface/50 px-4 py-8 text-[14px] text-gp-muted cursor-pointer hover:border-gp-accent/60 transition duration-200">
            <?php if ($isEdit && !empty($m['photo'])): ?>
                <p class="text-[13px] text-gp-muted mt-2"><a href="<?= $h(Helper::url((string) $m['photo'])); ?>" class="underline text-gp-accent" target="_blank">Voir la photo actuelle</a></p>
            <?php endif ?>
        </div>

        <div class="flex flex-wrap gap-3 pt-4">
            <button type="submit" class="h-12 px-8 rounded-[14px] bg-gp-accent font-semibold text-black shadow-gpBtn duration-200 hover:opacity-95 hover:-translate-y-px">Enregistrer</button>
            <a href="<?= $h(Helper::url('/members')); ?>" class="h-12 inline-flex items-center px-8 rounded-[14px] border border-gp-border bg-gp-surface font-medium duration-200 hover:bg-white/5">Annuler</a>
        </div>
        <?php if ($isEdit && isset($m['qr_code'])): ?>
            <p class="text-[12px] text-gp-muted mt-6">QR : <span class="text-gp-text font-medium"><?= $h((string) $m['qr_code']); ?></span></p>
        <?php endif ?>
    </form>
</section>
