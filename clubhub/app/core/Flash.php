<?php
declare(strict_types=1);

/** Thông báo hiện MỘT lần sau redirect (lưu tạm trong session). */
final class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /** Lấy ra và xoá luôn. */
    public static function take(): array
    {
        $all = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $all;
    }
}
