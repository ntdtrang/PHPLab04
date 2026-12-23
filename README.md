# PHPLab04 — OOP, MVC và Routing

## 1A. MiniShop MVC (`minishop-mvc/`)

Cửa hàng nhỏ viết bằng PHP thuần theo mô hình MVC: front controller, Router tự viết,
Controller/Model/Entity, đăng nhập và phân quyền, giỏ hàng, đặt hàng (interface PaymentMethod).

### Yêu cầu
PHP >= 8.1, MySQL/MariaDB (XAMPP 8.1+ là đủ).

### Cài đặt
1. phpMyAdmin → tab SQL → dán toàn bộ `minishop-mvc/database/schema.sql` → Go (tạo database `minishop_mvc`).
2. Copy `minishop-mvc/config/config.example.php` thành `minishop-mvc/config/config.php`, sửa thông tin MySQL nếu cần
   (file này đã nằm trong `.gitignore`, không được đẩy lên GitHub).

### Cách chạy
- Cách A (terminal):
  ```
  cd minishop-mvc
  php -S localhost:8000 -t public
  ```
  Mở http://localhost:8000
- Cách B (XAMPP): đặt thư mục `minishop-mvc` vào `htdocs/`, Start Apache và MySQL,
  mở http://localhost/minishop-mvc/ (cần mod_rewrite và `AllowOverride All`, mặc định của XAMPP).

### Tài khoản mẫu
- `admin / Admin@123` (quản trị)
- `student / Student@123` (người dùng thường)

### Thử nhanh
- `php minishop-mvc/tests/product_entity_check.php` — kiểm tra entity Product không cần web server.
- `/products/999` → 404, `/products/1/delete` → 405, `/config/config.php` → 404.

## 1B. ClubHub
Sẽ bổ sung.