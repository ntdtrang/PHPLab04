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

## 1B. ClubHub — Quản lý sự kiện CLB sinh viên

Ứng dụng PHP thuần theo mô hình MVC: front controller, Router tự viết, Model dùng PDO,
entity `Event` có kiểm tra dữ liệu, loại vé theo interface `TicketPricing`, đăng ký vé trong transaction.

### Yêu cầu
- PHP >= 8.1, MySQL/MariaDB (đã thử với XAMPP: PHP 8.2, MariaDB 10.4)

### Cài đặt và chạy

#### 1. Tạo database
Mở phpMyAdmin → Import → chọn `database/schema.sql` (tạo database `clubhub` và dữ liệu mẫu).

#### 2. Tạo file cấu hình
`config/config.php` **không nằm trên GitHub** (chứa mật khẩu DB). Sao chép file mẫu rồi sửa nếu cần:

```
copy config\config.example.php config\config.php
```

#### 3a. Chạy bằng PHP built-in server
```
cd clubhub
php -S localhost:8001 -t public
```
Mở http://localhost:8001

#### 3b. Chạy bằng XAMPP
Đặt thư mục `clubhub` trong `htdocs` (hoặc tạo junction `mklink /J C:\xampp\htdocs\clubhub <đường dẫn clubhub>`),
bật Apache và MySQL, mở http://localhost/clubhub/ .
File `.htaccess` ở thư mục gốc chuyển mọi request vào `public/`, nên `config/`, `app/`, `database/` không truy cập được từ web.

### Tài khoản mẫu
| Username | Mật khẩu | Vai trò |
|---|---|---|
| admin | Admin@123 | admin |
| student | Student@123 | user |
| binh | Student@123 | user |

### Cấu trúc
```
public/        web root: index.php (front controller), assets/, uploads/
app/core/      Router, Controller, Model, Database, Auth, Csrf, Flash, View
app/models/    Event (entity), EventModel, RegistrationModel, User, UserModel
app/services/  ImageUploader, tickets/ (TicketPricing + 3 loại vé)
config/        routes.php, config.example.php
database/      schema.sql
tests/         kiểm tra nhanh bằng terminal
sample-images/ ảnh mẫu (có fake-image.jpg để thử upload sai định dạng)
```

### Quy tắc chính
- Vé sớm giảm 20% khi còn từ 7 ngày trở lên; vé nhóm giảm 10% khi sự kiện có từ 20 chỗ; sự kiện miễn phí chỉ có vé thường.
- Đăng ký chạy trong transaction với `SELECT ... FOR UPDATE`; giá đã trả lưu ở cột `price_paid`.
- Không sửa sự kiện đã diễn ra, không giảm sức chứa dưới số đã đăng ký, không xoá sự kiện đã có người đăng ký.
- Chỉ chủ đăng ký mới huỷ được đăng ký của mình (403 nếu không phải).
- Form ghi dữ liệu đều có CSRF token; truy vấn dùng prepared statement.

### Kiểm tra nhanh
```
php tests/event_check.php
```