<?php
// Copy file này thành config.php rồi sửa cho đúng máy của bạn (config.php nằm trong .gitignore).
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'clubhub',
        'user' => 'root',
        'pass' => '',
    ],
    'app_name'         => 'ClubHub',
    'per_page'         => 6,
    'upload_max_bytes' => 2 * 1024 * 1024,
];
