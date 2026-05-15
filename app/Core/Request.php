<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    /** @var array<string, string> */
    public static array $pathParams = [];

    public static function method(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    public static function pathParam(string $key, ?string $default = null): ?string
    {
        return self::$pathParams[$key] ?? $default;
    }

    /** @return array<string, mixed> */
    public static function body(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || $raw === '') {
            return $_POST;
        }
        $json = json_decode($raw, true);
        return is_array($json) ? $json : $_POST;
    }
}
