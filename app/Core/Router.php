<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var list<array{method:string,pattern:string,handler:string,middleware:list<string>}> */
    private array $routes = [];

    public function get(string $pattern, string $handler, array $middleware = ['AuthMiddleware']): void
    {
        $this->addRoute('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, string $handler, array $middleware = ['AuthMiddleware']): void
    {
        $this->addRoute('POST', $pattern, $handler, $middleware);
    }

    public function getPublic(string $pattern, string $handler): void
    {
        $this->addRoute('GET', $pattern, $handler, []);
    }

    public function postPublic(string $pattern, string $handler): void
    {
        $this->addRoute('POST', $pattern, $handler, []);
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = self::normalizePath($uri);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method && $route['method'] !== 'ANY') {
                continue;
            }
            $match = $this->match($route['pattern'], $path);
            if ($match === null) {
                continue;
            }
            Request::$pathParams = $match;

            foreach ($route['middleware'] as $mw) {
                /** @var class-string<object> $class */
                $class = '\\App\\Middlewares\\' . $mw;
                if (!class_exists($class)) {
                    http_response_code(500);
                    echo 'Middleware introuvable : ' . htmlspecialchars($mw, ENT_QUOTES, 'UTF-8');
                    return;
                }
                $instance = new $class();
                if (method_exists($instance, 'handle') && $instance->handle() === false) {
                    return;
                }
            }
            $this->invokeHandler($route['handler']);
            return;
        }

        http_response_code(404);
        echo '404 — Page introuvable';
    }

    private function addRoute(string $method, string $pattern, string $handler, array $middleware): void
    {
        $p = trim($pattern, '/');
        $this->routes[] = [
            'method' => $method,
            'pattern' => $p === '' ? '/' : $p,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    /**
     * @return array<string, string>|null
     */
    private function match(string $pattern, string $path): ?array
    {
        if ($pattern === '/') {
            return $path === '/' ? [] : null;
        }

        $routeParts = explode('/', $pattern);
        $pathParts = explode('/', trim($path, '/'));
        if (count($routeParts) !== count($pathParts)) {
            return null;
        }

        $params = [];
        foreach ($routeParts as $i => $rp) {
            $pp = $pathParts[$i] ?? '';
            if (preg_match('/^\{(\w+)\}$/', $rp, $m)) {
                $params[$m[1]] = $pp;
                continue;
            }
            if ($rp !== $pp) {
                return null;
            }
        }
        return $params;
    }

    public static function normalizePath(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $path = '/' . trim((string) $path, '/');
        if ($path === '//') {
            $path = '/';
        }

        $script = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $script = str_replace('\\', '/', (string) $script);
        $script = rtrim($script, '/');
        if ($script !== '' && $script !== '/' && str_starts_with($path, $script)) {
            $path = substr($path, strlen($script)) ?: '/';
            $path = '/' . trim($path, '/');
            if ($path === '//') {
                $path = '/';
            }
        }
        return $path;
    }

    private function invokeHandler(string $handler): void
    {
        [$controllerRef, $action] = explode('@', $handler, 2);
        $fqcnSuffix = str_replace('/', '\\', $controllerRef);
        /** @var class-string<object> $class */
        $class = '\\App\\Controllers\\' . $fqcnSuffix;
        if (!class_exists($class)) {
            http_response_code(500);
            echo 'Contrôleur introuvable';
            return;
        }
        $ctrl = new $class();
        if (!method_exists($ctrl, $action)) {
            http_response_code(500);
            echo 'Action introuvable';
            return;
        }
        $ctrl->{$action}();
    }
}
