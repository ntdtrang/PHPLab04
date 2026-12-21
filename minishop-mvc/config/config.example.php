<?php
// Copy file này thành config.php rồi sửa cho đúng máy của bạn.
// config.php chứa mật khẩu: đã có trong .gitignore, đừng đẩy lên GitHub.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'minishop_mvc',
        'user' => 'root',
        'pass' => '',          // XAMPP mặc định: root, mật khẩu rỗng
    ],
    'app_name'         => 'MiniShop',
    'per_page'         => 6,                 // số sản phẩm mỗi trang
    'upload_max_bytes' => 2 * 1024 * 1024,   // 2 MB
];
