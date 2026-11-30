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

CREATE TABLE IF NOT EXISTS about_member_tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id INT UNSIGNED NOT NULL,
    project_phase ENUM('P1','P2') NOT NULL,
    task_en TEXT NOT NULL,
    task_vi TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    UNIQUE KEY uq_member_phase_sort (member_id, project_phase, sort_order),
    KEY idx_member_phase (member_id, project_phase),
    CONSTRAINT fk_about_member FOREIGN KEY (member_id) REFERENCES about_members(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO about_member_tasks (member_id, project_phase, task_en, task_vi, sort_order)
SELECT m.id, t.project_phase, t.task_en, t.task_vi, t.sort_order
FROM about_members m
JOIN (
    SELECT 'thai-bao' AS member_key, 'P1' AS project_phase, 1 AS sort_order,
           'Designed and developed the Home page (index.html) — hero section, interactive components, and overall layout.' AS task_en,
           'Thiết kế và phát triển trang chủ (index.html) — khu vực hero, các thành phần tương tác và bố cục tổng thể.' AS task_vi
    UNION ALL SELECT 'thai-bao', 'P1', 2,
           'Managed project tracking, sprint milestones, and task assignments via Jira.',
           'Quản lý tiến độ dự án, các mốc sprint và phân công nhiệm vụ cho thành viên thông qua Jira.'
    UNION ALL SELECT 'thai-bao', 'P1', 3,
           'Configured and maintained the team GitHub repository, defining the branching model and PR review guidelines.',
           'Thiết lập và quản lý kho lưu trữ GitHub của nhóm, xây dựng mô hình phân nhánh và quy chuẩn đánh giá PR.'
    UNION ALL SELECT 'thai-bao', 'P1', 4,
           'Deployed and verified the website on GitHub Pages, integrating pull requests into the develop branch.',
           'Triển khai và kiểm thử website trên GitHub Pages, tích hợp các pull request vào nhánh develop.'
    UNION ALL SELECT 'thai-bao', 'P2', 1,
           'Modularized Project 1 into project2/ using reusable PHP templates (.php & .inc includes).',
           'Mô-đun hóa Project 1 sang thư mục project2/ bằng các mẫu PHP tái sử dụng (.php và .inc).'
    UNION ALL SELECT 'thai-bao', 'P2', 2,
           'Built cookie-backed display settings persistence across all pages via preferences.php, header.inc, and nav.inc.',
           'Xây dựng cơ chế lưu cài đặt hiển thị bằng cookie xuyên suốt mọi trang qua preferences.php, header.inc và nav.inc.'
    UNION ALL SELECT 'thai-bao', 'P2', 3,
           'Refactored index.php and styles/index.css with the Job Pulse component and looping hero video assets.',
           'Tái cấu trúc index.php và styles/index.css với thành phần Job Pulse cùng video nền hero lặp vòng.'

    UNION ALL SELECT 'minh-hoang', 'P1', 1,
           'Researched industry salary benchmarks and engineered the Jobs listing page (jobs.html) with accessible filter layouts.',
           'Nghiên cứu khung lương ngành và xây dựng trang danh sách việc làm (jobs.html) với bộ lọc tương tác dễ tiếp cận.'
    UNION ALL SELECT 'minh-hoang', 'P1', 2,
           'Served as Project Coordinator, facilitating group communication, meeting schedules, and team agreements.',
           'Đảm nhiệm vai trò Điều phối viên dự án, duy trì trao đổi nhóm, sắp xếp lịch họp và văn bản thỏa thuận nhóm.'
    UNION ALL SELECT 'minh-hoang', 'P1', 3,
           'Conducted comprehensive W3C HTML5 and CSS3 code validation across all project files to guarantee compliance.',
           'Kiểm thử toàn diện tính hợp lệ W3C HTML5 và CSS3 trên mọi tập tin dự án để đảm bảo chuẩn tuân thủ.'
    UNION ALL SELECT 'minh-hoang', 'P1', 4,
           'Implemented accessible expand/collapse job detail toggles using pure CSS.',
           'Hiện thực hóa tính năng đóng/mở chi tiết công việc thân thiện tiếp cận hoàn toàn bằng CSS thuần.'
    UNION ALL SELECT 'minh-hoang', 'P2', 1,
           'Created the bilingual job dataset (database/jobs_seed.php) with English and Vietnamese listings.',
           'Tạo bộ dữ liệu tuyển dụng song ngữ Anh – Việt trong database/jobs_seed.php.'
    UNION ALL SELECT 'minh-hoang', 'P2', 2,
           'Built the job schema and query helper module (database/jobs_helpers.php) with salary-range matching and fallback seeding.',
           'Xây dựng mô-đun khởi tạo bảng và truy vấn việc làm (database/jobs_helpers.php) hỗ trợ lọc mức lương và dữ liệu dự phòng.'
    UNION ALL SELECT 'minh-hoang', 'P2', 3,
           'Integrated job table seeding into setup_portals.php and refined the search and filter UI in jobs.php.',
           'Tích hợp khởi tạo dữ liệu việc làm vào setup_portals.php và tinh chỉnh giao diện tìm kiếm, bộ lọc tại jobs.php.'

    UNION ALL SELECT 'sy-tho', 'P1', 1,
           'Engineered the comprehensive job application form structure (apply.html) using semantic HTML5 form controls and fieldsets.',
           'Xây dựng biểu mẫu ứng tuyển toàn diện (apply.html) sử dụng các phần tử biểu mẫu ngữ nghĩa HTML5 và fieldset.'
    UNION ALL SELECT 'sy-tho', 'P1', 2,
           'Served as Accessibility Specialist, auditing WCAG 2.1 AA compliance, keyboard navigation, and color contrast.',
           'Đảm nhận vai trò Chuyên viên tiếp cận Web, kiểm định chuẩn WCAG 2.1 AA, điều hướng bàn phím và độ tương phản màu sắc.'
    UNION ALL SELECT 'sy-tho', 'P1', 3,
           'Configured thorough client-side form validations, including regex pattern matching for phone numbers and postcodes.',
           'Cấu hình kiểm tra tính hợp lệ biểu mẫu phía client chi tiết, bao gồm so khớp regex cho số điện thoại và mã bưu chính.'
    UNION ALL SELECT 'sy-tho', 'P1', 4,
           'Ensured full accessibility support for assistive technologies and screen readers.',
           'Đảm bảo khả năng tương thích toàn diện cho công nghệ hỗ trợ và phần mềm đọc màn hình.'
    UNION ALL SELECT 'sy-tho', 'P2', 1,
           'Built EOI submission and server-side validation in apply.php and eoi_helpers.php with CV upload storage.',
           'Xây dựng quy trình nộp hồ sơ EOI và kiểm tra dữ liệu phía máy chủ tại apply.php và eoi_helpers.php kèm lưu trữ CV.'
    UNION ALL SELECT 'sy-tho', 'P2', 2,
           'Split applicant and HR authentication portals across auth/users.php, user_login.php, hr_login.php, and signup.php.',
           'Tách biệt cổng xác thực ứng viên và nhân sự (HR) qua auth/users.php, user_login.php, hr_login.php và signup.php.'
    UNION ALL SELECT 'sy-tho', 'P2', 3,
           'Implemented HR management and CV review tools in manage.php and hr_cv.php.',
           'Triển khai trang quản trị nhân sự và xem CV ứng viên tại manage.php và hr_cv.php.'
    UNION ALL SELECT 'sy-tho', 'P2', 4,
           'Configured database setup and seeding scripts via settings.php, database/local_setup.sql, and database/setup_portals.php.',
           'Cấu hình kết nối cơ sở dữ liệu và kịch bản khởi tạo qua settings.php, database/local_setup.sql và database/setup_portals.php.'

    UNION ALL SELECT 'anh-vu', 'P1', 1,
           'Built the Group Information section, class schedule with valid nested lists, and full member roster with student IDs.',
           'Xây dựng phần Thông tin nhóm, lịch học với danh sách lồng hợp lệ và danh sách thành viên kèm mã sinh viên.'
    UNION ALL SELECT 'anh-vu', 'P1', 2,
           'Conducted responsive design testing across multiple screen sizes and physical devices to ensure consistent presentation.',
           'Thực hiện kiểm thử responsive đa màn hình và trên thiết bị vật lý để đảm bảo hiển thị đồng nhất.'
    UNION ALL SELECT 'anh-vu', 'P1', 3,
           'Sourced, formatted, and optimized team media, member quotes, and the Fun Facts summary data table.',
           'Thu thập, định dạng và tối ưu hóa hình ảnh nhóm, trích dẫn thành viên và bảng tổng hợp Fun Facts.'
    UNION ALL SELECT 'anh-vu', 'P1', 4,
           'Implemented sticky sidebar navigation, hover micro-interactions, and pure CSS layout refinements.',
           'Thiết lập thanh điều hướng sidebar cố định (sticky), các vi tương tác hover và tinh chỉnh layout bằng CSS thuần.'
    UNION ALL SELECT 'anh-vu', 'P2', 1,
           'Engineered the dynamic about.php page powered by MySQL and reusable PHP includes.',
           'Xây dựng trang động about.php kết nối MySQL cùng các thành phần PHP tái sử dụng.'
    UNION ALL SELECT 'anh-vu', 'P2', 2,
           'Designed the MySQL about_members and about_member_tasks 1NF schema and PDO auto-seeding helper in database/about_helpers.php.',
           'Thiết kế lược đồ chuẩn 1NF about_members và about_member_tasks cùng bộ hàm PDO tại database/about_helpers.php.'
    UNION ALL SELECT 'anh-vu', 'P2', 3,
           'Integrated bilingual Project 1 and Project 2 member contribution rendering from the database.',
           'Tích hợp hiển thị song ngữ đóng góp Project 1 và Project 2 của từng thành viên từ cơ sở dữ liệu.'
    UNION ALL SELECT 'anh-vu', 'P2', 4,
           'Maintained WCAG 2.1 AA accessibility compliance, dark mode support, and responsive CSS architecture.',
           'Duy trì chuẩn tiếp cận WCAG 2.1 AA, hỗ trợ chế độ tối và kiến trúc CSS đáp ứng đa thiết bị.'
) t ON m.member_key = t.member_key;

CREATE TABLE IF NOT EXISTS about_fun_facts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_key VARCHAR(40) NOT NULL UNIQUE,
    member_name VARCHAR(100) NOT NULL,
    hometown_en VARCHAR(100) NOT NULL,
    hometown_vi VARCHAR(100) NOT NULL,
    dream_role_en VARCHAR(120) NOT NULL,
    dream_role_vi VARCHAR(120) NOT NULL,
    favorite_tech VARCHAR(120) NOT NULL,
    hobbies_en VARCHAR(160) NOT NULL,
    hobbies_vi VARCHAR(160) NOT NULL,
    sort_order TINYINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO about_fun_facts (
    member_key, member_name, hometown_en, hometown_vi,
    dream_role_en, dream_role_vi, favorite_tech,
    hobbies_en, hobbies_vi, sort_order
) VALUES
(
    'thai-bao',
    'Thai Bao Nguyen',
    'Hai Duong',
    'Hải Dương',
    'Full-stack Lead',
    'Trưởng nhóm Full-stack',
    'React & Spring Boot',
    'Gaming & Coding',
    'Chơi game & Lập trình',
    1
),
(
    'minh-hoang',
    'Minh Hoang Bui',
    'Hai Phong',
    'Hải Phòng',
    'AI Engineer',
    'Kỹ sư Trí tuệ nhân tạo (AI)',
    'Python & React',
    'Music & Football',
    'Âm nhạc & Bóng đá',
    2
),
(
    'sy-tho',
    'Sy Tho Nguyen',
    'Nghe An',
    'Nghệ An',
    'Backend Engineer',
    'Kỹ sư Backend',
    'Java & Node.js',
    'Chess & LeetCode',
    'Cờ vua & Thuật toán (LeetCode)',
    3
),
(
    'anh-vu',
    'Anh Vu Duong',
    'Ha Tinh',
    'Hà Tĩnh',
    'UI/UX Developer',
    'Lập trình viên UI/UX',
    'HTML5/CSS3 & Vite',
    'Gaming & Football',
    'Chơi game & Bóng đá',
    4
);
