-- =====================================================================
-- T1 Health & Wellness — COS10026 Project 2 — full database
-- Database: t1_health (MySQL / MariaDB, utf8mb4)
--
-- HOW TO IMPORT (XAMPP):
--   phpMyAdmin > Import > choose this file > Go
--   (or the SQL tab: paste everything and run it as root).
-- The file creates the database, the local account used by settings.php
-- (t1_local, empty password) and all eight tables with their data.
-- Importing again REPLACES the tables below (DROP TABLE), so earlier test data is lost.
--
-- Login for manage.php (HR portal):  admin / admin
-- Extra HR accounts: t1healthhr1 ... t1healthhr5 (password = username)
--
-- TODO (team): after changing data (e.g. Project 2 contributions in about_member_tasks),
-- export again from phpMyAdmin (t1_health > Export > SQL) and save over this file
-- so the submitted SQL matches the site.
-- All passwords are stored as password_hash() values, never as plain text.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS t1_health CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Account used by settings.php ($user = 't1_local', $password = '').
-- If your MySQL does not allow CREATE USER, skip these two lines and set $user = 'root' in settings.php.
CREATE USER IF NOT EXISTS 't1_local'@'localhost' IDENTIFIED BY '';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, REFERENCES ON t1_health.* TO 't1_local'@'localhost';

USE t1_health;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS about_member_tasks, about_fun_facts, about_members, about, about_contributions, eoi, jobs, users, hr_users, app_migrations;

-- ---------------------------------------------------------------------
-- users: job seeker accounts (signup.php). Empty at first.
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- hr_users: HR accounts that can open manage.php. admin / admin is required by the assignment.
-- ---------------------------------------------------------------------
CREATE TABLE hr_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO hr_users (username, password_hash) VALUES
  ('admin', '$2y$10$lJCZcdFxdx3HQAAyEigghOGMvbSghnKyjztgfHU/N2cCQy8o0uk62'),
  ('t1healthhr1', '$2y$10$p5zHTXxGvF.bQAeh2l0mpORwTB8G.7dj.jRejIaaLUbZsxH7t95PC'),
  ('t1healthhr2', '$2y$10$GbyHZchgi3B1KgHuhDHD/ut6kt9h0g0Bs0j7nczfW8MryiCYB8gWi'),
  ('t1healthhr3', '$2y$10$ohGb6WHl5i8sUzgVGF/ukuRfyNCw9J8Lzek3B0ouOOjWywj8MoBNy'),
  ('t1healthhr4', '$2y$10$UTXLfMCZo4JPUPUW.Ss6fetSC7RkkCQTIikSk29LK7IiEsgbUQEsK'),
  ('t1healthhr5', '$2y$10$EBBlB7YJniOLw6w5aWUA0OstYza4QyfNAHJ1Y412dBH.Q6WbnNznm');

-- ---------------------------------------------------------------------
-- jobs: the open positions shown on jobs.php (data from database/jobs_seed.php).
-- ---------------------------------------------------------------------
CREATE TABLE jobs (
  reference CHAR(5) NOT NULL PRIMARY KEY,
  title_en VARCHAR(120) NOT NULL,
  title_vi VARCHAR(120) NOT NULL,
  company_en VARCHAR(120) NOT NULL,
  company_vi VARCHAR(120) NOT NULL,
  place_en VARCHAR(80) NOT NULL,
  place_vi VARCHAR(80) NOT NULL,
  category_en VARCHAR(120) NOT NULL DEFAULT '',
  category_vi VARCHAR(120) NOT NULL DEFAULT '',
  description_en TEXT NULL,
  description_vi TEXT NULL,
  reports_to_en VARCHAR(120) NOT NULL DEFAULT '',
  reports_to_vi VARCHAR(120) NOT NULL DEFAULT '',
  salary_display_en VARCHAR(80) NOT NULL DEFAULT '',
  salary_display_vi VARCHAR(80) NOT NULL DEFAULT '',
  salary_min INT UNSIGNED NULL DEFAULT NULL,
  salary_max INT UNSIGNED NULL DEFAULT NULL,
  location_key VARCHAR(20) NOT NULL DEFAULT '',
  job_type_key VARCHAR(20) NOT NULL DEFAULT '',
  experience_key VARCHAR(20) NOT NULL DEFAULT '',
  experience_years TINYINT UNSIGNED NOT NULL DEFAULT 0,
  experience_en VARCHAR(80) NOT NULL DEFAULT '',
  experience_vi VARCHAR(80) NOT NULL DEFAULT '',
  responsibilities_json LONGTEXT NULL,
  requirements_json LONGTEXT NULL,
  benefits_json LONGTEXT NULL,
  apply_position VARCHAR(30) NOT NULL DEFAULT '',
  sort_order TINYINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO jobs (reference, title_en, title_vi, company_en, company_vi, place_en, place_vi, category_en, category_vi, description_en, description_vi, reports_to_en, reports_to_vi, salary_display_en, salary_display_vi, salary_min, salary_max, location_key, job_type_key, experience_key, experience_years, experience_en, experience_vi, responsibilities_json, requirements_json, benefits_json, apply_position, sort_order) VALUES
  ('DHS02', 'Digital Health Support Specialist', 'Chuyên viên hỗ trợ sức khỏe số', 'T1 Health & Wellness', 'T1 Sức khỏe & Wellness', 'Ho Chi Minh City, Vietnam', 'Thành phố Hồ Chí Minh, Việt Nam', 'Customer Support | Full-time', 'Hỗ trợ khách hàng | Toàn thời gian', 'Assist users with online patient platforms and appointment booking systems, resolving common technical or account-related issues.', 'Hỗ trợ người dùng các nền tảng bệnh nhân trực tuyến và hệ thống đặt lịch, giải quyết các vấn đề kỹ thuật hoặc tài khoản thường gặp.', 'Customer Support Manager', 'Quản lý hỗ trợ khách hàng', '$720 - $1,120 USD / month', '$720 - $1,120 USD / tháng', 720, 1120, 'hcm', 'support', 'none', 0, 'No experience', 'Không yêu cầu kinh nghiệm', '{"en":["Assist users with accessing and navigating online platforms.","Guide users through appointment booking and account management.","Respond to enquiries and coordinate reported issues with technical teams.","Maintain professional and helpful communication."],"vi":["Hỗ trợ người dùng truy cập và sử dụng các nền tảng trực tuyến.","Hướng dẫn người dùng đặt lịch và quản lý tài khoản.","Phản hồi thắc mắc và phối hợp vấn đề với đội ngũ kỹ thuật.","Duy trì giao tiếp chuyên nghiệp và hữu ích."]}', '{"en":["Strong communication and problem-solving skills.","Basic computer and digital platform skills.","Patience and a customer-focused attitude.","Ability to explain technical steps clearly.","Previous customer support experience is desirable."],"vi":["Kỹ năng giao tiếp và giải quyết vấn đề tốt.","Kỹ năng máy tính và nền tảng số cơ bản.","Kiên nhẫn và thái độ hướng đến khách hàng.","Có khả năng giải thích rõ ràng các bước kỹ thuật.","Ưu tiên có kinh nghiệm hỗ trợ khách hàng."]}', '{"en":[],"vi":[]}', 'support-specialist', 1),
  ('UXD04', 'Healthcare UX/UI Designer', 'Nhà thiết kế UX/UI chăm sóc sức khỏe', 'Vinmec Digital Health', 'Vinmec Sức khỏe số', 'Hanoi, Vietnam', 'Hà Nội, Việt Nam', 'Product Design | Full-time', 'Thiết kế sản phẩm | Toàn thời gian', 'Create intuitive and accessible interfaces that help patients find health information and manage appointments with ease.', 'Tạo giao diện trực quan và dễ tiếp cận giúp bệnh nhân tìm thông tin sức khỏe và quản lý lịch hẹn dễ dàng.', 'Head of Product Design', 'Trưởng bộ phận thiết kế sản phẩm', '$1,200 - $2,000 USD / month', '$1,200 - $2,000 USD / tháng', 1200, 2000, 'hanoi', 'design', '2-years', 2, '2 years', '2 năm', '{"en":["Design interfaces for patient platforms and booking systems.","Create wireframes, prototypes and user journey maps.","Conduct user research and collaborate with product teams.","Ensure designs are consistent, accessible and user-friendly."],"vi":["Thiết kế giao diện cho nền tảng bệnh nhân và hệ thống đặt lịch.","Tạo wireframe, nguyên mẫu và bản đồ hành trình người dùng.","Nghiên cứu người dùng và phối hợp với các đội ngũ sản phẩm.","Đảm bảo thiết kế nhất quán, dễ tiếp cận và thân thiện."]}', '{"en":["Knowledge of UI\\/UX design principles.","Familiarity with tools such as Figma.","Understanding of responsive web design and accessibility.","Strong visual communication and problem-solving skills.","A portfolio is desirable."],"vi":["Kiến thức về nguyên tắc thiết kế UI\\/UX.","Quen thuộc với các công cụ như Figma.","Hiểu về thiết kế web đáp ứng và khả năng tiếp cận.","Kỹ năng giao tiếp trực quan và giải quyết vấn đề tốt.","Ưu tiên có hồ sơ năng lực."]}', '{"en":[],"vi":[]}', 'designer', 2),
  ('DHD05', 'Digital Health Software Developer', 'Lập trình viên phần mềm sức khỏe số', 'FPT Smart Healthcare', 'FPT Chăm sóc sức khỏe thông minh', 'Da Nang, Vietnam', 'Đà Nẵng, Việt Nam', 'Software Development | Full-time', 'Phát triển phần mềm | Toàn thời gian', 'Build and maintain reliable, user-friendly software for patient platforms, appointment systems and health information websites.', 'Xây dựng và duy trì phần mềm đáng tin cậy, thân thiện cho nền tảng bệnh nhân, hệ thống đặt lịch và website thông tin sức khỏe.', 'Engineering Manager', 'Quản lý kỹ thuật', '$1,800 - $3,000 USD / month', '$1,800 - $3,000 USD / tháng', 1800, 3000, 'danang', 'development', '8-years', 8, '8 years', '8 năm', '{"en":["Develop and maintain digital healthcare platform features.","Write clean, maintainable and well-tested code.","Collaborate with designers, analysts and developers.","Resolve bugs and follow security and data protection practices."],"vi":["Phát triển và duy trì các tính năng nền tảng chăm sóc sức khỏe số.","Viết mã sạch, dễ bảo trì và được kiểm thử kỹ.","Phối hợp với nhà thiết kế, chuyên viên phân tích và lập trình viên.","Khắc phục lỗi và tuân thủ các quy trình bảo mật, bảo vệ dữ liệu."]}', '{"en":["Knowledge of JavaScript, Python or Java.","Understanding of web development fundamentals.","Familiarity with databases and APIs is an advantage.","Strong logical thinking and problem-solving skills.","Ability to learn new technologies."],"vi":["Kiến thức về JavaScript, Python hoặc Java.","Hiểu các nền tảng phát triển web.","Biết về cơ sở dữ liệu và API là một lợi thế.","Tư duy logic và kỹ năng giải quyết vấn đề tốt.","Có khả năng học công nghệ mới."]}', '{"en":[],"vi":[]}', 'developer', 3),
  ('QAT06', 'Healthcare Quality Assurance Tester', 'Kiểm thử đảm bảo chất lượng chăm sóc sức khỏe', 'Medlatec Digital', 'Medlatec Số', 'Hanoi, Vietnam', 'Hà Nội, Việt Nam', 'Quality Assurance | Full-time', 'Đảm bảo chất lượng | Toàn thời gian', 'Test digital healthcare services and appointment workflows to identify issues before release and provide a reliable user experience.', 'Kiểm thử dịch vụ chăm sóc sức khỏe số và quy trình đặt lịch để phát hiện lỗi trước khi phát hành.', 'QA Lead', 'Trưởng nhóm đảm bảo chất lượng', '$880 - $1,520 USD / month', '$880 - $1,520 USD / tháng', 880, 1520, 'hanoi', 'qa', '1-year', 1, '1 year', '1 năm', '{"en":["Test website features and healthcare workflows.","Create and execute test cases from requirements.","Document defects and perform regression testing.","Work with developers to verify fixes."],"vi":["Kiểm thử tính năng website và quy trình chăm sóc sức khỏe.","Tạo và thực hiện các trường hợp kiểm thử từ yêu cầu.","Ghi nhận lỗi và thực hiện kiểm thử hồi quy.","Phối hợp với lập trình viên để xác nhận bản sửa lỗi."]}', '{"en":["Understanding of software testing fundamentals.","Ability to follow procedures and document results.","Strong attention to detail and analytical skills.","Bug-tracking experience is an advantage.","Basic knowledge of web applications."],"vi":["Hiểu các nền tảng kiểm thử phần mềm.","Có khả năng tuân thủ quy trình và ghi nhận kết quả.","Chú ý đến chi tiết và kỹ năng phân tích tốt.","Có kinh nghiệm theo dõi lỗi là một lợi thế.","Kiến thức cơ bản về ứng dụng web."]}', '{"en":[],"vi":[]}', 'qa-tester', 4),
  ('HDA03', 'Health Data Analyst', 'Chuyên viên phân tích dữ liệu sức khỏe', 'VNG HealthTech', 'VNG HealthTech', 'Ho Chi Minh City, Vietnam', 'Thành phố Hồ Chí Minh, Việt Nam', 'Data Analytics | Full-time', 'Phân tích dữ liệu | Toàn thời gian', 'Analyse digital healthcare data to identify trends, evaluate service performance and support data-driven decisions responsibly.', 'Phân tích dữ liệu chăm sóc sức khỏe số để nhận diện xu hướng, đánh giá hiệu quả dịch vụ và hỗ trợ quyết định dựa trên dữ liệu.', 'Data Analytics Manager', 'Quản lý phân tích dữ liệu', '$1,400 - $2,400 USD / month', '$1,400 - $2,400 USD / tháng', 1400, 2400, 'hcm', 'analytics', '5-years', 5, '5 years', '5 năm', '{"en":["Analyse platform usage and appointment booking records.","Prepare reports, dashboards and visualisations.","Monitor performance and identify opportunities for improvement.","Check data quality and follow privacy requirements."],"vi":["Phân tích việc sử dụng nền tảng và hồ sơ đặt lịch.","Chuẩn bị báo cáo, bảng điều khiển và hình ảnh trực quan.","Theo dõi hiệu suất và xác định cơ hội cải thiện.","Kiểm tra chất lượng dữ liệu và tuân thủ yêu cầu về quyền riêng tư."]}', '{"en":["Basic knowledge of data analysis and statistics.","Microsoft Excel experience; SQL or visualisation tools are an advantage.","Strong analytical thinking and attention to detail.","Ability to communicate findings clearly.","Understanding of data privacy is desirable."],"vi":["Kiến thức cơ bản về phân tích dữ liệu và thống kê.","Kinh nghiệm Microsoft Excel; biết SQL hoặc công cụ trực quan hóa là một lợi thế.","Tư duy phân tích và chú ý đến chi tiết tốt.","Có khả năng trình bày phát hiện rõ ràng.","Ưu tiên hiểu về quyền riêng tư dữ liệu."]}', '{"en":[],"vi":[]}', 'data-analyst', 5),
  ('HCW01', 'Healthcare Content Writer', 'Biên tập viên nội dung chăm sóc sức khỏe', 'eDoctor Vietnam', 'eDoctor Việt Nam', 'Can Tho, Vietnam', 'Cần Thơ, Việt Nam', 'Content Writing | Full-time', 'Viết nội dung | Toàn thời gian', 'We are looking for a Healthcare Content Writer to create clear, engaging and reliable health-related content for our digital health information websites. The successful candidate will help users understand health topics through accessible and well-organised digital content.', 'Chúng tôi tìm kiếm biên tập viên nội dung chăm sóc sức khỏe để tạo nội dung rõ ràng, hấp dẫn và đáng tin cậy cho các website thông tin sức khỏe số.', 'Content Manager', 'Quản lý nội dung', 'Negotiable', 'Thỏa thuận', NULL, NULL, 'cantho', 'content', '3-years', 3, '3 years', '3 năm', '{"en":["Research and write health-related articles and educational content.","Review content for clarity, accuracy and readability.","Collaborate with healthcare professionals and the digital content team.","Update existing website content when information needs revision.","Follow content guidelines and maintain consistent writing standards."],"vi":["Nghiên cứu và viết bài báo sức khỏe cùng nội dung giáo dục.","Kiểm tra nội dung về tính rõ ràng, chính xác và dễ đọc.","Phối hợp với chuyên gia chăm sóc sức khỏe và đội ngũ nội dung số.","Cập nhật nội dung website khi thông tin cần chỉnh sửa.","Tuân thủ hướng dẫn nội dung và duy trì tiêu chuẩn viết nhất quán."]}', '{"en":["Strong written communication and research skills.","Excellent attention to detail.","Ability to explain complex information in simple language.","Understanding of health and wellness topics.","Experience in content writing or health communication is an advantage."],"vi":["Kỹ năng viết và nghiên cứu tốt.","Chú ý xuất sắc đến chi tiết.","Có khả năng giải thích thông tin phức tạp bằng ngôn ngữ đơn giản.","Hiểu về các chủ đề sức khỏe và thể chất.","Có kinh nghiệm viết nội dung hoặc truyền thông sức khỏe là một lợi thế."]}', '{"en":["Health, dental, and vision insurance","Retirement savings plan","Paid time off and holidays","Professional development opportunities","Flexible work arrangements"],"vi":["Bảo hiểm sức khỏe, nha khoa và thị lực","Kế hoạch tiết kiệm hưu trí","Nghỉ phép và ngày lễ có lương","Cơ hội phát triển chuyên môn","Thỏa thuận làm việc linh hoạt"]}', 'content-writer', 6);

-- ---------------------------------------------------------------------
-- about_members: one row per team member (name, student ID, role, page, quote) shown on about.php.
-- ---------------------------------------------------------------------
CREATE TABLE about_members (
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
INSERT INTO about_members (id, member_key, full_name, student_id, role_en, role_vi, assigned_page_en, assigned_page_vi, quote_vi, quote_en, is_highlighted, sort_order) VALUES
  (1, 'thai-bao', 'Thai Bao Nguyen', '104848806', 'Team Leader & Project Manager', 'Trưởng nhóm & Quản lý dự án', 'index.php — Home & Display Preferences', 'index.php — Trang chủ & Cài đặt hiển thị', '“Làm leader không phải là đứng trước chỉ đường, mà là đứng sau đảm bảo không ai bị bỏ lại.”', '“Being a leader isn’t about standing in front pointing the way — it’s about standing behind to ensure no one is left behind.”', 0, 1),
  (2, 'minh-hoang', 'Minh Hoang Bui', '106208127', 'Project Coordinator & Code Validator', 'Điều phối viên dự án & Kiểm duyệt mã nguồn', 'jobs.php — Job Listings & Database', 'jobs.php — Danh sách việc làm & CSDL', '“Một trang web tốt không chỉ đẹp mắt — nó còn phải đúng và có ý nghĩa với người dùng.”', '“A great website isn’t merely beautiful — it must be accurate and meaningful to the people who use it.”', 0, 2),
  (3, 'sy-tho', 'Sy Tho Nguyen', '105705546', 'Accessibility Specialist', 'Chuyên viên tiếp cận Web (Accessibility)', 'apply.php & manage.php — EOI & HR Portal', 'apply.php & manage.php — Ứng tuyển & Cổng HR', '“Một biểu mẫu chuẩn xác và mượt mà chính là sự tôn trọng thiết thực nhất đối với thời gian của người dùng.”', '“A precise and frictionless form is the most tangible way to respect our users’ time.”', 0, 3),
  (4, 'anh-vu', 'Anh Vu Duong', '106404734', 'Frontend Developer & Responsive Tester', 'Lập trình viên Frontend & Kiểm thử giao diện', 'about.php — About Us & Team Database', 'about.php — Giới thiệu & CSDL Nhóm', '“Không có lỗi nào không sửa được, chỉ có code chưa commit đủ nhiều.”', '“There is no unfixable bug — only code that hasn’t been committed enough.”', 1, 4);

-- ---------------------------------------------------------------------
-- about_member_tasks: one row per contribution (P1 = Project 1, P2 = Project 2), linked to about_members.id.
-- ---------------------------------------------------------------------
CREATE TABLE about_member_tasks (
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
INSERT INTO about_member_tasks (id, member_id, project_phase, task_en, task_vi, sort_order) VALUES
  (1, 1, 'P1', 'Designed and developed the Home page (index.html) — hero section, interactive components, and overall layout.', 'Thiết kế và phát triển trang chủ (index.html) — khu vực hero, các thành phần tương tác và bố cục tổng thể.', 1),
  (2, 1, 'P1', 'Managed project tracking, sprint milestones, and task assignments via Jira.', 'Quản lý tiến độ dự án, các mốc sprint và phân công nhiệm vụ cho thành viên thông qua Jira.', 2),
  (3, 1, 'P1', 'Configured and maintained the team GitHub repository, defining the branching model and PR review guidelines.', 'Thiết lập và quản lý kho lưu trữ GitHub của nhóm, xây dựng mô hình phân nhánh và quy chuẩn đánh giá PR.', 3),
  (4, 1, 'P1', 'Deployed and verified the website on GitHub Pages, integrating pull requests into the develop branch.', 'Triển khai và kiểm thử website trên GitHub Pages, tích hợp các pull request vào nhánh develop.', 4),
  (5, 1, 'P2', 'Converted Project 1 into reusable PHP templates (header.inc, nav.inc, footer.inc), split the stylesheet into a shared style.css plus one file per page, and restructured and commented the project with READMEs and a commit plan.', 'Chuyển Project 1 thành các mẫu PHP tái sử dụng (header.inc, nav.inc, footer.inc), tách stylesheet thành style.css dùng chung và một file cho mỗi trang, đồng thời sắp xếp lại, viết comment, README và kế hoạch commit cho dự án.', 1),
  (6, 1, 'P2', 'Redesigned index.php and styles/index.css with a looping hero video and a Job Pulse chart that reads the jobs table, and built cookie-based display settings (preferences.php, header.inc, nav.inc) that stay the same on every page.', 'Thiết kế lại index.php và styles/index.css với video hero lặp vòng và biểu đồ Job Pulse lấy dữ liệu từ bảng jobs, đồng thời xây dựng cài đặt hiển thị lưu bằng cookie (preferences.php, header.inc, nav.inc) giữ nguyên trên mọi trang.', 2),
  (7, 1, 'P2', 'Built process_eoi.php (blocks direct access, sanitises and validates input, saves the EOI), added match highlighting and team-member results to search.php, and secured manage.php with CSRF tokens, the admin/admin account and a 10-minute lockout after 5 wrong passwords.', 'Xây dựng process_eoi.php (chặn truy cập trực tiếp, làm sạch và kiểm tra dữ liệu, lưu EOI), thêm tô sáng từ khớp và tìm kiếm thành viên nhóm cho search.php, đồng thời bảo mật manage.php bằng CSRF token, tài khoản admin/admin và khóa 10 phút sau 5 lần sai mật khẩu.', 3),
  (8, 2, 'P1', 'Researched industry salary benchmarks and engineered the Jobs listing page (jobs.html) with accessible filter layouts.', 'Nghiên cứu khung lương ngành và xây dựng trang danh sách việc làm (jobs.html) với bộ lọc tương tác dễ tiếp cận.', 1),
  (9, 2, 'P1', 'Served as Project Coordinator, facilitating group communication, meeting schedules, and team agreements.', 'Đảm nhiệm vai trò Điều phối viên dự án, duy trì trao đổi nhóm, sắp xếp lịch họp và văn bản thỏa thuận nhóm.', 2),
  (10, 2, 'P1', 'Conducted comprehensive W3C HTML5 and CSS3 code validation across all project files to guarantee compliance.', 'Kiểm thử toàn diện tính hợp lệ W3C HTML5 và CSS3 trên mọi tập tin dự án để đảm bảo chuẩn tuân thủ.', 3),
  (11, 2, 'P1', 'Implemented accessible expand/collapse job detail toggles using pure CSS.', 'Hiện thực hóa tính năng đóng/mở chi tiết công việc thân thiện tiếp cận hoàn toàn bằng CSS thuần.', 4),
  (12, 2, 'P2', 'Created the bilingual job dataset (database/jobs_seed.php) with English and Vietnamese listings.', 'Tạo bộ dữ liệu tuyển dụng song ngữ Anh – Việt trong database/jobs_seed.php.', 1),
  (13, 2, 'P2', 'Built the job schema and query helper module (database/jobs_helpers.php) with salary-range matching and fallback seeding.', 'Xây dựng mô-đun khởi tạo bảng và truy vấn việc làm (database/jobs_helpers.php) hỗ trợ lọc mức lương và dữ liệu dự phòng.', 2),
  (14, 2, 'P2', 'Integrated job table seeding into setup_portals.php and refined the search and filter UI in jobs.php.', 'Tích hợp khởi tạo dữ liệu việc làm vào setup_portals.php và tinh chỉnh giao diện tìm kiếm, bộ lọc tại jobs.php.', 3),
  (15, 3, 'P1', 'Engineered the comprehensive job application form structure (apply.html) using semantic HTML5 form controls and fieldsets.', 'Xây dựng biểu mẫu ứng tuyển toàn diện (apply.html) sử dụng các phần tử biểu mẫu ngữ nghĩa HTML5 và fieldset.', 1),
  (16, 3, 'P1', 'Served as Accessibility Specialist, auditing WCAG 2.1 AA compliance, keyboard navigation, and color contrast.', 'Đảm nhận vai trò Chuyên viên tiếp cận Web, kiểm định chuẩn WCAG 2.1 AA, điều hướng bàn phím và độ tương phản màu sắc.', 2),
  (17, 3, 'P1', 'Configured thorough client-side form validations, including regex pattern matching for phone numbers and postcodes.', 'Cấu hình kiểm tra tính hợp lệ biểu mẫu phía client chi tiết, bao gồm so khớp regex cho số điện thoại và mã bưu chính.', 3),
  (18, 3, 'P1', 'Ensured full accessibility support for assistive technologies and screen readers.', 'Đảm bảo khả năng tương thích toàn diện cho công nghệ hỗ trợ và phần mềm đọc màn hình.', 4),
  (19, 3, 'P2', 'Built EOI submission and server-side validation in apply.php and eoi_helpers.php with CV upload storage.', 'Xây dựng quy trình nộp hồ sơ EOI và kiểm tra dữ liệu phía máy chủ tại apply.php và eoi_helpers.php kèm lưu trữ CV.', 1),
  (20, 3, 'P2', 'Split applicant and HR authentication portals across auth/users.php, user_login.php, hr_login.php, and signup.php.', 'Tách biệt cổng xác thực ứng viên và nhân sự (HR) qua auth/users.php, user_login.php, hr_login.php và signup.php.', 2),
  (21, 3, 'P2', 'Implemented HR management and CV review tools in manage.php and hr_cv.php.', 'Triển khai trang quản trị nhân sự và xem CV ứng viên tại manage.php và hr_cv.php.', 3),
  (22, 3, 'P2', 'Configured database setup and seeding scripts via settings.php and database/setup_portals.php.', 'Cấu hình kết nối cơ sở dữ liệu và kịch bản khởi tạo qua settings.php và database/setup_portals.php.', 4),
  (23, 4, 'P1', 'Built the Group Information section, class schedule with valid nested lists, and full member roster with student IDs.', 'Xây dựng phần Thông tin nhóm, lịch học với danh sách lồng hợp lệ và danh sách thành viên kèm mã sinh viên.', 1),
  (24, 4, 'P1', 'Conducted responsive design testing across multiple screen sizes and physical devices to ensure consistent presentation.', 'Thực hiện kiểm thử responsive đa màn hình và trên thiết bị vật lý để đảm bảo hiển thị đồng nhất.', 2),
  (25, 4, 'P1', 'Sourced, formatted, and optimized team media, member quotes, and the Fun Facts summary data table.', 'Thu thập, định dạng và tối ưu hóa hình ảnh nhóm, trích dẫn thành viên và bảng tổng hợp Fun Facts.', 3),
  (26, 4, 'P1', 'Implemented sticky sidebar navigation, hover micro-interactions, and pure CSS layout refinements.', 'Thiết lập thanh điều hướng sidebar cố định (sticky), các vi tương tác hover và tinh chỉnh layout bằng CSS thuần.', 4),
  (27, 4, 'P2', 'Engineered the dynamic about.php page powered by MySQL and reusable PHP includes.', 'Xây dựng trang động about.php kết nối MySQL cùng các thành phần PHP tái sử dụng.', 1),
  (28, 4, 'P2', 'Designed the MySQL about_members and about_member_tasks 1NF schema and PDO auto-seeding helper in database/about_helpers.php.', 'Thiết kế lược đồ chuẩn 1NF about_members và about_member_tasks cùng bộ hàm PDO tại database/about_helpers.php.', 2),
  (29, 4, 'P2', 'Integrated bilingual Project 1 and Project 2 member contribution rendering from the database.', 'Tích hợp hiển thị song ngữ đóng góp Project 1 và Project 2 của từng thành viên từ cơ sở dữ liệu.', 3),
  (30, 4, 'P2', 'Maintained WCAG 2.1 AA accessibility compliance, dark mode support, and responsive CSS architecture.', 'Duy trì chuẩn tiếp cận WCAG 2.1 AA, hỗ trợ chế độ tối và kiến trúc CSS đáp ứng đa thiết bị.', 4);

-- ---------------------------------------------------------------------
-- about_fun_facts: the Fun Facts table on about.php (one row per member).
-- ---------------------------------------------------------------------
CREATE TABLE about_fun_facts (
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
INSERT INTO about_fun_facts (id, member_key, member_name, hometown_en, hometown_vi, dream_role_en, dream_role_vi, favorite_tech, hobbies_en, hobbies_vi, sort_order) VALUES
  (1, 'thai-bao', 'Thai Bao Nguyen', 'Hai Duong', 'Hải Dương', 'Full-stack Lead', 'Trưởng nhóm Full-stack', 'React & Spring Boot', 'Gaming & Coding', 'Chơi game & Lập trình', 1),
  (2, 'minh-hoang', 'Minh Hoang Bui', 'Hai Phong', 'Hải Phòng', 'AI Engineer', 'Kỹ sư Trí tuệ nhân tạo (AI)', 'Python & React', 'Music & Football', 'Âm nhạc & Bóng đá', 2),
  (3, 'sy-tho', 'Sy Tho Nguyen', 'Nghe An', 'Nghệ An', 'Backend Engineer', 'Kỹ sư Backend', 'Java & Node.js', 'Chess & LeetCode', 'Cờ vua & Thuật toán (LeetCode)', 3),
  (4, 'anh-vu', 'Anh Vu Duong', 'Ha Tinh', 'Hà Tĩnh', 'UI/UX Developer', 'Lập trình viên UI/UX', 'HTML5/CSS3 & Vite', 'Gaming & Football', 'Chơi game & Bóng đá', 4);

-- ---------------------------------------------------------------------
-- eoi: expressions of interest sent from apply.php (16 sample applications for testing manage.php).
-- status is New, Current or Final; new rows start as New.
-- ---------------------------------------------------------------------
CREATE TABLE eoi (
  EOInumber INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  date_of_birth DATE NOT NULL,
  gender VARCHAR(10) NOT NULL,
  email VARCHAR(254) NOT NULL,
  phone VARCHAR(15) NOT NULL,
  street_address VARCHAR(100) NOT NULL,
  suburb VARCHAR(50) NOT NULL,
  state VARCHAR(3) NOT NULL,
  postcode CHAR(4) NOT NULL,
  job_reference CHAR(5) NOT NULL,
  position VARCHAR(30) NOT NULL,
  skills TEXT NOT NULL,
  other_skills VARCHAR(500) NOT NULL,
  cv_name VARCHAR(255) NOT NULL,
  cv_mime VARCHAR(100) NOT NULL,
  cv MEDIUMBLOB NOT NULL,
  terms TINYINT(1) NOT NULL,
  status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (job_reference)          -- faster filter / delete by job reference in manage.php
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO eoi (first_name, last_name, date_of_birth, gender, email, phone, street_address, suburb, state, postcode, job_reference, position, skills, other_skills, cv_name, cv_mime, cv, terms, status) VALUES
  ('An', 'Nguyen', '1998-04-12', 'female', 'an.nguyen@example.com', '0412000101', '12 Nguyen Hue', 'District 1', 'VIC', '3000', 'DHS02', 'developer', '["php","sql"]', 'Patient portal support', 'an-nguyen-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'New'),
  ('Bao', 'Tran', '1996-11-03', 'male', 'bao.tran@example.com', '0412000102', '8 Le Loi', 'Richmond', 'VIC', '3121', 'UXD04', 'designer', '["html-css","javascript"]', 'Figma prototypes', 'bao-tran-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Current'),
  ('Chi', 'Le', '2000-01-19', 'female', 'chi.le@example.com', '0412000103', '45 King Street', 'Melbourne', 'VIC', '3000', 'DHD05', 'developer', '["javascript","python"]', 'API testing', 'chi-le-resume.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Final'),
  ('Dung', 'Pham', '1994-07-22', 'male', 'dung.pham@example.com', '0412000104', '3 Harbour Esplanade', 'Docklands', 'VIC', '3008', 'QAT06', 'manager', '["project-management","sql"]', 'QA planning', 'dung-pham-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'New'),
  ('An', 'Vo', '1999-09-30', 'other', 'an.vo@example.com', '0412000105', '90 Chapel Street', 'Prahran', 'VIC', '3181', 'HDA03', 'developer', '["sql","python"]', 'Health data reports', 'an-vo-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Current'),
  ('Giang', 'Ho', '1997-02-14', 'female', 'giang.ho@example.com', '0412000106', '17 George Street', 'Sydney', 'NSW', '2000', 'HCW01', 'designer', '["html-css"]', 'Health writing', 'giang-ho-cv.docx', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Final'),
  ('Hieu', 'Do', '1995-12-01', 'male', 'hieu.do@example.com', '0412000107', '22 Queen Street', 'Brisbane', 'QLD', '4000', 'DHS02', 'developer', '["php","javascript"]', 'Booking systems', 'hieu-do-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'New'),
  ('Khanh', 'Bui', '2001-06-18', 'female', 'khanh.bui@example.com', '0412000108', '5 Rundle Mall', 'Adelaide', 'SA', '5000', 'UXD04', 'designer', '["html-css","project-management"]', 'Accessibility reviews', 'khanh-bui-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Current'),
  ('Lan', 'Nguyen', '1993-03-09', 'female', 'lan.nguyen@example.com', '0412000109', '14 St Georges Terrace', 'Perth', 'WA', '6000', 'DHD05', 'manager', '["project-management","php"]', 'Team coordination', 'lan-nguyen-resume.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Final'),
  ('Minh', 'Dang', '1998-08-25', 'male', 'minh.dang@example.com', '0412000110', '60 Elizabeth Street', 'Hobart', 'TAS', '7000', 'QAT06', 'developer', '["sql","php"]', 'Regression testing', 'minh-dang-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'New'),
  ('Ngoc', 'Truong', '2002-10-07', 'female', 'ngoc.truong@example.com', '0412000111', '9 Smith Street', 'Darwin', 'NT', '0800', 'HDA03', 'developer', '["python","sql"]', 'Dashboard charts', 'ngoc-truong-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Current'),
  ('Phong', 'Ngo', '1991-05-16', 'male', 'phong.ngo@example.com', '0412000112', '2 London Circuit', 'Canberra', 'ACT', '2601', 'HCW01', 'designer', '["html-css","javascript"]', 'Clinical content', 'phong-ngo-cv.doc', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Final'),
  ('Quynh', 'Mai', '1999-01-28', 'female', 'quynh.mai@example.com', '0412000113', '33 Collins Street', 'Melbourne', 'VIC', '3000', 'DHS02', 'developer', '["php","html-css"]', 'Helpdesk scripts', 'quynh-mai-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'New'),
  ('Son', 'Ly', '1996-04-04', 'male', 'son.ly@example.com', '0412000114', '18 Hunter Street', 'Newcastle', 'NSW', '2300', 'UXD04', 'designer', '["javascript"]', 'Mobile layouts', 'son-ly-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Current'),
  ('Thao', 'Phan', '2000-12-12', 'female', 'thao.phan@example.com', '0412000115', '7 Grey Street', 'Southbank', 'QLD', '4101', 'DHD05', 'developer', '["python","javascript"]', 'Unit tests', 'thao-phan-resume.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'Final'),
  ('Vy', 'Huynh', '1997-07-07', 'other', 'vy.huynh@example.com', '0412000116', '41 Flinders Street', 'Melbourne', 'VIC', '3000', 'QAT06', 'manager', '["project-management"]', 'Release notes', 'vy-huynh-cv.pdf', 'application/pdf', X'255044462d312e310a312030206f626a3c3c2f547970652f436174616c6f672f50616765732032203020523e3e656e646f626a0a322030206f626a3c3c2f547970652f50616765732f436f756e7420303e3e656e646f626a0a747261696c65723c3c2f526f6f742031203020523e3e0a2525454f46', 1, 'New');

-- ---------------------------------------------------------------------
-- app_migrations: tells database/setup_portals.php that the sample data is already loaded.
-- ---------------------------------------------------------------------
CREATE TABLE app_migrations (
  name VARCHAR(100) PRIMARY KEY
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO app_migrations (name) VALUES ('eoi_seed'), ('jobs_seed'), ('about_1nf_seed');
