<?php
/**
 * about_seed.php — default rows for the `about` table (member contributions, Project 1 and Project 2).
 *
 * about_seed_if_empty() in about_helpers.php inserts these rows the first time the table is empty,
 * and database/t1_health.sql contains the same rows for the submission.
 * Task text is plain text: wrap a file or branch name in backticks (`index.php`) and about.php shows it as <code>.
 *
 * ============================ TODO (team) — SỬA Ở ĐÂY ============================
 * Điền phần 'project2' (việc mỗi người làm ở Part 2) cho cả 4 thành viên, cả tiếng Anh ('en') lẫn tiếng Việt ('vi').
 *   - Mỗi dòng là một chuỗi trong dấu nháy đơn, kết thúc bằng dấu phẩy.
 *   - Số dòng 'en' và 'vi' nên bằng nhau, theo đúng thứ tự (dòng 1 EN = dòng 1 VI).
 *   - Có dấu nháy đơn trong câu thì viết \' (ví dụ: 'team\'s'). Tên file để trong backtick: `process_eoi.php`.
 *
 * Sau khi sửa file này, bảng `about` trong MySQL KHÔNG tự cập nhật (chỉ nạp khi bảng trống). Làm tiếp:
 *   1. phpMyAdmin > t1_health > SQL:  DELETE FROM about;
 *   2. Mở about.php một lần: trang tự nạp lại 4 thành viên từ file này.
 *   3. Kiểm tra trang About, rồi xuất lại file nộp: phpMyAdmin > t1_health > Export > SQL
 *      và lưu đè lên database/t1_health.sql (để file SQL nộp bài có nội dung mới).
 * Tìm nhanh các chỗ cần sửa: tìm chữ "TODO (team)" trong toàn bộ project.
 * =================================================================================
 */
return [
    [
        'student_id' => '104848806',
        'full_name' => 'Thai Bao Nguyen',
        'role' => ['en' => 'Team Leader & Project Manager', 'vi' => 'Trưởng nhóm & Quản lý dự án'],
        'role_class' => 'role-leader',          // colour of the role badge in about.css
        'assigned_page' => 'index.php',
        // Project 1 (HTML/CSS) — taken from the original About page.
        'project1' => [
            'en' => [
                'Designed and developed the Home page (`index.php`) — hero section, interactive components, and overall layout.',
                'Managed project tracking, sprint milestones, and task assignments via Jira.',
                'Configured and maintained the team GitHub repository, defining the branching model and PR review guidelines.',
                'Deployed and verified the website on GitHub Pages, integrating pull requests into the `develop` branch.',
            ],
            'vi' => [
                'Thiết kế và phát triển trang chủ (`index.php`) — khu vực hero, các thành phần tương tác và bố cục tổng thể.',
                'Quản lý tiến độ dự án, các mốc sprint và phân công nhiệm vụ cho thành viên thông qua Jira.',
                'Thiết lập và quản lý kho lưu trữ GitHub của nhóm, xây dựng mô hình phân nhánh và quy chuẩn đánh giá PR.',
                'Triển khai và kiểm thử website trên GitHub Pages, tích hợp các pull request vào nhánh `develop`.',
            ],
        ],
        // ---- TODO (team) — SỬA Ở ĐÂY: việc người này làm ở Project 2 (PHP/MySQL). Mẫu:
        //      'en' => ['Built the EOI table and `process_eoi.php` validation.', 'Wrote the HR search on `manage.php`.'],
        //      'vi' => ['Tạo bảng EOI và phần kiểm tra trong `process_eoi.php`.', 'Làm phần tìm kiếm HR ở `manage.php`.'],
        //      Để trống [] thì trang About hiện "Chưa cập nhật".
        'project2' => [
            'en' => [],
            'vi' => [],
        ],
        'quote' => ['en' => '“Being a leader isn’t about standing in front pointing the way — it’s about standing behind to ensure no one is left behind.”', 'vi' => '“Làm leader không phải là đứng trước chỉ đường, mà là đứng sau đảm bảo không ai bị bỏ lại.”'],
        'highlight_quote' => false,   // red-bordered quote card
        'sort_order' => 1,
    ],
    [
        'student_id' => '106208127',
        'full_name' => 'Minh Hoang Bui',
        'role' => ['en' => 'Project Coordinator & Code Validator', 'vi' => 'Điều phối viên dự án & Kiểm duyệt mã nguồn'],
        'role_class' => 'role-coordinator',          // colour of the role badge in about.css
        'assigned_page' => 'jobs.php',
        // Project 1 (HTML/CSS) — taken from the original About page.
        'project1' => [
            'en' => [
                'Researched industry salary benchmarks and engineered the Jobs listing page (`jobs.php`) with accessible filter layouts.',
                'Served as Project Coordinator, facilitating group communication, meeting schedules, and team agreements.',
                'Conducted comprehensive W3C HTML5 and CSS3 code validation across all project files to guarantee compliance.',
                'Implemented accessible expand/collapse job detail toggles using pure CSS.',
            ],
            'vi' => [
                'Nghiên cứu khung lương ngành và xây dựng trang danh sách việc làm (`jobs.php`) với bộ lọc tương tác dễ tiếp cận.',
                'Đảm nhiệm vai trò Điều phối viên dự án, duy trì trao đổi nhóm, sắp xếp lịch họp và văn bản thỏa thuận nhóm.',
                'Kiểm thử toàn diện tính hợp lệ W3C HTML5 và CSS3 trên mọi tập tin dự án để đảm bảo chuẩn tuân thủ.',
                'Hiện thực hóa tính năng đóng/mở chi tiết công việc thân thiện tiếp cận hoàn toàn bằng CSS thuần.',
            ],
        ],
        // ---- TODO (team) — SỬA Ở ĐÂY: việc người này làm ở Project 2 (PHP/MySQL). Mẫu:
        //      'en' => ['Built the EOI table and `process_eoi.php` validation.', 'Wrote the HR search on `manage.php`.'],
        //      'vi' => ['Tạo bảng EOI và phần kiểm tra trong `process_eoi.php`.', 'Làm phần tìm kiếm HR ở `manage.php`.'],
        //      Để trống [] thì trang About hiện "Chưa cập nhật".
        'project2' => [
            'en' => [],
            'vi' => [],
        ],
        'quote' => ['en' => '“A great website isn’t merely beautiful — it must be accurate and meaningful to the people who use it.”', 'vi' => '“Một trang web tốt không chỉ đẹp mắt — nó còn phải đúng và có ý nghĩa với người dùng.”'],
        'highlight_quote' => false,   // red-bordered quote card
        'sort_order' => 2,
    ],
    [
        'student_id' => '105705546',
        'full_name' => 'Sy Tho Nguyen',
        'role' => ['en' => 'Accessibility Specialist', 'vi' => 'Chuyên viên tiếp cận Web (Accessibility)'],
        'role_class' => 'role-developer',          // colour of the role badge in about.css
        'assigned_page' => 'apply.php',
        // Project 1 (HTML/CSS) — taken from the original About page.
        'project1' => [
            'en' => [
                'Engineered the comprehensive job application form structure (`apply.php`) using semantic HTML5 form controls and fieldsets.',
                'Served as Accessibility Specialist, auditing WCAG 2.1 AA compliance, keyboard navigation, and color contrast.',
                'Configured thorough client-side form validations, including regex pattern matching for phone numbers and postcodes.',
                'Ensured full accessibility support for assistive technologies and screen readers.',
            ],
            'vi' => [
                'Xây dựng biểu mẫu ứng tuyển toàn diện (`apply.php`) sử dụng các phần tử biểu mẫu ngữ nghĩa HTML5 và fieldset.',
                'Đảm nhận vai trò Chuyên viên tiếp cận Web, kiểm định chuẩn WCAG 2.1 AA, điều hướng bàn phím và độ tương phản màu sắc.',
                'Cấu hình kiểm tra tính hợp lệ biểu mẫu phía client chi tiết, bao gồm so khớp regex cho số điện thoại và mã bưu chính.',
                'Đảm bảo khả năng tương thích toàn diện cho công nghệ hỗ trợ và phần mềm đọc màn hình.',
            ],
        ],
        // ---- TODO (team) — SỬA Ở ĐÂY: việc người này làm ở Project 2 (PHP/MySQL). Mẫu:
        //      'en' => ['Built the EOI table and `process_eoi.php` validation.', 'Wrote the HR search on `manage.php`.'],
        //      'vi' => ['Tạo bảng EOI và phần kiểm tra trong `process_eoi.php`.', 'Làm phần tìm kiếm HR ở `manage.php`.'],
        //      Để trống [] thì trang About hiện "Chưa cập nhật".
        'project2' => [
            'en' => [],
            'vi' => [],
        ],
        'quote' => ['en' => '“A precise and frictionless form is the most tangible way to respect our users’ time.”', 'vi' => '“Một biểu mẫu chuẩn xác và mượt mà chính là sự tôn trọng thiết thực nhất đối với thời gian của người dùng.”'],
        'highlight_quote' => false,   // red-bordered quote card
        'sort_order' => 3,
    ],
    [
        'student_id' => '106404734',
        'full_name' => 'Anh Vu Duong',
        'role' => ['en' => 'Frontend Developer & Responsive Tester', 'vi' => 'Lập trình viên Frontend & Kiểm thử giao diện'],
        'role_class' => 'role-developer',          // colour of the role badge in about.css
        'assigned_page' => 'about.php',
        // Project 1 (HTML/CSS) — taken from the original About page.
        'project1' => [
            'en' => [
                'Built the Group Information section, class schedule with valid nested lists, and full member roster with student IDs.',
                'Conducted responsive design testing across multiple screen sizes and physical devices to ensure consistent presentation.',
                'Sourced, formatted, and optimized team media, member quotes, and the Fun Facts summary data table.',
                'Implemented sticky sidebar navigation, hover micro-interactions, and pure CSS layout refinements.',
            ],
            'vi' => [
                'Xây dựng phần Thông tin nhóm, lịch học với danh sách lồng hợp lệ và danh sách thành viên kèm mã sinh viên.',
                'Thực hiện kiểm thử responsive đa màn hình và trên thiết bị vật lý để đảm bảo hiển thị đồng nhất.',
                'Thu thập, định dạng và tối ưu hóa hình ảnh nhóm, trích dẫn thành viên và bảng tổng hợp Fun Facts.',
                'Thiết lập thanh điều hướng sidebar cố định (sticky), các vi tương tác hover và tinh chỉnh layout bằng CSS thuần.',
            ],
        ],
        // ---- TODO (team) — SỬA Ở ĐÂY: việc người này làm ở Project 2 (PHP/MySQL). Mẫu:
        //      'en' => ['Built the EOI table and `process_eoi.php` validation.', 'Wrote the HR search on `manage.php`.'],
        //      'vi' => ['Tạo bảng EOI và phần kiểm tra trong `process_eoi.php`.', 'Làm phần tìm kiếm HR ở `manage.php`.'],
        //      Để trống [] thì trang About hiện "Chưa cập nhật".
        'project2' => [
            'en' => [],
            'vi' => [],
        ],
        'quote' => ['en' => '“There is no unfixable bug — only code that hasn’t been committed enough.”', 'vi' => '“Không có lỗi nào không sửa được, chỉ có code chưa commit đủ nhiều.”'],
        'highlight_quote' => true,   // red-bordered quote card
        'sort_order' => 4,
    ],
];
