<?php
declare(strict_types=1);

namespace App;

final class Router
{
    /**@var array<string, array<int, array{0: string, 1: array}>> */
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, array $handler): void
    {
        // "/transions/{id}" -> "#^/transitions/(?P<id>[^/]+)$#"
        $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path);
        $this->routes[$method][] = [
            'pattern' => '#^' . $pattern . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rtrim($path, '/');

        foreach ($this->routes[$method] ?? [] as $route) {
    $pattern = $route['pattern'];
    $handler = $route['handler'];

    if (preg_match($pattern, $path, $matches)) {
                
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                [$class, $action] = $handler;
                (new $class())->$action(...$params);
                return;
            }
        }
        http_response_code(404);
        (new Controller())->render('errors/404', [], '404 Page Not Found');
    }
}