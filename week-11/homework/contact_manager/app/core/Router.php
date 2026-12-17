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
        return $path === '//' ? '/' : $path;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Support ?route=/... or clean path relative to public/index.php
        if (isset($_GET['route'])) {
            $uriPath = $_GET['route'];
        } else {
            $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
            $scriptDir  = dirname($_SERVER['SCRIPT_NAME']);
            if ($scriptDir !== '/' && str_starts_with($requestUri, $scriptDir)) {
                $uriPath = substr($requestUri, strlen($scriptDir));
            } else {
                $uriPath = $requestUri;
            }
        }

        $route = $this->normalize($uriPath ?: '/');

        if (!isset($this->routes[$method][$route])) {
            http_response_code(404);
            echo "<h1>404 — Page Not Found</h1><p>Route <code>" . htmlspecialchars($route) . "</code> is not defined.</p>";
            return;
        }

        [$controllerClass, $action] = $this->routes[$method][$route];
        $controller = new $controllerClass();
        $controller->$action();
    }
}