<?php
declare(strict_types=1);

/** Chống CSRF (Lab02, Bài 9): mỗi form POST mang một token bí mật nằm trong session. */
final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    public static function verify(): void
    {
        $sent = (string)($_POST['csrf_token'] ?? '');
        if (!hash_equals(self::token(), $sent)) {
            abort(403, 'CSRF token không hợp lệ. Hãy tải lại trang rồi thử lại.');
        }
    }
}
