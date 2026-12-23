# ClubHub — Source khung (Starter) cho PHPLab04 – Requirement

Bản khung này **đã chạy được** (danh sách, chi tiết, đăng nhập, admin tạo sự kiện), nhưng còn các chỗ
đánh dấu `TODO-xx` để bạn tự hoàn thành. Danh sách việc cần làm: xem **TODO.md**.

Yêu cầu PHP ≥ 8.1 và MySQL/MariaDB (XAMPP 8.1+).

## Chạy
1. phpMyAdmin → SQL → chạy `database/schema.sql` (tạo database `clubhub`).
2. Sửa `config/config.php` nếu MySQL có mật khẩu / khác cổng 3306.
3. Terminal: `cd clubhub` rồi `php -S localhost:8001 -t public` → http://localhost:8001
   hoặc copy thư mục vào `htdocs/` → http://localhost/clubhub/

Tài khoản: `admin / Admin@123`, `student / Student@123`, `binh / Student@123`.

Chức năng chưa làm sẽ hiện trang **501 — Chức năng chưa cài đặt (TODO)** hoặc thông báo `TODO-06…`.
Tìm nhanh mọi chỗ cần làm: `grep -rn "TODO-" app config` (Windows: tìm "TODO-" trong VS Code).

## Ảnh để thử upload
`sample-images/`: ảnh bìa sự kiện mẫu và `fake-image.jpg` (thực chất là file văn bản đổi đuôi .jpg,
phải bị từ chối vì finfo nhận ra kiểu thật là `text/plain`).

## Lưu ý
- Được dùng lại toàn bộ `app/core` và view có sẵn, nhưng phải hiểu và giải thích được trong report.
- Không đẩy `config/config.php` lên GitHub (đã có trong `.gitignore`).
