<?php

declare(strict_types=1);

use App\Helpers\Helper;

/** @var string $csrfToken */
?>
<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion — GymPay</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class', theme: { extend: { colors: { gp: {
        bg:'#0B0F14',surface:'#121821',card:'#1A2330',border:'#2A3441',accent:'#00E676',text:'#F5F7FA',muted:'#AAB2BF',danger:'#FF5252'
    }}}}};</script>
    <?php require dirname(__DIR__) . '/partials/gp-field-style.php'; ?>
</head>
<body class="min-h-screen bg-gp-bg text-gp-text font-[Inter,sans-serif] flex items-center justify-center p-6">
<div class="w-full max-w-md rounded-[24px] border border-gp-border bg-gp-card p-8 shadow-[0_10px_30px_rgba(0,0,0,.25)]">

    <?php $dangerMsgs = Helper::flash('danger'); ?>
    <?php if (is_array($dangerMsgs)): ?>
        <?php foreach ($dangerMsgs as $m): ?>
            <div class="mb-4 rounded-xl border border-gp-danger bg-gp-danger/10 px-3 py-2 text-sm">
                <?= htmlspecialchars((string) $m, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endforeach; ?>
    <?php elseif (is_string($dangerMsgs) && $dangerMsgs !== ''): ?>
        <div class="mb-4 rounded-xl border border-gp-danger bg-gp-danger/10 px-3 py-2 text-sm"><?= htmlspecialchars($dangerMsgs, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <p class="text-xs uppercase tracking-widest text-gp-muted mb-1">Fitness club</p>
    <h1 class="text-[32px] font-bold mb-8 text-gp-accent">GymPay</h1>

    <form action="<?= htmlspecialchars(Helper::url('/login'), ENT_QUOTES, 'UTF-8') ?>" method="post" class="space-y-4">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken ?? Helper::csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
        <div>
            <label class="text-sm font-medium text-gp-muted block mb-1">Email</label>
            <input name="email" type="email" required autocomplete="username"
                   class="w-full h-[50px] rounded-[12px] border border-gp-border bg-[#121821] px-4 text-gp-text placeholder:text-gp-muted focus:border-gp-accent outline-none focus:shadow-[0_0_0_4px_rgba(0,230,118,0.15)] transition duration-200 ease-in-out"/>
        </div>
        <div>
            <label class="text-sm font-medium text-gp-muted block mb-1">Mot de passe</label>
            <input name="password" type="password" required autocomplete="current-password"
                   class="w-full h-[50px] rounded-[12px] border border-gp-border bg-[#121821] px-4 text-gp-text placeholder:text-gp-muted focus:border-gp-accent outline-none focus:shadow-[0_0_0_4px_rgba(0,230,118,0.15)] transition duration-200 ease-in-out"/>
        </div>
        <button type="submit"
                class="w-full mt-2 h-[48px] rounded-[14px] bg-gp-accent font-semibold text-black shadow-[0_4px_15px_rgba(0,230,118,.3)] duration-200 ease-in-out hover:opacity-95 hover:-translate-y-0.5">
            Se connecter
        </button>
    </form>
    <p class="text-xs text-gp-muted mt-6 leading-relaxed">
        Démo après <code class="text-gp-text bg-gp-surface px-1 rounded">public/install.php</code> :
        <code class="text-gp-text">admin@gympay.local</code> /
        <code class="text-gp-text">admin123</code>
    </p>
</div>
</body>
</html>
