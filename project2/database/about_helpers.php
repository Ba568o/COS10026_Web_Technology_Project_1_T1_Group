<?php
/**
 * about_helpers.php — 1NF relational data layer for the About Us page (`about.php`).
 *
 * 1NF Normalization Architecture:
 * - `about_members`       Parent table storing atomic member profile & quote fields (1 row/member).
 * - `about_member_tasks`  Child table storing atomic P1/P2 task rows linked via `member_id`
 *                         (`FOREIGN KEY ... ON DELETE CASCADE`), eliminating multi-valued JSON lists.
 * - `about_fun_facts`     Normalized Card 04 table storing atomic bilingual trivia per member.
 *
 * Security & Reliability:
 * - Uses PDO native prepared statements (`WHERE project_phase = :phase`) to prevent SQL injection.
 * - `about_task_html()` escapes raw database text with `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`
 *   before formatting inline `<code>` spans to prevent XSS.
 * - Falls back to in-memory Unicode NFC defaults (`about_default_rows()`) if MySQL is unavailable.
 */
require_once __DIR__ . '/../settings.php';

/**
 * Creates the three 1NF About tables (about_members, about_member_tasks, about_fun_facts)
 * if they do not exist yet, using inline keys/FKs compatible with t1_local privileges.
 */
function about_ensure_table(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS about_members (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS about_member_tasks (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        member_id INT UNSIGNED NOT NULL,
        project_phase ENUM('P1','P2') NOT NULL,
        task_en TEXT NOT NULL,
        task_vi TEXT NOT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        UNIQUE KEY uq_member_phase_sort (member_id, project_phase, sort_order),
        KEY idx_member_phase (member_id, project_phase),
        CONSTRAINT fk_about_member FOREIGN KEY (member_id) REFERENCES about_members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS about_fun_facts (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

/**
 * Returns the default 1NF bilingual dataset for all 4 T1 members:
 * profile fields (about_members), atomic P1/P2 tasks (about_member_tasks),
 * and Card 04 trivia (about_fun_facts). All Vietnamese strings use strict Unicode NFC.
 */
function about_default_rows(): array
{
    return [
        [
            'member_key' => 'thai-bao',
            'full_name' => 'Thai Bao Nguyen',
            'student_id' => '104848806',
            'role_en' => 'Team Leader & Project Manager',
            'role_vi' => 'Trưởng nhóm & Quản lý dự án',
            'assigned_page_en' => 'index.php — Home & Display Preferences',
            'assigned_page_vi' => 'index.php — Trang chủ & Cài đặt hiển thị',
            'quote_vi' => '“Làm leader không phải là đứng trước chỉ đường, mà là đứng sau đảm bảo không ai bị bỏ lại.”',
            'quote_en' => '“Being a leader isn’t about standing in front pointing the way — it’s about standing behind to ensure no one is left behind.”',
            'is_highlighted' => 0,
            'sort_order' => 1,
            'p1_tasks' => [
                [
                    'en' => 'Designed and developed the Home page (index.html) — hero section, interactive components, and overall layout.',
                    'vi' => 'Thiết kế và phát triển trang chủ (index.html) — khu vực hero, các thành phần tương tác và bố cục tổng thể.',
                ],
                [
                    'en' => 'Managed project tracking, sprint milestones, and task assignments via Jira.',
                    'vi' => 'Quản lý tiến độ dự án, các mốc sprint và phân công nhiệm vụ cho thành viên thông qua Jira.',
                ],
                [
                    'en' => 'Configured and maintained the team GitHub repository, defining the branching model and PR review guidelines.',
                    'vi' => 'Thiết lập và quản lý kho lưu trữ GitHub của nhóm, xây dựng mô hình phân nhánh và quy chuẩn đánh giá PR.',
                ],
                [
                    'en' => 'Deployed and verified the website on GitHub Pages, integrating pull requests into the develop branch.',
                    'vi' => 'Triển khai và kiểm thử website trên GitHub Pages, tích hợp các pull request vào nhánh develop.',
                ],
            ],
            'p2_tasks' => [
                [
                    'en' => 'Converted Project 1 into reusable PHP templates (header.inc, nav.inc, footer.inc), split the stylesheet into a shared style.css plus one file per page, and restructured and commented the project with READMEs and a commit plan.',
                    'vi' => 'Chuyển Project 1 thành các mẫu PHP tái sử dụng (header.inc, nav.inc, footer.inc), tách stylesheet thành style.css dùng chung và một file cho mỗi trang, đồng thời sắp xếp lại, viết comment, README và kế hoạch commit cho dự án.',
                ],
                [
                    'en' => 'Redesigned index.php and styles/index.css with a looping hero video and a Job Pulse chart that reads the jobs table, and built cookie-based display settings (preferences.php, header.inc, nav.inc) that stay the same on every page.',
                    'vi' => 'Thiết kế lại index.php và styles/index.css với video hero lặp vòng và biểu đồ Job Pulse lấy dữ liệu từ bảng jobs, đồng thời xây dựng cài đặt hiển thị lưu bằng cookie (preferences.php, header.inc, nav.inc) giữ nguyên trên mọi trang.',
                ],
                [
                    'en' => 'Built process_eoi.php (blocks direct access, sanitises and validates input, saves the EOI), added match highlighting and team-member results to search.php, and secured manage.php with CSRF tokens, the admin/admin account and a 10-minute lockout after 5 wrong passwords.',
                    'vi' => 'Xây dựng process_eoi.php (chặn truy cập trực tiếp, làm sạch và kiểm tra dữ liệu, lưu EOI), thêm tô sáng từ khớp và tìm kiếm thành viên nhóm cho search.php, đồng thời bảo mật manage.php bằng CSRF token, tài khoản admin/admin và khóa 10 phút sau 5 lần sai mật khẩu.',
                ],
            ],
            'fun_fact' => [
                'hometown_en' => 'Hai Duong',
                'hometown_vi' => 'Hải Dương',
                'dream_role_en' => 'Full-stack Lead',
                'dream_role_vi' => 'Trưởng nhóm Full-stack',
                'favorite_tech' => 'React & Spring Boot',
                'hobbies_en' => 'Gaming & Coding',
                'hobbies_vi' => 'Chơi game & Lập trình',
            ],
        ],
        [
            'member_key' => 'minh-hoang',
            'full_name' => 'Minh Hoang Bui',
            'student_id' => '106208127',
            'role_en' => 'Project Coordinator & Code Validator',
            'role_vi' => 'Điều phối viên dự án & Kiểm duyệt mã nguồn',
            'assigned_page_en' => 'jobs.php — Job Listings & Database',
            'assigned_page_vi' => 'jobs.php — Danh sách việc làm & CSDL',
            'quote_vi' => '“Một trang web tốt không chỉ đẹp mắt — nó còn phải đúng và có ý nghĩa với người dùng.”',
            'quote_en' => '“A great website isn’t merely beautiful — it must be accurate and meaningful to the people who use it.”',
            'is_highlighted' => 0,
            'sort_order' => 2,
            'p1_tasks' => [
                [
                    'en' => 'Researched industry salary benchmarks and engineered the Jobs listing page (jobs.html) with accessible filter layouts.',
                    'vi' => 'Nghiên cứu khung lương ngành và xây dựng trang danh sách việc làm (jobs.html) với bộ lọc tương tác dễ tiếp cận.',
                ],
                [
                    'en' => 'Served as Project Coordinator, facilitating group communication, meeting schedules, and team agreements.',
                    'vi' => 'Đảm nhiệm vai trò Điều phối viên dự án, duy trì trao đổi nhóm, sắp xếp lịch họp và văn bản thỏa thuận nhóm.',
                ],
                [
                    'en' => 'Conducted comprehensive W3C HTML5 and CSS3 code validation across all project files to guarantee compliance.',
                    'vi' => 'Kiểm thử toàn diện tính hợp lệ W3C HTML5 và CSS3 trên mọi tập tin dự án để đảm bảo chuẩn tuân thủ.',
                ],
                [
                    'en' => 'Implemented accessible expand/collapse job detail toggles using pure CSS.',
                    'vi' => 'Hiện thực hóa tính năng đóng/mở chi tiết công việc thân thiện tiếp cận hoàn toàn bằng CSS thuần.',
                ],
            ],
            'p2_tasks' => [
                [
                    'en' => 'Created the bilingual job dataset (database/jobs_seed.php) with English and Vietnamese listings.',
                    'vi' => 'Tạo bộ dữ liệu tuyển dụng song ngữ Anh – Việt trong database/jobs_seed.php.',
                ],
                [
                    'en' => 'Built the job schema and query helper module (database/jobs_helpers.php) with salary-range matching and fallback seeding.',
                    'vi' => 'Xây dựng mô-đun khởi tạo bảng và truy vấn việc làm (database/jobs_helpers.php) hỗ trợ lọc mức lương và dữ liệu dự phòng.',
                ],
                [
                    'en' => 'Integrated job table seeding into setup_portals.php and refined the search and filter UI in jobs.php.',
                    'vi' => 'Tích hợp khởi tạo dữ liệu việc làm vào setup_portals.php và tinh chỉnh giao diện tìm kiếm, bộ lọc tại jobs.php.',
                ],
            ],
            'fun_fact' => [
                'hometown_en' => 'Hai Phong',
                'hometown_vi' => 'Hải Phòng',
                'dream_role_en' => 'AI Engineer',
                'dream_role_vi' => 'Kỹ sư Trí tuệ nhân tạo (AI)',
                'favorite_tech' => 'Python & React',
                'hobbies_en' => 'Music & Football',
                'hobbies_vi' => 'Âm nhạc & Bóng đá',
            ],
        ],
        [
            'member_key' => 'sy-tho',
            'full_name' => 'Sy Tho Nguyen',
            'student_id' => '105705546',
            'role_en' => 'Accessibility Specialist',
            'role_vi' => 'Chuyên viên tiếp cận Web (Accessibility)',
            'assigned_page_en' => 'apply.php & manage.php — EOI & HR Portal',
            'assigned_page_vi' => 'apply.php & manage.php — Ứng tuyển & Cổng HR',
            'quote_vi' => '“Một biểu mẫu chuẩn xác và mượt mà chính là sự tôn trọng thiết thực nhất đối với thời gian của người dùng.”',
            'quote_en' => '“A precise and frictionless form is the most tangible way to respect our users’ time.”',
            'is_highlighted' => 0,
            'sort_order' => 3,
            'p1_tasks' => [
                [
                    'en' => 'Engineered the comprehensive job application form structure (apply.html) using semantic HTML5 form controls and fieldsets.',
                    'vi' => 'Xây dựng biểu mẫu ứng tuyển toàn diện (apply.html) sử dụng các phần tử biểu mẫu ngữ nghĩa HTML5 và fieldset.',
                ],
                [
                    'en' => 'Served as Accessibility Specialist, auditing WCAG 2.1 AA compliance, keyboard navigation, and color contrast.',
                    'vi' => 'Đảm nhận vai trò Chuyên viên tiếp cận Web, kiểm định chuẩn WCAG 2.1 AA, điều hướng bàn phím và độ tương phản màu sắc.',
                ],
                [
                    'en' => 'Configured thorough client-side form validations, including regex pattern matching for phone numbers and postcodes.',
                    'vi' => 'Cấu hình kiểm tra tính hợp lệ biểu mẫu phía client chi tiết, bao gồm so khớp regex cho số điện thoại và mã bưu chính.',
                ],
                [
                    'en' => 'Ensured full accessibility support for assistive technologies and screen readers.',
                    'vi' => 'Đảm bảo khả năng tương thích toàn diện cho công nghệ hỗ trợ và phần mềm đọc màn hình.',
                ],
            ],
            'p2_tasks' => [
                [
                    'en' => 'Built EOI submission and server-side validation in apply.php and eoi_helpers.php with CV upload storage.',
                    'vi' => 'Xây dựng quy trình nộp hồ sơ EOI và kiểm tra dữ liệu phía máy chủ tại apply.php và eoi_helpers.php kèm lưu trữ CV.',
                ],
                [
                    'en' => 'Split applicant and HR authentication portals across auth/users.php, user_login.php, hr_login.php, and signup.php.',
                    'vi' => 'Tách biệt cổng xác thực ứng viên và nhân sự (HR) qua auth/users.php, user_login.php, hr_login.php và signup.php.',
                ],
                [
                    'en' => 'Implemented HR management and CV review tools in manage.php and hr_cv.php.',
                    'vi' => 'Triển khai trang quản trị nhân sự và xem CV ứng viên tại manage.php và hr_cv.php.',
                ],
                [
                    'en' => 'Configured database setup and seeding scripts via settings.php and database/setup_portals.php.',
                    'vi' => 'Cấu hình kết nối cơ sở dữ liệu và kịch bản khởi tạo qua settings.php và database/setup_portals.php.',
                ],
            ],
            'fun_fact' => [
                'hometown_en' => 'Nghe An',
                'hometown_vi' => 'Nghệ An',
                'dream_role_en' => 'Backend Engineer',
                'dream_role_vi' => 'Kỹ sư Backend',
                'favorite_tech' => 'Java & Node.js',
                'hobbies_en' => 'Chess & LeetCode',
                'hobbies_vi' => 'Cờ vua & Thuật toán (LeetCode)',
            ],
        ],
        [
            'member_key' => 'anh-vu',
            'full_name' => 'Anh Vu Duong',
            'student_id' => '106404734',
            'role_en' => 'Frontend Developer & Responsive Tester',
            'role_vi' => 'Lập trình viên Frontend & Kiểm thử giao diện',
            'assigned_page_en' => 'about.php — About Us & Team Database',
            'assigned_page_vi' => 'about.php — Giới thiệu & CSDL Nhóm',
            'quote_vi' => '“Không có lỗi nào không sửa được, chỉ có code chưa commit đủ nhiều.”',
            'quote_en' => '“There is no unfixable bug — only code that hasn’t been committed enough.”',
            'is_highlighted' => 1,
            'sort_order' => 4,
            'p1_tasks' => [
                [
                    'en' => 'Built the Group Information section, class schedule with valid nested lists, and full member roster with student IDs.',
                    'vi' => 'Xây dựng phần Thông tin nhóm, lịch học với danh sách lồng hợp lệ và danh sách thành viên kèm mã sinh viên.',
                ],
                [
                    'en' => 'Conducted responsive design testing across multiple screen sizes and physical devices to ensure consistent presentation.',
                    'vi' => 'Thực hiện kiểm thử responsive đa màn hình và trên thiết bị vật lý để đảm bảo hiển thị đồng nhất.',
                ],
                [
                    'en' => 'Sourced, formatted, and optimized team media, member quotes, and the Fun Facts summary data table.',
                    'vi' => 'Thu thập, định dạng và tối ưu hóa hình ảnh nhóm, trích dẫn thành viên và bảng tổng hợp Fun Facts.',
                ],
                [
                    'en' => 'Implemented sticky sidebar navigation, hover micro-interactions, and pure CSS layout refinements.',
                    'vi' => 'Thiết lập thanh điều hướng sidebar cố định (sticky), các vi tương tác hover và tinh chỉnh layout bằng CSS thuần.',
                ],
            ],
            'p2_tasks' => [
                [
                    'en' => 'Engineered the dynamic about.php page powered by MySQL and reusable PHP includes.',
                    'vi' => 'Xây dựng trang động about.php kết nối MySQL cùng các thành phần PHP tái sử dụng.',
                ],
                [
                    'en' => 'Designed the MySQL about_members and about_member_tasks 1NF schema and PDO auto-seeding helper in database/about_helpers.php.',
                    'vi' => 'Thiết kế lược đồ chuẩn 1NF about_members và about_member_tasks cùng bộ hàm PDO tại database/about_helpers.php.',
                ],
                [
                    'en' => 'Integrated bilingual Project 1 and Project 2 member contribution rendering from the database.',
                    'vi' => 'Tích hợp hiển thị song ngữ đóng góp Project 1 và Project 2 của từng thành viên từ cơ sở dữ liệu.',
                ],
                [
                    'en' => 'Maintained WCAG 2.1 AA accessibility compliance, dark mode support, and responsive CSS architecture.',
                    'vi' => 'Duy trì chuẩn tiếp cận WCAG 2.1 AA, hỗ trợ chế độ tối và kiến trúc CSS đáp ứng đa thiết bị.',
                ],
            ],
            'fun_fact' => [
                'hometown_en' => 'Ha Tinh',
                'hometown_vi' => 'Hà Tĩnh',
                'dream_role_en' => 'UI/UX Developer',
                'dream_role_vi' => 'Lập trình viên UI/UX',
                'favorite_tech' => 'HTML5/CSS3 & Vite',
                'hobbies_en' => 'Gaming & Football',
                'hobbies_vi' => 'Chơi game & Bóng đá',
            ],
        ],
    ];
}

/**
 * Seeds all 4 members into about_members, their atomic P1/P2 tasks into about_member_tasks,
 * and their Card 04 rows into about_fun_facts using idempotent PDO prepared statements.
 */
function about_seed_defaults(PDO $pdo): void
{
    $insertMember = $pdo->prepare(
        'INSERT IGNORE INTO about_members (
            member_key, full_name, student_id, role_en, role_vi,
            assigned_page_en, assigned_page_vi,
            quote_vi, quote_en, is_highlighted, sort_order
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?)'
    );

    $findMemberId = $pdo->prepare('SELECT id FROM about_members WHERE member_key = ?');

    $insertTask = $pdo->prepare(
        'INSERT IGNORE INTO about_member_tasks (
            member_id, project_phase, task_en, task_vi, sort_order
        ) VALUES (?,?,?,?,?)'
    );

    $insertFunFact = $pdo->prepare(
        'INSERT IGNORE INTO about_fun_facts (
            member_key, member_name, hometown_en, hometown_vi,
            dream_role_en, dream_role_vi, favorite_tech,
            hobbies_en, hobbies_vi, sort_order
        ) VALUES (?,?,?,?,?,?,?,?,?,?)'
    );

    foreach (about_default_rows() as $member) {
        $insertMember->execute([
            $member['member_key'],
            $member['full_name'],
            $member['student_id'],
            $member['role_en'],
            $member['role_vi'],
            $member['assigned_page_en'],
            $member['assigned_page_vi'],
            $member['quote_vi'],
            $member['quote_en'],
            (int) $member['is_highlighted'],
            (int) $member['sort_order'],
        ]);

        $findMemberId->execute([$member['member_key']]);
        $memberId = (int) $findMemberId->fetchColumn();
        if ($memberId > 0) {
            foreach (['P1' => $member['p1_tasks'], 'P2' => $member['p2_tasks']] as $phase => $tasks) {
                $order = 1;
                foreach ($tasks as $task) {
                    $insertTask->execute([
                        $memberId,
                        $phase,
                        $task['en'],
                        $task['vi'],
                        $order,
                    ]);
                    $order++;
                }
            }
        }

        $fact = $member['fun_fact'];
        $insertFunFact->execute([
            $member['member_key'],
            $member['full_name'],
            $fact['hometown_en'],
            $fact['hometown_vi'],
            $fact['dream_role_en'],
            $fact['dream_role_vi'],
            $fact['favorite_tech'],
            $fact['hobbies_en'],
            $fact['hobbies_vi'],
            (int) $member['sort_order'],
        ]);
    }

    if ($pdo->query("SHOW TABLES LIKE 'app_migrations'")->fetchColumn()) {
        $pdo->exec("INSERT IGNORE INTO app_migrations (name) VALUES ('about_1nf_seed')");
    }
}

/** Backwards-compatible alias for seeding the 1NF About tables. */
function about_seed_if_empty(PDO $db): void
{
    about_seed_defaults($db);
}

/**
 * Builds the in-memory fallback member list from about_default_rows(),
 * honoring the requested project phase filter ('all', 'P1', or 'P2').
 */
function about_fallback_members(string $phase): array
{
    $rows = [];
    foreach (about_default_rows() as $index => $member) {
        $p1 = ($phase === 'P2') ? [] : array_map(
            static fn(array $t, int $i): array => [
                'en' => $t['en'],
                'vi' => $t['vi'],
                'task_en' => $t['en'],
                'task_vi' => $t['vi'],
                'project_phase' => 'P1',
                'sort_order' => $i + 1,
            ],
            $member['p1_tasks'],
            array_keys($member['p1_tasks'])
        );
        $p2 = ($phase === 'P1') ? [] : array_map(
            static fn(array $t, int $i): array => [
                'en' => $t['en'],
                'vi' => $t['vi'],
                'task_en' => $t['en'],
                'task_vi' => $t['vi'],
                'project_phase' => 'P2',
                'sort_order' => $i + 1,
            ],
            $member['p2_tasks'],
            array_keys($member['p2_tasks'])
        );

        $rows[] = [
            'id' => $index + 1,
            'member_key' => $member['member_key'],
            'full_name' => $member['full_name'],
            'student_id' => $member['student_id'],
            'role_en' => $member['role_en'],
            'role_vi' => $member['role_vi'],
            'assigned_page_en' => $member['assigned_page_en'],
            'assigned_page_vi' => $member['assigned_page_vi'],
            'quote_vi' => $member['quote_vi'],
            'quote_en' => $member['quote_en'],
            'is_highlighted' => (int) $member['is_highlighted'],
            'sort_order' => (int) $member['sort_order'],
            'p1_tasks' => $p1,
            'p2_tasks' => $p2,
        ];
    }
    return $rows;
}

/**
 * Queries about_members and atomic rows from about_member_tasks using a parameterized
 * query when $phase is 'P1' or 'P2', grouping tasks into p1_tasks and p2_tasks.
 */
function about_fetch_all(?PDO $pdo = null, string $phase = 'all'): array
{
    $normalizedPhase = strtoupper(trim($phase));
    if ($normalizedPhase !== 'P1' && $normalizedPhase !== 'P2') {
        $normalizedPhase = 'all';
    }

    try {
        $pdo = $pdo ?? database_connection();
        about_ensure_table($pdo);
        about_seed_defaults($pdo);

        $memberStmt = $pdo->query(
            'SELECT id, member_key, full_name, student_id, role_en, role_vi,
                    assigned_page_en, assigned_page_vi,
                    quote_vi, quote_en, is_highlighted, sort_order
             FROM about_members
             ORDER BY sort_order ASC, id ASC'
        );

        $membersById = [];
        foreach ($memberStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $id = (int) $row['id'];
            $row['id'] = $id;
            $row['is_highlighted'] = (int) $row['is_highlighted'];
            $row['sort_order'] = (int) $row['sort_order'];
            $row['p1_tasks'] = [];
            $row['p2_tasks'] = [];
            $membersById[$id] = $row;
        }

        if ($normalizedPhase === 'P1' || $normalizedPhase === 'P2') {
            $taskStmt = $pdo->prepare(
                'SELECT id, member_id, project_phase, task_en, task_vi, sort_order
                 FROM about_member_tasks
                 WHERE project_phase = :phase
                 ORDER BY member_id ASC, sort_order ASC, id ASC'
            );
            $taskStmt->execute([':phase' => $normalizedPhase]);
        } else {
            $taskStmt = $pdo->query(
                'SELECT id, member_id, project_phase, task_en, task_vi, sort_order
                 FROM about_member_tasks
                 ORDER BY member_id ASC, project_phase ASC, sort_order ASC, id ASC'
            );
        }

        foreach ($taskStmt->fetchAll(PDO::FETCH_ASSOC) as $task) {
            $memberId = (int) $task['member_id'];
            if (!isset($membersById[$memberId])) {
                continue;
            }
            $entry = [
                'en' => (string) $task['task_en'],
                'vi' => (string) $task['task_vi'],
                'task_en' => (string) $task['task_en'],
                'task_vi' => (string) $task['task_vi'],
                'project_phase' => (string) $task['project_phase'],
                'sort_order' => (int) $task['sort_order'],
            ];
            if ($task['project_phase'] === 'P1') {
                $membersById[$memberId]['p1_tasks'][] = $entry;
            } elseif ($task['project_phase'] === 'P2') {
                $membersById[$memberId]['p2_tasks'][] = $entry;
            }
        }

        return array_values($membersById);
    } catch (Throwable $exception) {
        error_log('about_fetch_all: ' . $exception->getMessage());
        return about_fallback_members($normalizedPhase);
    }
}

/**
 * Fetches all Card 04 rows from about_fun_facts ordered by sort_order ASC, id ASC,
 * falling back to an in-memory dataset if MySQL is unreachable.
 */
function about_fetch_fun_facts(?PDO $pdo = null): array
{
    try {
        $pdo = $pdo ?? database_connection();
        about_ensure_table($pdo);
        about_seed_defaults($pdo);

        $stmt = $pdo->query(
            'SELECT id, member_key, member_name, hometown_en, hometown_vi,
                    dream_role_en, dream_role_vi, favorite_tech,
                    hobbies_en, hobbies_vi, sort_order
             FROM about_fun_facts
             ORDER BY sort_order ASC, id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $exception) {
        error_log('about_fetch_fun_facts: ' . $exception->getMessage());
        $fallback = [];
        foreach (about_default_rows() as $index => $member) {
            $fact = $member['fun_fact'];
            $fallback[] = [
                'id' => $index + 1,
                'member_key' => $member['member_key'],
                'member_name' => $member['full_name'],
                'hometown_en' => $fact['hometown_en'],
                'hometown_vi' => $fact['hometown_vi'],
                'dream_role_en' => $fact['dream_role_en'],
                'dream_role_vi' => $fact['dream_role_vi'],
                'favorite_tech' => $fact['favorite_tech'],
                'hobbies_en' => $fact['hobbies_en'],
                'hobbies_vi' => $fact['hobbies_vi'],
                'sort_order' => (int) $member['sort_order'],
            ];
        }
        return $fallback;
    }
}

/**
 * Backwards-compatible wrapper returning the nested bilingual member shape
 * from the 1NF tables (about_members + about_member_tasks).
 */
function about_fetch_members(): ?array
{
    $roleClassMap = [
        'thai-bao' => 'role-leader',
        'minh-hoang' => 'role-coordinator',
        'sy-tho' => 'role-developer',
        'anh-vu' => 'role-developer',
    ];
    $members = about_fetch_all(null, 'all');
    return array_map(static function (array $row) use ($roleClassMap): array {
        return [
            'student_id' => (string) $row['student_id'],
            'full_name' => (string) $row['full_name'],
            'role' => ['en' => (string) $row['role_en'], 'vi' => (string) $row['role_vi']],
            'role_class' => $roleClassMap[$row['member_key']] ?? 'role-developer',
            'assigned_page' => (string) $row['assigned_page_en'],
            'project1' => [
                'en' => array_column($row['p1_tasks'], 'en'),
                'vi' => array_column($row['p1_tasks'], 'vi'),
            ],
            'project2' => [
                'en' => array_column($row['p2_tasks'], 'en'),
                'vi' => array_column($row['p2_tasks'], 'vi'),
            ],
            'quote' => ['en' => (string) $row['quote_en'], 'vi' => (string) $row['quote_vi']],
            'highlight_quote' => (bool) $row['is_highlighted'],
            'sort_order' => (int) $row['sort_order'],
        ];
    }, $members);
}

/** Escapes a task for HTML, then turns `backtick` parts into <code> (e.g. `index.php`). */
function about_task_html(string $task): string
{
    $safe = htmlspecialchars($task, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return preg_replace('/`([^`]+)`/', '<code>$1</code>', $safe);
}
