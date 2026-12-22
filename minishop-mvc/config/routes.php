<?php
// BẢNG ROUTE — method + mẫu URL → [Controller, action].
// Router duyệt từ trên xuống, dòng đầu tiên khớp sẽ được chạy.

$router->get('/',              [HomeController::class, 'index']);
$router->get('/products',      [ProductController::class, 'index']);
$router->get('/products/{id}', [ProductController::class, 'show']);


$router->get('/register',  [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login',     [AuthController::class, 'loginForm']);
$router->post('/login',    [AuthController::class, 'login']);
$router->post('/logout',   [AuthController::class, 'logout']);