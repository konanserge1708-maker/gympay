<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Helper;

abstract class Controller
{
    /** @param array<string, mixed> $data */
    protected function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $data['csrfToken'] = Helper::csrfToken();
        extract($data, EXTR_SKIP);
        ob_start();
        $vf = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!is_file($vf)) {
            http_response_code(500);
            echo 'Vue introuvable';
            return;
        }
        require $vf;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $lf = dirname(__DIR__) . '/views/' . $layout . '.php';
        if (!is_file($lf)) {
            echo $content;
            return;
        }
        require $lf;
    }

    protected function json(array $payload, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }
}
