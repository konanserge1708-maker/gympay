<?php

declare(strict_types=1);

use App\Helpers\Helper;

/** @var mixed $messages */
foreach (['success' => 'border-gp-accent bg-gp-accent/10 text-gp-text', 'danger' => 'border-gp-danger bg-gp-danger/10 text-gp-text', 'info' => 'border-gp-blue bg-gp-blue/10 text-gp-text'] as $key => $cls) {
    $messages = Helper::flash($key);
    if ($messages === null) {
        continue;
    }
    if (!is_array($messages)) {
        $messages = [$messages];
    }
    foreach ($messages as $msg) {
        if (!is_string($msg) || $msg === '') {
            continue;
        }
        ?>
        <div role="status" class="mb-6 rounded-[20px] border px-4 py-3 text-sm font-medium duration-200 ease-in-out <?= htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php
    }
}
