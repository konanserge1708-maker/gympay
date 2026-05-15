<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
?>

<section class="max-w-2xl space-y-6">
    <div>
        <h2 class="text-[32px] font-bold"><?= $h($title ?? 'Paramètres'); ?></h2>
        <p class="text-[14px] text-gp-muted mt-1">Réglages légers pour intégrations futures</p>
    </div>

    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard space-y-3">
        <h3 class="text-[24px] font-semibold text-gp-text">Jeton API (REST)</h3>
        <p class="text-[14px] text-gp-muted leading-relaxed">
            Les endpoints sous <code class="rounded bg-gp-surface px-2 py-0.5 text-gp-accent font-mono text-[13px]">/api</code>
            acceptent le cookie de session après connexion, ou bien l’en-tête suivant&nbsp;:</p>
        <pre class="rounded-[14px] border border-gp-border bg-gp-surface p-4 text-[13px] text-gp-text overflow-x-auto">X-Api-Key: <?= $h($api_secret_preview ?? '…'); ?></pre>
        <p class="text-[12px] text-gp-warn leading-relaxed">
            Définir une clé forte via la variable d’environnement <code class="text-gp-text">GYMPAY_API_SECRET</code>
            dans <span class="text-gp-text">Apache / PHP</span> ou adapter <code class="text-gp-text">app/config/app.php</code>
            hors production.</p>
    </article>

    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard space-y-2">
        <h3 class="text-[24px] font-semibold text-gp-text">Cartes & PDF</h3>
        <p class="text-[14px] text-gp-muted">Nom club sur la carte membres&nbsp;: variable</p>
        <pre class="rounded-[14px] border border-gp-border bg-gp-surface p-4 text-[13px]">GYMPAY_CLUB_NAME=Votre salle</pre>
        <p class="text-[12px] text-gp-muted mt-4">Voir aussi <code class="text-gp-accent">/cards</code> pour imprimer ou PDF par membre.</p>
    </article>

    <article class="rounded-[20px] border border-gp-border bg-gp-card p-6 shadow-gpCard">
        <h3 class="text-[24px] font-semibold text-gp-text">Notifications WhatsApp</h3>
        <p class="text-[14px] text-gp-muted">Table réservée <code class="text-gp-accent">notifications</code> — logique à brancher dans une évolution ultérieure.</p>
    </article>
</section>
