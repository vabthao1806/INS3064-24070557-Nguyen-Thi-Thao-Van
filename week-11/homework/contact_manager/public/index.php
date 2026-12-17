<?php
/**
 * Student Name: [Dien Ho Ten Cua Ban]
 * Student ID:   24070557
 * Assignment:   Homework 11 - Contact Manager (OOP & MVC Refactoring)
 * Date:         2026-12-07
 */

session_start();

// PSR-4 style Autoloader mapping App\* to app/*
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $className = array_pop($parts);

    // Lowercase directory names (Core -> core, Models -> models, Controllers -> controllers)
    $subDir = implode('/', array_map('strtolower', $parts));
    $file = $baseDir . ($subDir ? $subDir . '/' : '') . $className . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\ContactController;

$router = new Router();

// Register routes
$router->get('/',        [ContactController::class, 'index']);
$router->get('/create',  [ContactController::class, 'create']);
$router->post('/store',  [ContactController::class, 'store']);
$router->get('/edit',    [ContactController::class, 'edit']);
$router->post('/update', [ContactController::class, 'update']);
$router->get('/delete',  [ContactController::class, 'delete']);

$router->dispatch();