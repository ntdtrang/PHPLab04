<?php
// BẢNG ROUTE — method + mẫu URL → [Controller, action].
// Router duyệt từ trên xuống, dòng đầu tiên khớp sẽ được chạy.

$router->get('/',              [HomeController::class, 'index']);
$router->get('/products',                [ProductController::class, 'index']);
$router->get('/products/create',         [ProductController::class, 'create']);   // phải đứng TRƯỚC /products/{id}
$router->post('/products',               [ProductController::class, 'store']);
$router->get('/products/{id}',           [ProductController::class, 'show']);
$router->get('/products/{id}/edit',      [ProductController::class, 'edit']);
$router->post('/products/{id}',          [ProductController::class, 'update']);
$router->post('/products/{id}/delete',   [ProductController::class, 'destroy']);

$router->get('/register',  [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login',     [AuthController::class, 'loginForm']);
$router->post('/login',    [AuthController::class, 'login']);
$router->post('/logout',   [AuthController::class, 'logout']);

$router->get('/cart',         [CartController::class, 'index']);
$router->post('/cart/add',    [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);

$router->get('/checkout',     [OrderController::class, 'checkout']);
$router->post('/checkout',    [OrderController::class, 'store']);
$router->get('/orders',       [OrderController::class, 'index']);
$router->get('/orders/{id}',  [OrderController::class, 'show']);