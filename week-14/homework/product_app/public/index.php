<?php
/**
 * Student Name: [Dien Ho Ten Cua Ban]
 * Student ID:   24070557
 * Assignment:   Homework 13 - Authentication with Cookies & Sessions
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

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Security;
use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\ProductController;
use App\Controllers\CategoryController;

// Auto-login if valid remember_me cookie exists
Security::sendHeaders();
Auth::validateRememberMe();

// Enforce CSRF validation on ALL POST requests globally
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    Csrf::verifyOrAbort();
}

$router = new Router();

// Authentication routes
$router->get('/login',     [AuthController::class, 'showLogin']);
$router->post('/login',    [AuthController::class, 'login']);
$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout',    [AuthController::class, 'logout']);

// User profile & password routes (protected)
$router->get('/profile',           [UserController::class, 'profile']);
$router->post('/profile/update',   [UserController::class, 'updateProfile']);
$router->get('/profile/password',  [UserController::class, 'showChangePassword']);
$router->post('/profile/password', [UserController::class, 'changePassword']);

// Product routes (protected)
$router->get('/',                 [ProductController::class, 'index']);
$router->get('/products/create',  [ProductController::class, 'create']);
$router->post('/products/store',  [ProductController::class, 'store']);
$router->get('/products/edit',    [ProductController::class, 'edit']);
$router->post('/products/update', [ProductController::class, 'update']);
$router->get('/products/delete',  [ProductController::class, 'delete']);

// Category routes (protected)
$router->get('/categories',         [CategoryController::class, 'index']);
$router->get('/categories/create',  [CategoryController::class, 'create']);
$router->post('/categories/store',  [CategoryController::class, 'store']);
$router->get('/categories/edit',    [CategoryController::class, 'edit']);
$router->post('/categories/update', [CategoryController::class, 'update']);
$router->get('/categories/delete',  [CategoryController::class, 'delete']);

$router->dispatch();