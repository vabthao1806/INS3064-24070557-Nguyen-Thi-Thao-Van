<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return ($path === '//' || $path === '/index.php') ? '/' : $path;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if (isset($_GET['route'])) {
            $uriPath = $_GET['route'];
        } else {
            $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
            $scriptDir  = dirname($_SERVER['SCRIPT_NAME']);
            $uriPath    = ($scriptDir !== '/' && str_starts_with($requestUri, $scriptDir))
                ? substr($requestUri, strlen($scriptDir))
                : $requestUri;
        }

        $route = $this->normalize($uriPath ?: '/');

        if (!isset($this->routes[$method][$route])) {
            http_response_code(404);
            echo "<h1>404 — Page Not Found</h1><p>Route <code>" . htmlspecialchars($route) . "</code> not found.</p>";
            return;
        }

        [$controllerClass, $action] = $this->routes[$method][$route];
        $controller = new $controllerClass();
        $controller->$action();
    }
}