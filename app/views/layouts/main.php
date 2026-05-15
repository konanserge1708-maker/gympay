<?php

declare(strict_types=1);

use App\Helpers\Helper;

$h = fn (?string $s): string => Helper::e($s);
/** @var string $title */
/** @var string $content */

$sidebarNav = [
    ['label' => 'Dashboard', 'href' => '/'],
    ['label' => 'Membres', 'href' => '/members', 'prefix' => '/members'],
    ['label' => 'Nouvelle vente', 'href' => '/sales/create', 'prefix' => '/sales'],
    ['label' => 'Offres', 'href' => '/packages', 'prefix' => '/packages'],
    ['label' => 'Check-ins', 'href' => '/checkin/scanner', 'prefix' => '/checkin'],
    ['label' => 'Cartes', 'href' => '/cards', 'prefix' => '/cards'],
    ['label' => 'Statistiques', 'href' => '/statistics', 'prefix' => '/statistics'],
    ['label' => 'Paramètres', 'href' => '/settings', 'prefix' => '/settings'],
];

$reqPath = \App\Core\Router::normalizePath($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $h($title ?? 'GymPay') ?> — GymPay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gp: {
                            bg: '#0B0F14',
                            surface: '#121821',
                            card: '#1A2330',
                            border: '#2A3441',
                            accent: '#00E676',
                            blue: '#2979FF',
                            danger: '#FF5252',
                            warn: '#FFB300',
                            text: '#F5F7FA',
                            muted: '#AAB2BF',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'Arial', 'sans-serif'],
                    },
                    boxShadow: {
                        gpCard: '0 10px 30px rgba(0,0,0,0.25)',
                        gpBtn: '0 4px 15px rgba(0,230,118,0.3)',
                    },
                },
            },
        };
    </script>
    <?php require dirname(__DIR__) . '/partials/gp-field-style.php'; ?>
</head>
<body class="min-h-screen bg-gp-bg text-gp-text font-sans transition-all duration-200 ease-in-out">

<div id="mobileOverlay" class="fixed inset-0 z-40 hidden bg-black/50 md:hidden cursor-pointer js-close-drawer transition-opacity duration-200" aria-hidden="true"></div>

<aside id="sidebar" class="fixed left-0 top-0 z-50 flex h-screen w-[260px] -translate-x-full flex-col gap-8 border-r border-gp-border bg-gp-card px-4 py-6 shadow-gpCard transition-[transform] duration-200 md:translate-x-0">
    <div class="px-3">
        <p class="text-xs uppercase tracking-widest text-gp-muted font-medium">Fitness</p>
        <p class="text-xl font-bold text-gp-accent">GymPay</p>
    </div>

    <?php foreach ($sidebarNav as $item): ?>
        <?php
        $href = (string) $item['href'];
        $match = isset($item['prefix']) ? (string) $item['prefix'] : $href;
        $normalized = '/' . trim($match, '/');
        if ($normalized === '/') {
            $active = ($reqPath === '/');
        } else {
            $active = ($reqPath === $normalized || str_starts_with($reqPath, $normalized . '/'));
        }
        ?>
        <a href="<?= Helper::e(Helper::url($href)) ?>"
           class="flex items-center gap-3 rounded-[14px] px-4 py-3 text-sm font-medium duration-200 ease-in-out hover:bg-white/5 border border-transparent <?= $active ? 'bg-gp-surface border-gp-border text-gp-accent shadow-[0_8px_20px_rgba(0,0,0,.2)]' : 'text-gp-muted' ?>">
            <?= $h($item['label']) ?>
        </a>
    <?php endforeach; ?>
</aside>

<div class="min-h-screen md:pl-[260px]">
    <header class="sticky top-0 z-30 flex h-20 items-center gap-4 border-b border-gp-border bg-gp-bg/95 px-4 backdrop-blur supports-[backdrop-filter]:bg-gp-bg/85">
        <button type="button" class="md:hidden rounded-[14px] border border-gp-border bg-gp-card px-3 py-3 text-lg text-gp-text transition hover:opacity-90 js-open-drawer">
            ☰
        </button>

        <form action="<?= Helper::e(Helper::url('/members')) ?>" method="get" class="flex-1 relative max-w-md min-w-0">
            <input type="text" name="q" placeholder="Recherche téléphone ou nom..."
                   class="w-full rounded-[12px] border border-gp-border bg-[#121821] pl-11 pr-14 text-sm text-gp-text placeholder:text-gp-muted h-[50px] shadow-inner focus:border-gp-accent focus:ring-4 focus:ring-gp-accent/15 outline-none transition duration-200">
            <svg class="absolute left-3 top-4 h-5 w-5 text-gp-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-width="2" d="m20 20-3.5-3.5"/></svg>
        </form>

        <span class="ml-auto flex items-center gap-3">
            <span class="hidden text-sm font-medium md:inline text-gp-muted"><?= $h(isset($_SESSION['admin_name']) ? (string) $_SESSION['admin_name'] : 'Admin'); ?></span>
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gp-card border border-gp-border text-[10px] font-bold uppercase text-gp-accent">ADM</span>
            <form method="post" action="<?= Helper::e(Helper::url('/logout')); ?>">
                <input type="hidden" name="_csrf" value="<?= Helper::e($csrfToken ?? Helper::csrfToken()); ?>">
                <button type="submit" class="text-xs text-gp-muted underline hover:text-white transition">Sortir</button>
            </form>
        </span>
    </header>

    <main class="p-6">
        <?php require dirname(__DIR__) . '/partials/flash.php'; ?>
        <?= $content ?>
    </main>
</div>

<script>
document.querySelectorAll('.js-open-drawer').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('mobileOverlay').classList.remove('hidden');
    });
});

document.getElementById('mobileOverlay')?.addEventListener('click', function () {
    document.getElementById('sidebar').classList.add('-translate-x-full');
    document.getElementById('mobileOverlay').classList.add('hidden');
});
</script>

</body>
</html>
