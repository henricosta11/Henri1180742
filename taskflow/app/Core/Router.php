<?php
namespace App\Core;

/**
 * Roteador usado pelo Front Controller (public/index.php).
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void  { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, array $handler): void { $this->routes['POST'][$path] = $handler; }

    public function dispatch(string $method, string $uri): void
    {
        $path = rtrim($uri, '/') ?: '/';
        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '404 - Pagina nao encontrada';
            return;
        }
        [$class, $action] = $handler;
        (new $class())->$action();
    }
}
