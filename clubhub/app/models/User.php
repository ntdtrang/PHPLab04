<?php
declare(strict_types=1);

/** ENTITY User. readonly (PHP 8.1): gán một lần trong constructor, sau đó chỉ đọc. */
final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $fullName,
        public readonly string $role,
    ) {
    }

    public static function fromRow(array $row): self
    {
        return new self((int)$row['id'], $row['username'], $row['email'], $row['full_name'], $row['role']);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function initial(): string
    {
        return mb_substr($this->fullName, 0, 1);
    }
}
