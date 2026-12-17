<?php
/**
 * Student Name: [Dien Ho Ten Cua Ban]
 * Student ID:   24070557
 * Assignment:   Homework 12 - Web Application Development (Product & Category Manager)
 * Date:         2026-12-07
 */

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $className = array_pop($parts);
    $subDir = implode('/', array_map('strtolower', $parts));
    $file = $baseDir . ($subDir ? $subDir . '/' : '') . $className . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\ProductController;
use App\Controllers\CategoryController;

$router = new Router();

// Product routes
$router->get('/',                 [ProductController::class, 'index']);
$router->get('/products/create',  [ProductController::class, 'create']);
$router->post('/products/store',  [ProductController::class, 'store']);
$router->get('/products/edit',    [ProductController::class, 'edit']);
$router->post('/products/update', [ProductController::class, 'update']);
$router->get('/products/delete',  [ProductController::class, 'delete']);

// Category routes
$router->get('/categories',         [CategoryController::class, 'index']);
$router->get('/categories/create',  [CategoryController::class, 'create']);
$router->post('/categories/store',  [CategoryController::class, 'store']);
$router->get('/categories/edit',    [CategoryController::class, 'edit']);
$router->post('/categories/update', [CategoryController::class, 'update']);
$router->get('/categories/delete',  [CategoryController::class, 'delete']);

$router->dispatch();