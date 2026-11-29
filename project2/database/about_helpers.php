<?php
/**
 * about_helpers.php — the `about` table: each team member's role and contributions to Project 1 and Project 2.
 * Used by about.php. Follows the same pattern as jobs_helpers.php:
 *   about_ensure_table()   creates the table when it is missing
 *   about_seed_if_empty()  inserts the rows from about_seed.php when the table has no rows
 *   about_fetch_members()  reads every member, ordered for display
 */
require_once __DIR__ . '/../settings.php';

/** Creates the `about` table if it does not exist yet. Bilingual lists are stored as JSON: {"en": [...], "vi": [...]}. */
function about_ensure_table(PDO $db): void
{
    $db->exec("CREATE TABLE IF NOT EXISTS about (
        student_id CHAR(9) NOT NULL,                     -- Swinburne student ID, one row per member
        full_name VARCHAR(80) NOT NULL,
        role_en VARCHAR(120) NOT NULL,
        role_vi VARCHAR(120) NOT NULL,
        role_class VARCHAR(30) NOT NULL DEFAULT 'role-developer',
        assigned_page VARCHAR(40) NOT NULL DEFAULT '',
        project1_tasks_json TEXT NOT NULL,                -- Project 1 (HTML/CSS) tasks
        project2_tasks_json TEXT NOT NULL,                -- Project 2 (PHP/MySQL) tasks
        quote_en VARCHAR(400) NOT NULL DEFAULT '',
        quote_vi VARCHAR(400) NOT NULL DEFAULT '',
        highlight_quote TINYINT(1) NOT NULL DEFAULT 0,
        sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (student_id),
        KEY about_sort (sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

/** Inserts the default members from about_seed.php, only when the table is empty (manual edits are never overwritten). */
function about_seed_if_empty(PDO $db): void
{
    if ((int) $db->query('SELECT COUNT(*) FROM about')->fetchColumn() > 0) {
        return;
    }
    $insert = $db->prepare('INSERT INTO about
        (student_id, full_name, role_en, role_vi, role_class, assigned_page,
         project1_tasks_json, project2_tasks_json, quote_en, quote_vi, highlight_quote, sort_order)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach (require __DIR__ . '/about_seed.php' as $member) {
        $insert->execute([
            $member['student_id'], $member['full_name'], $member['role']['en'], $member['role']['vi'],
            $member['role_class'], $member['assigned_page'],
            json_encode($member['project1'], JSON_UNESCAPED_UNICODE),
            json_encode($member['project2'], JSON_UNESCAPED_UNICODE),
            $member['quote']['en'], $member['quote']['vi'],
            $member['highlight_quote'] ? 1 : 0, $member['sort_order'],
        ]);
    }
}

/** Turns one flat table row into the nested bilingual array used by about.php (same shape as about_seed.php). */
function about_row_to_array(array $row): array
{
    // A broken or empty JSON value becomes empty EN/VI lists instead of an error.
    $decode = static fn(?string $json): array =>
        (is_array($d = json_decode($json ?? '', true)) ? $d : []) + ['en' => [], 'vi' => []];

    return [
        'student_id' => (string) $row['student_id'],
        'full_name' => (string) $row['full_name'],
        'role' => ['en' => (string) $row['role_en'], 'vi' => (string) $row['role_vi']],
        'role_class' => (string) $row['role_class'],
        'assigned_page' => (string) $row['assigned_page'],
        'project1' => $decode($row['project1_tasks_json']),
        'project2' => $decode($row['project2_tasks_json']),
        'quote' => ['en' => (string) $row['quote_en'], 'vi' => (string) $row['quote_vi']],
        'highlight_quote' => (bool) $row['highlight_quote'],
        'sort_order' => (int) $row['sort_order'],
    ];
}

/**
 * Returns every member from MySQL, in display order.
 * Returns null when the database cannot be reached, so about.php can show a short notice
 * instead of contributions that did not come from the database.
 */
function about_fetch_members(): ?array
{
    try {
        $db = database_connection();
        about_ensure_table($db);
        about_seed_if_empty($db);
        $rows = $db->query('SELECT * FROM about ORDER BY sort_order ASC, full_name ASC')->fetchAll(PDO::FETCH_ASSOC);
        return array_map('about_row_to_array', $rows);
    } catch (PDOException $exception) {
        error_log('about_fetch_members: ' . $exception->getMessage());
        return null;
    }
}

/** Escapes a task for HTML, then turns `backtick` parts into <code> (e.g. `index.php`). */
function about_task_html(string $task): string
{
    $safe = htmlspecialchars($task, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return preg_replace('/`([^`]+)`/', '<code>$1</code>', $safe);
}
