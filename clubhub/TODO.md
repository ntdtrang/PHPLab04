# Danh sách TODO — ClubHub (PHPLab04 – Requirement)

Làm theo thứ tự. Sau mỗi TODO, chạy lại ứng dụng và kiểm tra cột "Cách kiểm tra".
Mã quy tắc (E03, G01…) tham chiếu bảng **Business rules** trong file Requirement.

| TODO | File | Việc cần làm | Quy tắc | Cách kiểm tra |
|---|---|---|---|---|
| 01 | `config/routes.php` | Khai báo 7 route còn thiếu | R01, R02 | `GET /my-events` không còn 404; `GET /events/1/delete` → 405 |
| 02a | `app/models/Event.php` → `fromInput()` | start_at phải ở tương lai | E03 | Tạo sự kiện ngày hôm qua → lỗi dưới ô ngày |
| 02b–d | `Event.php` → `seatsLeft()`, `isFull()`, `hasStarted()` | Tính số chỗ còn, hết chỗ, đã diễn ra | E02 | Sự kiện #5 hiện "Hết chỗ"; #7 hiện "Đã diễn ra" (chọn "Tất cả") |
| 02e | `Event.php` → `capacityError()` | Sức chứa 1–1000 và ≥ số người đã đăng ký | E03, E05 | Tạo sự kiện sức chứa 0 → lỗi |
| 03a–b | `app/models/EventModel.php` → `search()` | Lọc theo loại; chỉ sự kiện sắp diễn ra khi when=upcoming | E01 | `/events` có 6 sự kiện; `?when=all` có 7; `?category=sport&when=all` có 2 |
| 03c | `EventModel.php` → `attendees()` | SELECT người đăng ký JOIN users | E06 | Làm cùng TODO-04d |
| 04a–b | `app/controllers/EventController.php` → `edit()`, `update()` | Sửa sự kiện (giữ ảnh cũ, chặn sự kiện đã diễn ra, kiểm tra sức chứa) | E04, E05 | Sửa #2 thành công; giảm sức chứa #5 xuống 1 → lỗi |
| 04c | `EventController.php` → `destroy()` | Xoá, chặn khi đã có người đăng ký | E05 | Xoá #5 → báo không thể xoá |
| 04d | `EventController.php` → `attendees()` | Trang người tham gia + doanh thu | E06 | `/events/1/attendees` (admin) |
| 04e | `EventController.php` → `guardNotStarted()` | Chặn sửa sự kiện đã diễn ra | E05 | `/events/7/edit` → báo không thể sửa |
| 05a–b | `app/services/tickets/EarlyBirdPricing.php` | Vé sớm −20% khi còn ≥ 7 ngày, sự kiện có thu phí | T02 | #1 (còn 30 ngày) có vé sớm 80.000 đ; #3 (còn 3 ngày) không có |
| 05c–d | `app/services/tickets/GroupPricing.php` | Vé nhóm −10% khi có thu phí và sức chứa ≥ 20 | T03 | #1 có vé nhóm 90.000 đ; #4 (miễn phí) chỉ có vé thường |
| 06 | `app/models/RegistrationModel.php` → `register()` | Đăng ký trong transaction + FOR UPDATE | G01, G02 | Đăng ký #1 vé sớm → /my-events hiện 80.000 đ; đăng ký lại → báo đã đăng ký; #5 → hết chỗ |
| 07 | `app/controllers/RegistrationController.php` → `cancel()` | Huỷ đăng ký, kiểm tra quyền sở hữu | G03 | Huỷ của mình được; POST huỷ của người khác → 403; huỷ sự kiện đã diễn ra → báo lỗi |

Phần **đã có sẵn** để bạn đọc và làm theo: `app/core/*` (Router, View, Controller, Model, Database, Auth, Csrf, Flash),
`EventController::index/show/create/store`, `StandardPricing`, `Tickets`, `RegistrationController::store/index`, toàn bộ view.

Khi xong tất cả TODO: `grep -rn "TODO-" app config` không còn kết quả, và mọi dòng trong Test Data Matrix của Requirement đều PASS.
