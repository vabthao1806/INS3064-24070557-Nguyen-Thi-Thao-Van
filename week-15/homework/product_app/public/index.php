<?php
/**
 * Student Name: Nguyen Thi Thao Van
 * Student ID:   24070557
 * Assignment:   Homework 15 - jQuery and AJAX Product Management System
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
use App\Controllers\ApiController;

Security::sendHeaders();
Auth::validateRememberMe();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (in_array($method, ['POST', 'DELETE'], true)) {
    Csrf::verifyOrAbort();
}

$router = new Router();

// JSON API Routes (Homework 15)
$router->get('/api/products',         [ApiController::class, 'getProducts']);
$router->post('/api/products',        [ApiController::class, 'storeProduct']);
$router->post('/api/products/delete', [ApiController::class, 'deleteProduct']);
$router->get('/api/categories',       [ApiController::class, 'getCategories']);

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