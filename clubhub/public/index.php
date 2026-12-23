<?php
declare(strict_types=1);
// FRONT CONTROLLER: mọi request của ứng dụng đều đi vào file này.

// Chạy bằng php -S: file tĩnh có thật (css, ảnh) thì để server trả thẳng.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

define('BASE_PATH', dirname(__DIR__));
date_default_timezone_set('Asia/Ho_Chi_Minh');          // thư mục gốc project (chứa app/, config/, public/)

// 1) Autoload: dùng class nào thì tự require file của class đó.
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers', 'services', 'services/tickets'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
require BASE_PATH . '/app/core/helpers.php';

// 2) Session an toàn (Bài 9)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// 3) Đường dẫn gốc: '' khi chạy php -S, '/minishop-mvc' khi đặt trong htdocs của XAMPP
define('BASE_URL', detect_base_url());

// 4) Nạp bảng route rồi giao request cho Router
$router = new Router();
require BASE_PATH . '/config/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
