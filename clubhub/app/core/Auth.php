<?php
declare(strict_types=1);

/** Authentication (bạn là ai?) và Authorization (bạn được làm gì?) — logic của Bài 9 gói thành class. */
final class Auth
{
    private static ?User $user = null;
    private static bool $loaded = false;

    /** User đang đăng nhập, đọc lại từ DB mỗi request (quyền mới có hiệu lực ngay). */
    public static function user(): ?User
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = $_SESSION['user_id'] ?? null;
            self::$user = $id ? (new UserModel())->find((int)$id) : null;
        }
        return self::$user;
    }

    public static function isAdmin(): bool
    {
        return self::user()?->isAdmin() ?? false;
    }

    public static function login(User $user): void
    {
        session_regenerate_id(true);               // chống session fixation
        $_SESSION['user_id'] = $user->id;
        self::$user   = $user;
        self::$loaded = true;
    }

    /** Xoá mọi dữ liệu đăng nhập và đổi mã session: mã cũ (nếu bị lộ) không dùng lại được. */
    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        self::$user = null;
    }

    /** Chưa đăng nhập → về trang login. */
    public static function requireLogin(): User
    {
        $user = self::user();
        if ($user === null) {
            Flash::set('error', 'Vui lòng đăng nhập để tiếp tục.');
            header('Location: ' . url('/login'), true, 303);
            exit;
        }
        return $user;
    }

    /** Sai vai trò → 403. */
    public static function requireRole(string $role): User
    {
        $user = self::requireLogin();
        if ($user->role !== $role) {
            abort(403, 'Trang này chỉ dành cho ' . $role . '.');
        }
        return $user;
    }
}
