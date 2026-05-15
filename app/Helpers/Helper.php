<?php

declare(strict_types=1);

namespace App\Helpers;

final class Helper
{
    /** @var array<string, mixed> */
    private static array $config = [];

    /** @param array<string, mixed> $cfg */
    public static function setAppConfig(array $cfg): void
    {
        self::$config = $cfg;
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        return self::$config[$key] ?? $default;
    }

    /** Libellé devise pour l’UI (ex. FCFA). */
    public static function currency(): string
    {
        return (string) self::config('currency', 'FCFA');
    }

    /** Chemin depuis la racine du site (ex: /members) */
    public static function url(string $path): string
    {
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }
        $base = (string) self::config('base_path', '');
        return $base . $path;
    }

    public static function redirect(string $path): never
    {
        header('Location: ' . self::url($path));
        exit;
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf'];
    }

    public static function csrfVerify(?string $token): bool
    {
        return is_string($token)
            && isset($_SESSION['_csrf'])
            && hash_equals((string) $_SESSION['_csrf'], $token);
    }

    /** @param list<string>|string $messages */
    public static function flash(string $key, array|string|null $messages = null): mixed
    {
        if ($messages !== null) {
            $_SESSION['_flash'][$key] = $messages;
            return null;
        }
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }

    public static function e(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    /** Entrées du formulaire (sans HTML encode pour stockage PDO) — trim uniquement */
    public static function input(string $key, ?string $default = null): ?string
    {
        $v = $_POST[$key] ?? $_GET[$key] ?? $default;
        if (!is_string($v)) {
            return $default;
        }
        return trim($v);
    }

    public static function isApiRequest(): bool
    {
        $path = \App\Core\Router::normalizePath($_SERVER['REQUEST_URI'] ?? '/');
        return str_starts_with($path, '/api');
    }
}
