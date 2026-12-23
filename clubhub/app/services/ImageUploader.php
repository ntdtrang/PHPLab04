<?php
declare(strict_types=1);

/** Năm cửa kiểm tra upload của Bài 9, gói thành một class dùng lại được. */
final class ImageUploader
{
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function __construct(
        private string $dir,            // thư mục lưu, ví dụ public/uploads/events
        private int $maxBytes,
    ) {
    }

    /**
     * @return string|null tên file mới; null nếu người dùng không chọn file
     * @throws RuntimeException khi file không hợp lệ (thông báo dùng được cho người dùng)
     */
    public function save(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {          // cửa 1
            throw new RuntimeException('Upload thất bại (mã lỗi ' . (int)$file['error'] . ').');
        }
        if ($file['size'] > $this->maxBytes) {                                                    // cửa 2
            throw new RuntimeException('Ảnh vượt quá ' . intdiv($this->maxBytes, 1024 * 1024) . ' MB.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);                         // cửa 3
        if (!isset(self::TYPES[$mime])) {
            throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];                              // cửa 4
        if (!move_uploaded_file($file['tmp_name'], $this->dir . '/' . $name)) {                   // cửa 5
            throw new RuntimeException('Không lưu được ảnh.');
        }
        return $name;
    }

    public function delete(?string $name): void
    {
        if ($name !== null && $name !== '' && basename($name) === $name) {
            @unlink($this->dir . '/' . $name);
        }
    }
}
