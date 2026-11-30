-- Run as an administrator in phpMyAdmin's SQL tab or MySQL Workbench.
-- This leaves the existing root password unchanged.
CREATE DATABASE IF NOT EXISTS t1_health CHARACTER SET utf8mb4;
CREATE USER IF NOT EXISTS 't1_local'@'localhost' IDENTIFIED BY '';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, REFERENCES
ON t1_health.* TO 't1_local'@'localhost';
-- If t1_local already exists, this script does not reset its password.

USE t1_health;
SET NAMES utf8mb4;

-- Replace legacy non-1NF table with normalized 1NF parent table about_members.
DROP TABLE IF EXISTS about_contributions;

CREATE TABLE IF NOT EXISTS about_members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_key VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    role_en VARCHAR(120) NOT NULL,
    role_vi VARCHAR(120) NOT NULL,
    assigned_page_en VARCHAR(120) NOT NULL,
    assigned_page_vi VARCHAR(120) NOT NULL,
    quote_vi TEXT NOT NULL,
    quote_en TEXT NOT NULL,
    is_highlighted TINYINT(1) NOT NULL DEFAULT 0,
    sort_order TINYINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO about_members (
    member_key, full_name, student_id, role_en, role_vi,
    assigned_page_en, assigned_page_vi,
    quote_vi, quote_en, is_highlighted, sort_order
) VALUES
(
    'thai-bao',
    'Thai Bao Nguyen',
    '104848806',
    'Team Leader & Project Manager',
    'Trưởng nhóm & Quản lý dự án',
    'index.php — Home & Display Preferences',
    'index.php — Trang chủ & Cài đặt hiển thị',
    '“Làm leader không phải là đứng trước chỉ đường, mà là đứng sau đảm bảo không ai bị bỏ lại.”',
    '“Being a leader isn’t about standing in front pointing the way — it’s about standing behind to ensure no one is left behind.”',
    0,
    1
),
(
    'minh-hoang',
    'Minh Hoang Bui',
    '106208127',
    'Project Coordinator & Code Validator',
    'Điều phối viên dự án & Kiểm duyệt mã nguồn',
    'jobs.php — Job Listings & Database',
    'jobs.php — Danh sách việc làm & CSDL',
    '“Một trang web tốt không chỉ đẹp mắt — nó còn phải đúng và có ý nghĩa với người dùng.”',
    '“A great website isn’t merely beautiful — it must be accurate and meaningful to the people who use it.”',
    0,
    2
),
(
    'sy-tho',
    'Sy Tho Nguyen',
    '105705546',
    'Accessibility Specialist',
    'Chuyên viên tiếp cận Web (Accessibility)',
    'apply.php & manage.php — EOI & HR Portal',
    'apply.php & manage.php — Ứng tuyển & Cổng HR',
    '“Một biểu mẫu chuẩn xác và mượt mà chính là sự tôn trọng thiết thực nhất đối với thời gian của người dùng.”',
    '“A precise and frictionless form is the most tangible way to respect our users’ time.”',
    0,
    3
),
(
    'anh-vu',
    'Anh Vu Duong',
    '106404734',
    'Frontend Developer & Responsive Tester',
    'Lập trình viên Frontend & Kiểm thử giao diện',
    'about.php — About Us & Team Database',
    'about.php — Giới thiệu & CSDL Nhóm',
    '“Không có lỗi nào không sửa được, chỉ có code chưa commit đủ nhiều.”',
    '“There is no unfixable bug — only code that hasn’t been committed enough.”',
    1,
    4
);
