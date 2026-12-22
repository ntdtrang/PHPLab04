<?php
declare(strict_types=1);

/**
 * Lớp cha của mọi Model: có sẵn kết nối PDO và vài thao tác chung theo id.
 * Lớp con chỉ cần khai báo tên bảng:  protected static string $table = 'products';
 */
abstract class Model
{
    protected static string $table;
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /** Một dòng theo id (mảng) hoặc null. Tên bảng do lớp con khai báo, không đến từ người dùng. */
    protected function findRow(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM ' . static::$table . ' WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM ' . static::$table . ' WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() === 1;
    }
}