<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
$urlSearch = Helper::url('/sales/search-members');
$urlFinalize = Helper::url('/sales/finalize');
$csrfVal = htmlspecialchars($csrfToken ?? Helper::csrfToken(), ENT_QUOTES, 'UTF-8');
?>

<section class="max-w-4xl mx-auto">
    <h2 class="text-[32px] font-bold mb-2">Nouvelle vente</h2>
    <p class="text-[14px] text-gp-muted mb-10">Workflow en quelques écrans (&lt; 30 s après habitude)</p>

    <nav class="mb-10 grid grid-cols-4 gap-2 text-[12px] sm:text-[14px]" aria-label="Étapes">
        <?php $steps = [['1','Client'],['2','Offre'],['3','Paiement'],['4','Reçu']]; ?>
        <?php foreach ($steps as [$n,$lab]): ?>
            <div data-step-indicator="<?= $h($n); ?>" class="rounded-[14px] border px-3 py-3 text-center border-gp-border bg-gp-surface/30 text-gp-muted font-medium <?= $n==='1'?'!border-gp-accent !text-gp-accent shadow-gpBtn':'' ?>">
                <?= $h($lab); ?>
            </div>
        <?php endforeach; ?>
    </nav>

    <div class="rounded-[20px] border border-gp-border bg-gp-card shadow-gpCard p-6 space-y-6">

        <!-- Étape 1 -->
        <div data-step-panel="1" class="sale-step space-y-4">
            <h3 class="text-[24px] font-semibold">Choisir le client</h3>
            <div class="flex gap-3 flex-wrap">
                <input type="search" id="sale-q" placeholder="Téléphone ou nom…"
                       class="flex-1 min-w-[240px] h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none transition duration-200">
                <button type="button" id="sale-search-btn" class="h-[50px] px-8 rounded-[14px] bg-gp-accent font-semibold text-black shadow-gpBtn">Chercher</button>
            </div>
            <ul id="sale-results" class="space-y-2 max-h-64 overflow-y-auto"></ul>
            <p id="sale-selected-summary" class="text-sm text-gp-accent font-semibold hidden">Client sélectionné — passer à l’étape suivante</p>
        </div>

        <!-- Étape 2 -->
        <div data-step-panel="2" class="sale-step hidden space-y-4">
            <h3 class="text-[24px] font-semibold">Choisir l’offre</h3>
            <p class="text-[13px] text-gp-muted leading-relaxed">
                Les carnets à prix bas (1 000 <?= $h(Helper::currency()); ?>…) sont pour les membres <strong>en abonnement</strong> avec date d’accès valide.
                Les clients <strong>hors abonnement</strong> paient <strong>2 000 <?= $h(Helper::currency()); ?></strong> la séance (offre dédiée), ou souscrivent un abonnement d’abord.
            </p>
            <div class="grid sm:grid-cols-2 gap-3">
                <?php foreach ($packages as $p): ?>
                    <label class="cursor-pointer rounded-[14px] border border-gp-border bg-gp-surface/40 p-4 hover:border-gp-accent/60 transition duration-200 has-[:checked]:border-gp-accent">
                        <input type="radio" name="package_pick" value="<?= $h((string) ($p['id'] ?? '')); ?>" class="sr-only pkg-radio"/>
                        <p class="font-semibold flex flex-wrap items-center gap-2">
                            <?= $h((string) ($p['name'] ?? '')); ?>
                            <?php if (!empty((int) ($p['subscriber_only'] ?? 0))): ?>
                                <span class="rounded border border-gp-accent/40 bg-gp-accent/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-gp-accent">Abonnés</span>
                            <?php endif; ?>
                        </p>
                        <p class="text-[13px] text-gp-muted"><?= $h((string) ($p['sessions_count'] ?? '0')); ?> séances · <?= $h((string) ($p['duration_days'] ?? '0')); ?> j · <?= $h(number_format((float) ($p['price'] ?? 0), 0, ',', ' ')); ?> <?= $h(Helper::currency()) ?></p>
                    </label>
                <?php endforeach; ?>
            </div>
            <p id="pkg-hint" class="text-[12px] text-gp-warn hidden">Choisissez une offre.</p>
        </div>

        <!-- Étape 3 -->
        <div data-step-panel="3" class="sale-step hidden space-y-4">
            <h3 class="text-[24px] font-semibold">Paiement</h3>
            <select id="sale-payment" name="payment_method" form="sale-final-form"
                    class="w-full max-w-xs h-[50px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-white focus:border-gp-accent outline-none">
                <option value="cash">Espèces</option>
                <option value="card">Carte</option>
                <option value="transfer">Virement</option>
            </select>
        </div>

        <!-- Étape 4 -->
        <div data-step-panel="4" class="sale-step hidden space-y-6 text-center py-10">
            <p class="text-[24px] font-semibold text-gp-accent">Valider et générer le reçu</p>
            <form id="sale-final-form" method="post" action="<?= htmlspecialchars($urlFinalize, ENT_QUOTES, 'UTF-8'); ?>" class="space-y-4">
                <input type="hidden" name="_csrf" value="<?= $csrfVal; ?>">
                <input type="hidden" name="member_id" id="sale-member-id" value="">
                <input type="hidden" name="package_id" id="sale-package-id" value="">
                <button type="submit" class="h-[48px] px-16 rounded-[14px] bg-gp-accent font-semibold text-black shadow-gpBtn hover:opacity-95 duration-200">Finaliser la vente</button>
            </form>
        </div>

        <div class="flex justify-between pt-8 border-t border-gp-border">
            <button type="button" id="sale-prev" class="rounded-[14px] border border-gp-border px-6 py-3 text-[14px] font-medium hover:bg-white/5 duration-200">Précédent</button>
            <button type="button" id="sale-next" class="rounded-[14px] bg-gp-accent px-10 py-3 text-[14px] font-semibold text-black shadow-gpBtn duration-200">Suivant</button>
        </div>
    </div>
</section>

<p class="mt-12 max-w-4xl mx-auto text-[18px] font-medium text-gp-muted">Dernières ventes</p>
<div class="mt-4 max-w-4xl mx-auto space-y-2">
    <?php foreach ($recent_sales as $rs): ?>
        <div class="flex justify-between rounded-[14px] border border-gp-border bg-gp-card px-4 py-3 text-[14px]">
            <span><?= $h((string) ($rs['member_name'] ?? '')); ?> · <?= $h((string) ($rs['package_name'] ?? '')); ?></span>
            <?php $rid = (int) ($rs['id'] ?? 0); ?>
            <span><?= $h(number_format((float) ($rs['amount'] ?? 0), 0, ',', ' ')); ?> <?= $h(Helper::currency()) ?>
                <?php if ($rid > 0): ?>
                    · <a class="underline text-gp-accent" href="<?= $h(Helper::url('/sales/receipt/'.$rid)); ?>">PDF</a>
                <?php endif ?></span>
        </div>
    <?php endforeach; ?>
</div>

<script>
(function () {
    const searchUrlBase = <?= json_encode($urlSearch, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const TOTAL = 4;
    let step = 1;
    let memberId = null;
    const $panels = Array.from(document.querySelectorAll('[data-step-panel]'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));
    function show(s) {
        step = Math.min(TOTAL, Math.max(1, s));
        $panels.forEach(p => {
            const n = Number(p.dataset.stepPanel);
            p.classList.toggle('hidden', n !== step);
        });
        indicators.forEach(ind => {
            const n = ind.dataset.stepIndicator;
            const on = Number(n) === step;
            ind.classList.toggle('border-gp-accent', on);
            ind.classList.toggle('text-gp-accent', on);
            ind.classList.toggle('shadow-gpBtn', on);
            ind.classList.toggle('border-gp-border', !on);
            ind.classList.toggle('text-gp-muted', !on);
            ind.classList.toggle('shadow-none', true);
        });
        document.getElementById('sale-prev').toggleAttribute('disabled', step===1);
    }
    document.getElementById('sale-next').addEventListener('click', () => {
        if (step === 1 && !memberId) { alert('Sélectionnez un client depuis la liste.'); return }
        if (step === 2) {
            const sel = document.querySelector('.pkg-radio:checked');
            if (!sel) {
                document.getElementById('pkg-hint').classList.remove('hidden');
                return;
            }
            document.getElementById('sale-package-id').value = sel.value;
            document.getElementById('pkg-hint').classList.add('hidden');
        }
        if (step === 4) return;
        show(step + 1);
    });
    document.getElementById('sale-prev').addEventListener('click', () => show(step - 1));
    async function loadResults() {
        const q = document.getElementById('sale-q').value.trim();
        const list = document.getElementById('sale-results');
        list.innerHTML = '<li class="text-gp-muted px-4">Chargement…</li>';
        const j = await fetch(q ? `${searchUrlBase}?${new URLSearchParams({q}).toString()}` : searchUrlBase, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        }).then(r => r.ok ? r.json() : null);
        list.innerHTML = '';
        const rows = (j && Array.isArray(j.data)) ? j.data : [];
        if (!rows.length) {
            list.innerHTML = '<li class="text-gp-muted px-4">Aucun résultat</li>';
            return;
        }
        rows.forEach(m => {
            const li = document.createElement('li');
            const name = escapeHtml(String(m.full_name || ''));
            const phone = escapeHtml(String(m.phone || ''));
            li.className='rounded-[14px] border border-gp-border bg-gp-surface/30 px-4 py-3 flex justify-between gap-4 items-center';
            li.innerHTML = `<span class="text-[14px]"><strong>${name}</strong><br><span class="text-[12px] text-gp-muted">${phone}</span></span>`+
                `<button type="button" class="rounded-[14px] bg-gp-accent text-black px-4 py-2 text-[13px] font-semibold">Choisir</button>`;
            const btn = li.querySelector('button');
            btn.addEventListener('click', ()=>{
                memberId = m.id;
                document.getElementById('sale-member-id').value = String(memberId);
                document.getElementById('sale-selected-summary').classList.remove('hidden');
                list.querySelectorAll('li').forEach(x=> x.classList.remove('ring','ring-gp-accent/40'));
                li.classList.add('ring','ring-gp-accent/40','ring-2');
            });
            list.append(li);
        });
    }
    function escapeHtml(str){const d=document.createElement('div');d.textContent=str;return d.innerHTML;}
    document.getElementById('sale-search-btn').addEventListener('click', loadResults);
    document.getElementById('sale-q').addEventListener('keydown', ev=>{ if(ev.key==='Enter'){ev.preventDefault(); loadResults();}});
    show(1);
    loadResults();
})();
</script>
