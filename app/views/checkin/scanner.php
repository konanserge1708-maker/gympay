<?php

declare(strict_types=1);

use App\Helpers\Helper;

$urlVerify = Helper::url('/checkin/verify');
$pageTitle = Helper::e($title ?? 'Scanner QR');
?>
<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <title><?= $pageTitle ?> — GymPay</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class', theme: { extend: { colors: { gp: {
        bg:'#0B0F14',surface:'#121821',card:'#1A2330',border:'#2A3441',accent:'#00E676',blue:'#2979FF',text:'#F5F7FA',muted:'#AAB2BF',danger:'#FF5252',warn:'#FFB300'
    }}}},fontFamily:{ sans: ['Inter','Arial','sans-serif']}, boxShadow:{
        gpCard:'0 10px 30px rgba(0,0,0,0.25)', gpBtn:'0 4px 15px rgba(0,230,118,0.3)'
    }}}};</script>
    <?php require dirname(__DIR__) . '/partials/gp-field-style.php'; ?>
</head>
<body class="min-h-screen bg-gp-bg text-gp-text font-sans">

<div class="flex min-h-screen flex-col">
    <header class="flex h-14 shrink-0 items-center justify-between border-b border-gp-border px-4">
        <a href="<?= Helper::e(Helper::url('/')); ?>" class="text-[14px] text-gp-muted underline hover:text-white duration-200">← Quitter</a>
        <h1 class="text-[12px] font-semibold uppercase tracking-widest text-gp-accent"><?= $pageTitle ?></h1>
        <span class="w-[4.5rem]"></span>
    </header>

    <div class="flex flex-1 flex-col items-center overflow-auto px-6 py-8">
        <div id="qr-reader" class="aspect-square w-[min(92vw,400px)] max-h-[52vh] overflow-hidden rounded-[20px] border-2 border-gp-accent/50 bg-black shadow-[0_0_40px_rgba(0,230,118,0.1)] duration-200"></div>

        <form id="qr-manual-form" class="mt-8 flex w-full max-w-[28rem] flex-wrap justify-center gap-3">
            <input id="qr-manual" type="text" autocomplete="off" placeholder="MEMBER_… ou téléphone précis"
                   class="h-12 flex-1 min-w-[200px] rounded-[12px] border border-gp-border bg-gp-surface px-4 text-center text-[14px] text-white outline-none duration-200 focus:border-gp-accent focus:shadow-[0_0_0_4px_rgba(0,230,118,.15)]">
            <button type="submit" class="h-12 rounded-[14px] bg-gp-accent px-6 text-[13px] font-semibold text-black shadow-gpBtn hover:opacity-95 duration-200">OK</button>
        </form>

        <div id="qr-result" role="status" aria-live="polite"
             class="mt-10 w-full max-w-lg rounded-[20px] border border-gp-border bg-gp-card p-6 text-center shadow-gpCard duration-200 min-h-[5rem]">
            <p class="text-[14px] text-gp-muted">Pointez le QR badge ou tapez son code.</p>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
    const verifyUrl = <?= json_encode($urlVerify, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const resultEl = document.getElementById('qr-result');
    let verifying = false;
    let lastCode = '';
    let lastAt = 0;

    async function verify(code) {
        const c = String(code || '').trim();
        if (!c) return;
        const now = Date.now();
        if (c === lastCode && now - lastAt < 4000) return;
        lastCode = c;
        lastAt = now;
        if (verifying) return;
        verifying = true;
        resultEl.innerHTML = '<p class=\"text-gp-muted text-sm\">Vérification…</p>';
        try {
            const res = await fetch(verifyUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ code: c })
            });
            const data = await res.json().catch(() => ({}));
            if (data.ok) {
                const m = data.member || {};
                resultEl.innerHTML =
                    `<p class=\"text-2xl font-bold text-gp-accent mb-3\">✅ Accès autorisé</p>`+
                    `<p class=\"text-gp-muted text-sm mb-4\">Membre&nbsp;: <strong class=\"text-gp-text\">${escapeHtml(String(m.full_name||''))}</strong></p>`+
                    `<p class=\"text-gp-muted text-[14px]\">Séances restantes : <strong class=\"text-gp-accent\">${escapeHtml(String(m.sessions_remaining != null ? m.sessions_remaining : '—'))}</strong></p>`+
                    `<p class=\"text-gp-muted text-[14px] mt-1\">Expiration&nbsp;: ${escapeHtml(String(m.expires_at||'—'))}</p>`;
                resultEl.classList.remove('border-gp-danger');
                resultEl.classList.add('border-gp-accent');
            } else {
                const msg = data.message ? String(data.message) : 'Refus';
                resultEl.innerHTML = `<p class=\"text-xl font-bold text-gp-danger whitespace-pre-wrap\">${escapeHtml(msg)}</p>`;
                resultEl.classList.add('border-gp-danger');
            }
        } catch (e) {
            resultEl.innerHTML = '<p class=\"text-gp-danger\">Erreur réseau</p>';
        }
        verifying = false;
    }

    function escapeHtml(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    document.getElementById('qr-manual-form').addEventListener('submit', function (ev) {
        ev.preventDefault();
        verify(document.getElementById('qr-manual').value);
    });

    if (typeof Html5Qrcode === 'undefined') {
        resultEl.innerHTML += '<p class=\"text-[12px] text-gp-warn mt-3\">Caméra : script bloqué ou hors ligne.</p>';
        return;
    }

    const q = new Html5Qrcode('qr-reader');

    Html5Qrcode.getCameras().then(function(cameras){
        const camId = (cameras && cameras.length ? cameras[cameras.length - 1].id : null);
        const cam = camId || { facingMode: 'environment' };
        q.start(cam, {
            fps: 8,
            qrbox: { width: Math.min(280, window.innerWidth * 0.65), height: Math.min(280, window.innerWidth * 0.65) }
        }, function(decoded){ verify(decoded); }, function(){} ).catch(()=> {});
    }).catch(() => {
        q.start({ facingMode: 'environment' }, {
            fps: 8,
            qrbox: { width: Math.min(280, window.innerWidth * 0.65), height: Math.min(280, window.innerWidth * 0.65) }
        }, function(decoded){ verify(decoded); }, function(){} ).catch(()=> {});
    });
})();
</script>
</body>
</html>
