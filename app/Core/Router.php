<?php
declare(strict_types=1);

class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->routes['GET'][$this->normalize($path)] = ['handler' => $handler, 'middleware' => $middleware];
    }

    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->routes['POST'][$this->normalize($path)] = ['handler' => $handler, 'middleware' => $middleware];
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?? '/';
        $base = parse_url(APP_URL, PHP_URL_PATH) ?: '';
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base)) ?: '/';
        }
        $uri = $this->normalize($uri);

        $route = $this->routes[$method][$uri] ?? null;
        if (!$route) {
            http_response_code(404);
            view('errors.404');
            return;
        }

        foreach ($route['middleware'] as $mw) {
            if (is_string($mw) && class_exists($mw)) {
                (new $mw())->handle();
            }
        }

        $handler = $route['handler'];
        if (is_array($handler)) {
            [$class, $methodName] = $handler;
            $controller = new $class();
            $controller->$methodName();
        } else {
            $handler();
        }
    }
}
