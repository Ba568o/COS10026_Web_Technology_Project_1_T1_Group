<?php
/**
 * apply_options.php — the allowed values of the job application form.
 *
 * Shared by apply.php (prints the options) and process_eoi.php (accepts only these values),
 * so the form and the server-side validation can never disagree. Add a new option here only.
 */

// (Hoang) Keep the 5 original positions plus the 4 roles linked from jobs.php so validation and the dropdown share one list.
// value => [English label, Vietnamese label]
// TODO (team) — KHI THÊM VIỆC MỚI: thêm vị trí vào đây (form và phần kiểm tra trong process_eoi.php dùng chung danh sách này).
//   Giá trị (bên trái) phải khớp cột apply_position của việc đó trong bảng jobs / database/jobs_seed.php.
$applyPositionLabels = [
    'president' => ['President', 'Chủ tịch'],
    'vice-president' => ['Vice President', 'Phó chủ tịch'],
    'manager' => ['Manager', 'Quản lý'],
    'developer' => ['Developer', 'Lập trình viên'],
    'designer' => ['Designer', 'Nhà thiết kế'],
    'support-specialist' => ['Digital Health Support Specialist', 'Chuyên viên hỗ trợ sức khỏe số'],
    'qa-tester' => ['QA Tester', 'Kiểm thử viên QA'],
    'data-analyst' => ['Health Data Analyst', 'Chuyên viên phân tích dữ liệu y tế'],
    'content-writer' => ['Content Writer', 'Biên tập nội dung y tế'],
];
$applyPositions = array_keys($applyPositionLabels);
$applyStates = ['VIC', 'NSW', 'QLD', 'SA', 'WA', 'TAS', 'NT', 'ACT'];
$applyGenders = ['male', 'female', 'other'];
$applySkills = ['html-css', 'javascript', 'php', 'sql', 'python', 'project-management'];
