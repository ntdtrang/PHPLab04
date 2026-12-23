<?php
declare(strict_types=1);
// Hàm tiện ích dùng ở mọi nơi (đặc biệt trong View).

/** Escape khi in ra HTML: chống XSS. */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Đọc một khoá trong config/config.php (đọc file đúng một lần). */
function config(string $key): mixed
{
    static $config = null;
    $config ??= require BASE_PATH . '/config/config.php';
    return $config[$key] ?? null;
}

/** Tạo URL tuyệt đối trong ứng dụng: url('/events/7') → /clubhub/events/7 */
function url(string $path = '/'): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('/' . ltrim($path, '/'));
}

function money(int $amount): string
{
    return number_format($amount, 0, ',', '.') . ' đ';
}

/** Dừng request bằng một trang lỗi (403, 404, 405...). */
function abort(int $code, string $message = ''): void
{
    $titles = [403 => 'Không có quyền truy cập', 404 => 'Không tìm thấy trang', 405 => 'Phương thức không được phép', 501 => 'Chức năng chưa cài đặt (TODO)'];
    http_response_code($code);
    echo View::render('errors/error', [
        'title'   => $titles[$code] ?? 'Lỗi',
        'code'    => $code,
        'message' => $message,
    ]);
    exit;
}

/**
 * Xác định thư mục gốc của ứng dụng trên URL.
 * php -S ... -t public        → ''
 * htdocs/clubhub (XAMPP)  → '/clubhub'  (nhờ .htaccess ở thư mục gốc)
 */
function detect_base_url(): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    if ($base !== '' && !str_starts_with($path, $base . '/') && $path !== $base && str_ends_with($base, '/public')) {
        $base = substr($base, 0, -strlen('/public'));
    }
    return $base;
}
