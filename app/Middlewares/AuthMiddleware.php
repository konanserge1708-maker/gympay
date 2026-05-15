<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Helpers\Helper;

final class AuthMiddleware
{
    public function handle(): bool
    {
        if ($this->isAuthenticated()) {
            return true;
        }

        if ($this->requiresJson()) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Non authentifié']);
            return false;
        }

        Helper::redirect('/login');
        return false;
    }

    private function isAuthenticated(): bool
    {
        if (!empty($_SESSION['admin_id'])) {
            return true;
        }

        return $this->validApiKey();
    }

    private function validApiKey(): bool
    {
        $expected = Helper::config('api_secret');
        $headerKey = $_SERVER['HTTP_X_API_KEY'] ?? $_SERVER['HTTP_X_API_SECRET'] ?? null;
        if (is_string($headerKey) && is_string($expected) && $expected !== '' && hash_equals($expected, $headerKey)) {
            return true;
        }
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (str_starts_with($auth, 'Bearer ')) {
            $token = trim(substr($auth, 7));
            if (is_string($expected) && $expected !== '' && hash_equals($expected, $token)) {
                return true;
            }
        }
        return false;
    }

    private function requiresJson(): bool
    {
        $path = \App\Core\Router::normalizePath($_SERVER['REQUEST_URI'] ?? '/');
        return str_starts_with($path, '/api');
    }
}
