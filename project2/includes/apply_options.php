<?php
/**
 * apply_options.php — the allowed values of the job application form.
 *
 * Shared by apply.php (prints the options) and process_eoi.php (accepts only these values),
 * so the form and the server-side validation can never disagree. Add a new option here only.
 */

// (Hoang) Keep the 5 original positions plus the 4 roles linked from jobs.php so validation and the dropdown share one list.
// value => [English label, Vietnamese label]
// TODO (team) — WHEN ADDING A JOB: add its position here too (the form and the checks in process_eoi.php share this list).
//   The key (left) must match that job's apply_position column in the jobs table / database/jobs_seed.php.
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
