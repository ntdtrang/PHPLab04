-- ClubHub — Sự kiện CLB sinh viên (PHPLab04 – Requirement, ĐÁP ÁN)
CREATE DATABASE IF NOT EXISTS clubhub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clubhub;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  full_name     VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE events (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(150) NOT NULL,
  description  TEXT NOT NULL,
  category     VARCHAR(20)  NOT NULL,          -- academic | sport | art | volunteer
  location     VARCHAR(150) NOT NULL,
  start_at     DATETIME NOT NULL,
  capacity     INT UNSIGNED NOT NULL,
  price        INT UNSIGNED NOT NULL DEFAULT 0, -- giá vé gốc (đồng), 0 = miễn phí
  image        VARCHAR(100) NULL,
  created_by   INT UNSIGNED NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_events_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Mỗi sinh viên đăng ký một sự kiện tối đa 1 lần (UNIQUE).
-- price_paid lưu giá TẠI THỜI ĐIỂM đăng ký (do class TicketPricing tính).
CREATE TABLE registrations (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id    INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NOT NULL,
  pricing     VARCHAR(20)  NOT NULL,           -- standard | early | group ...
  price_paid  INT UNSIGNED NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_event_user (event_id, user_id),
  CONSTRAINT fk_reg_event FOREIGN KEY (event_id) REFERENCES events(id),
  CONSTRAINT fk_reg_user  FOREIGN KEY (user_id)  REFERENCES users(id)
) ENGINE=InnoDB;

-- admin / Admin@123 (admin) — student / Student@123 (user) — binh / Student@123 (user)
INSERT INTO users (username, email, full_name, password_hash, role) VALUES
 ('admin',   'admin@clubhub.local',   'Ban điều hành CLB', '$2y$10$OtTZQpnIwc0XB6fdDQa4P.fhbCoRJLh087rhg7.c.qvTO3MC1fvoS', 'admin'),
 ('student', 'student@clubhub.local', 'Nguyễn Văn An',     '$2y$10$KoZRav1uYTsw9A76guL5MO299B2oR4S2dI919ZTijbfml8nh7m0wq', 'user'),
 ('binh',    'binh@clubhub.local',    'Trần Thị Bình',     '$2y$10$KoZRav1uYTsw9A76guL5MO299B2oR4S2dI919ZTijbfml8nh7m0wq', 'user');

-- Ngày tổ chức tính theo NOW() để dữ liệu mẫu luôn "sắp diễn ra" dù import lúc nào.
INSERT INTO events (title, description, category, location, start_at, capacity, price, image, created_by) VALUES
 ('Hackathon 24h: Ứng dụng cho trường học', 'Lập đội 3–4 người, xây dựng sản phẩm trong 24 giờ. Có mentor và giải thưởng.', 'academic', 'Hội trường A', DATE_ADD(DATE(NOW()), INTERVAL 30 DAY) + INTERVAL 8 HOUR, 60, 100000, 'hackathon.jpg', 1),
 ('Giải bóng đá khoa CNTT', 'Giải giao hữu giữa các lớp. Mỗi người đăng ký sẽ được xếp đội.', 'sport', 'Sân bóng KTX', DATE_ADD(DATE(NOW()), INTERVAL 10 DAY) + INTERVAL 16 HOUR, 40, 50000, 'football.jpg', 1),
 ('Đêm nhạc acoustic cuối kỳ', 'Đêm nhạc của CLB Guitar: hát cùng nhau sau mùa thi.', 'art', 'Sân trường', DATE_ADD(DATE(NOW()), INTERVAL 3 DAY) + INTERVAL 19 HOUR, 150, 30000, 'music.jpg', 1),
 ('Ngày hội hiến máu tình nguyện', 'Hiến máu nhân đạo cùng Đoàn trường. Có giấy chứng nhận.', 'volunteer', 'Nhà thi đấu', DATE_ADD(DATE(NOW()), INTERVAL 14 DAY) + INTERVAL 7 HOUR, 200, 0, 'volunteer.jpg', 1),
 ('Workshop Git & GitHub cho người mới', 'Thực hành branch, pull request và giải quyết conflict.', 'academic', 'Phòng Lab 3', DATE_ADD(DATE(NOW()), INTERVAL 5 DAY) + INTERVAL 14 HOUR, 2, 20000, 'workshop.jpg', 1),
 ('Giải cờ vua mở rộng', 'Thi đấu hệ Thuỵ Sĩ 5 vòng, thời gian 15 phút mỗi bên.', 'sport', 'Thư viện tầng 2', DATE_ADD(DATE(NOW()), INTERVAL 21 DAY) + INTERVAL 8 HOUR, 32, 0, 'chess.jpg', 1),
 ('Talkshow định hướng nghề nghiệp IT', 'Gặp gỡ cựu sinh viên đang làm tại các công ty phần mềm.', 'academic', 'Hội trường B', DATE_SUB(DATE(NOW()), INTERVAL 2 DAY) + INTERVAL 9 HOUR, 100, 0, 'career.jpg', 1);

-- Sự kiện #5 (Workshop Git) có sức chứa 2 và đã có 2 người: dùng để kiểm thử "hết chỗ".
-- Sự kiện #7 đã diễn ra: không đăng ký / huỷ được nữa.
INSERT INTO registrations (event_id, user_id, pricing, price_paid) VALUES
 (5, 1, 'standard', 20000),
 (5, 3, 'standard', 20000),
 (7, 2, 'standard', 0);
