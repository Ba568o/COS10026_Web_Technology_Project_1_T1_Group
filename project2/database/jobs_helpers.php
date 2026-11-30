<?php
// Database helpers for managing, seeding, loading, and filtering job listings.
// Uses database_connection() from settings.php and falls back to jobs_seed.php if MySQL is unavailable.
require_once __DIR__ . '/../settings.php';

// Creates the jobs table if it does not exist yet, or adds any missing columns to an older 7-column table.
function jobs_ensure_table(PDO $db): void
{
    // Define the extended columns once so both CREATE TABLE and ALTER TABLE stay in sync.
    // TEXT and LONGTEXT columns stay nullable because MySQL does not allow defaults on them when altering a populated table.
    $extraCols = [
        'category_en' => "VARCHAR(120) NOT NULL DEFAULT ''",
        'category_vi' => "VARCHAR(120) NOT NULL DEFAULT ''",
        'description_en' => 'TEXT NULL',
        'description_vi' => 'TEXT NULL',
        'reports_to_en' => "VARCHAR(120) NOT NULL DEFAULT ''",
        'reports_to_vi' => "VARCHAR(120) NOT NULL DEFAULT ''",
        'salary_display_en' => "VARCHAR(80) NOT NULL DEFAULT ''",
        'salary_display_vi' => "VARCHAR(80) NOT NULL DEFAULT ''",
        'salary_min' => 'INT UNSIGNED NULL DEFAULT NULL',
        'salary_max' => 'INT UNSIGNED NULL DEFAULT NULL',
        'location_key' => "VARCHAR(20) NOT NULL DEFAULT ''",
        'job_type_key' => "VARCHAR(20) NOT NULL DEFAULT ''",
        'experience_key' => "VARCHAR(20) NOT NULL DEFAULT ''",
        'experience_years' => 'TINYINT UNSIGNED NOT NULL DEFAULT 0',
        'experience_en' => "VARCHAR(80) NOT NULL DEFAULT ''",
        'experience_vi' => "VARCHAR(80) NOT NULL DEFAULT ''",
        'responsibilities_json' => 'LONGTEXT NULL',
        'requirements_json' => 'LONGTEXT NULL',
        'benefits_json' => 'LONGTEXT NULL',
        'apply_position' => "VARCHAR(30) NOT NULL DEFAULT ''",
        'sort_order' => 'TINYINT UNSIGNED NOT NULL DEFAULT 1',
    ];

    $extraSql = '';
    foreach ($extraCols as $col => $def) {
        $extraSql .= ",\n        $col $def";
    }

    // The first 7 columns are the original jobs table; older databases are upgraded below with ALTER TABLE.
    // Avoid separate CREATE INDEX statements because the local t1_local user only has PRIMARY KEY / ALTER privileges.
    $db->exec("CREATE TABLE IF NOT EXISTS jobs (
        reference CHAR(5) NOT NULL PRIMARY KEY,
        title_en VARCHAR(120) NOT NULL,
        title_vi VARCHAR(120) NOT NULL,
        company_en VARCHAR(120) NOT NULL,
        company_vi VARCHAR(120) NOT NULL,
        place_en VARCHAR(80) NOT NULL,
        place_vi VARCHAR(80) NOT NULL$extraSql
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Upgrade older 7-column tables in place by adding whichever extended columns are missing.
    $existing = array_map('strtolower', $db->query('SHOW COLUMNS FROM jobs')->fetchAll(PDO::FETCH_COLUMN));
    foreach ($extraCols as $col => $def) {
        if (!in_array($col, $existing, true)) {
            $db->exec("ALTER TABLE jobs ADD COLUMN $col $def");
        }
    }
}

// Inserts the default jobs from jobs_seed.php when the table is empty, and fixes HCW01's heading if needed.
function jobs_seed_if_empty(PDO $db): void
{
    // Only seed when the table has zero rows so manual edits or extra jobs are never overwritten.
    if ((int) $db->query('SELECT COUNT(*) FROM jobs')->fetchColumn() === 0) {
        $insert = $db->prepare(
            'INSERT INTO jobs (
                reference, title_en, title_vi, company_en, company_vi, place_en, place_vi,
                category_en, category_vi, description_en, description_vi,
                reports_to_en, reports_to_vi, salary_display_en, salary_display_vi,
                salary_min, salary_max, location_key, job_type_key, experience_key,
                experience_years, experience_en, experience_vi,
                responsibilities_json, requirements_json, benefits_json, apply_position, sort_order
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );

        foreach (require __DIR__ . '/jobs_seed.php' as $job) {
            // Store bilingual bullet lists as UTF-8 JSON strings so one column holds both EN and VI arrays.
            $insert->execute([
                $job['reference'],
                $job['title']['en'],
                $job['title']['vi'],
                $job['company']['en'],
                $job['company']['vi'],
                $job['location_display']['en'],
                $job['location_display']['vi'],
                $job['category_heading']['en'],
                $job['category_heading']['vi'],
                $job['description']['en'],
                $job['description']['vi'],
                $job['reports_to']['en'],
                $job['reports_to']['vi'],
                $job['salary_display']['en'],
                $job['salary_display']['vi'],
                $job['salary_min'],
                $job['salary_max'],
                $job['location_key'],
                $job['job_type_key'],
                $job['experience_key'],
                $job['experience_years'],
                $job['experience_display']['en'],
                $job['experience_display']['vi'],
                json_encode($job['responsibilities'], JSON_UNESCAPED_UNICODE),
                json_encode($job['requirements'], JSON_UNESCAPED_UNICODE),
                json_encode($job['benefits'], JSON_UNESCAPED_UNICODE),
                $job['apply_position'],
                $job['sort_order'],
            ]);
        }

        // Record the seed in app_migrations when running alongside setup_portals.php.
        if ($db->query("SHOW TABLES LIKE 'app_migrations'")->fetchColumn()) {
            $db->exec("INSERT IGNORE INTO app_migrations (name) VALUES ('jobs_seed')");
        }
    }

    // Normalize HCW01 if an older row still has an empty heading or the old "Description" label.
    // This can be removed once all seeded databases have been upgraded to the new bilingual headings.
    // $db->exec(
    //     "UPDATE jobs
    //      SET category_en = 'Content Writing | Full-time', category_vi = 'Viết nội dung | Toàn thời gian'
    //      WHERE reference = 'HCW01'
    //        AND (category_en IS NULL OR category_en = '' OR LOWER(TRIM(category_en)) = 'description')"
    // );
}

// Reshapes one flat MySQL `jobs` row into the nested bilingual structure expected by templates.
function jobs_row_to_array(array $row): array
{
    $decode = static fn(?string $json): array =>
        (is_array($d = json_decode($json ?? '', true)) ? $d : []) + ['en' => [], 'vi' => []];

    return [
        'reference' => $row['reference'],
        'title' => ['en' => $row['title_en'], 'vi' => $row['title_vi']],
        'company' => ['en' => $row['company_en'], 'vi' => $row['company_vi']],
        'category_heading' => ['en' => (string) $row['category_en'], 'vi' => (string) $row['category_vi']],
        'description' => ['en' => (string) $row['description_en'], 'vi' => (string) $row['description_vi']],
        'reports_to' => ['en' => (string) $row['reports_to_en'], 'vi' => (string) $row['reports_to_vi']],
        'salary_display' => ['en' => (string) $row['salary_display_en'], 'vi' => (string) $row['salary_display_vi']],
        'salary_min' => $row['salary_min'] === null ? null : (int) $row['salary_min'],
        'salary_max' => $row['salary_max'] === null ? null : (int) $row['salary_max'],
        'location_key' => (string) $row['location_key'],
        'location_display' => ['en' => $row['place_en'], 'vi' => $row['place_vi']],
        'job_type_key' => (string) $row['job_type_key'],
        'experience_key' => (string) $row['experience_key'],
        'experience_years' => (int) $row['experience_years'],
        'experience_display' => ['en' => (string) $row['experience_en'], 'vi' => (string) $row['experience_vi']],
        'responsibilities' => $decode($row['responsibilities_json']),
        'requirements' => $decode($row['requirements_json']),
        'benefits' => $decode($row['benefits_json']),
        'apply_position' => (string) $row['apply_position'],
        'sort_order' => (int) $row['sort_order'],
    ];
}

// Loads all job listings ordered for display, falling back to jobs_seed.php if MySQL fails.
function jobs_fetch_all(): array
{
    try {
        // Make sure the table exists and is seeded before querying.
        $db = database_connection();
        jobs_ensure_table($db);
        jobs_seed_if_empty($db);

        $rows = $db->query('SELECT * FROM jobs ORDER BY sort_order ASC, reference ASC')->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) {
            return require __DIR__ . '/jobs_seed.php';
        }

        return array_map('jobs_row_to_array', $rows);
    } catch (Throwable $e) {
        // Log the error for debugging, but keep the Jobs and Apply pages working using the local seed array.
        error_log('jobs_fetch_all: ' . $e->getMessage());
        return require __DIR__ . '/jobs_seed.php';
    }
}

// Fetches job listings filtered by salary, experience, location, and job type via SQL prepared statement.
// Falls back to in-memory filtering over jobs_seed.php only when MySQL is unavailable.
function jobs_fetch_filtered(
    string $salary = 'all',
    ?int $customMin = null,
    ?int $customMax = null,
    string $experience = 'all',
    string $location = 'all',
    string $jobType = 'all'
): array {
    // Normalize inverted custom bounds once for both SQL and fallback paths.
    if ($salary === 'other' && $customMin !== null && $customMax !== null && $customMin > $customMax) {
        [$customMin, $customMax] = [$customMax, $customMin];
    }

    try {
        $db = database_connection();
        jobs_ensure_table($db);
        jobs_seed_if_empty($db);

        $conditions = [];
        $params = [];

        if ($experience !== 'all') {
            $conditions[] = 'experience_key = ?';
            $params[] = $experience;
        }
        if ($location !== 'all') {
            $conditions[] = 'location_key = ?';
            $params[] = $location;
        }
        if ($jobType !== 'all') {
            $conditions[] = 'job_type_key = ?';
            $params[] = $jobType;
        }

        if ($salary === 'negotiable') {
            $conditions[] = '(salary_min IS NULL OR salary_max IS NULL)';
        } elseif ($salary !== 'all') {
            // Keep null-bound negotiable roles out of numeric USD buckets.
            $conditions[] = 'salary_min IS NOT NULL AND salary_max IS NOT NULL';
            if ($salary === 'under-1200') {
                $conditions[] = 'salary_min < ?';
                $params[] = 1200;
            } elseif ($salary === '400-800') {
                $conditions[] = 'salary_max >= ? AND salary_min <= ?';
                $params[] = 400;
                $params[] = 800;
            } elseif ($salary === '800-1200') {
                $conditions[] = 'salary_max >= ? AND salary_min < ?';
                $params[] = 800;
                $params[] = 1200;
            } elseif ($salary === '1200-2000') {
                $conditions[] = 'salary_max >= ? AND salary_min <= ?';
                $params[] = 1200;
                $params[] = 2000;
            } elseif ($salary === 'over-2000') {
                $conditions[] = 'salary_max > ?';
                $params[] = 2000;
            } elseif ($salary === 'other') {
                if ($customMin !== null) {
                    $conditions[] = 'salary_max >= ?';
                    $params[] = $customMin;
                }
                if ($customMax !== null) {
                    $conditions[] = 'salary_min <= ?';
                    $params[] = $customMax;
                }
            } else {
                return [];
            }
        }

        $sql = 'SELECT * FROM jobs';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY sort_order ASC, reference ASC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return [] directly when zero rows match the filters; never fall back to all seed jobs here.
        return array_map('jobs_row_to_array', $rows);
    } catch (Throwable $e) {
        error_log('jobs_fetch_filtered: ' . $e->getMessage());
        $seedJobs = require __DIR__ . '/jobs_seed.php';
        return array_values(array_filter($seedJobs, static function (array $job) use (
            $salary, $customMin, $customMax, $experience, $location, $jobType
        ): bool {
            if (!jobs_matches_salary($job, $salary, $customMin, $customMax)) {
                return false;
            }
            if ($experience !== 'all' && ($job['experience_key'] ?? '') !== $experience) {
                return false;
            }
            if ($location !== 'all' && ($job['location_key'] ?? '') !== $location) {
                return false;
            }
            if ($jobType !== 'all' && ($job['job_type_key'] ?? '') !== $jobType) {
                return false;
            }
            return true;
        }));
    }
}

// Finds a single job by its 5-character reference code (ignoring case and extra spaces).
function jobs_find_by_reference(string $ref): ?array
{
    $target = strtoupper(trim($ref));
    if ($target === '') {
        return null;
    }
    foreach (jobs_fetch_all() as $job) {
        if (strtoupper(trim($job['reference'])) === $target) {
            return $job;
        }
    }
    return null;
}

// Checks whether a job's USD salary range matches the selected filter bucket or custom min/max range.
function jobs_matches_salary(array $job, string $salaryKey, ?int $customMin = null, ?int $customMax = null): bool
{
    if ($salaryKey === 'all') {
        return true;
    }

    $min = isset($job['salary_min']) && is_numeric($job['salary_min']) ? (int) $job['salary_min'] : null;
    $max = isset($job['salary_max']) && is_numeric($job['salary_max']) ? (int) $job['salary_max'] : null;
    $negotiable = ($min === null || $max === null);

    // Handle negotiable jobs separately so null bounds never evaluate as < 1200 and leak into numeric buckets.
    if ($salaryKey === 'negotiable') {
        return $negotiable;
    }
    if ($negotiable) {
        return false;
    }

    // For custom "other" ranges, swap reversed inputs and check if [min, max] overlaps [customMin, customMax].
    if ($salaryKey === 'other') {
        if ($customMin !== null && $customMax !== null && $customMin > $customMax) {
            [$customMin, $customMax] = [$customMax, $customMin];
        }
        return ($customMin === null || $max >= $customMin) && ($customMax === null || $min <= $customMax);
    }

    // Match preset USD salary buckets by checking interval overlap with the job's [min, max] range.
    return match ($salaryKey) {
        'under-1200' => $min < 1200,
        '400-800' => $max >= 400 && $min <= 800,
        '800-1200' => $max >= 800 && $min < 1200,
        '1200-2000' => $max >= 1200 && $min <= 2000,
        'over-2000' => $max > 2000,
        default => false,
    };
}

/**
 * Job Pulse summary for the home page (index.php), built from the same rows as jobs.php.
 *
 * When the jobs table changes (new role, new salary, new city), the home page updates by itself.
 * If MySQL is down, jobs_fetch_all() falls back to jobs_seed.php, so the chart still shows.
 *
 * Returns:
 *   'jobs'        every job as returned by jobs_fetch_all() (for the role ticker)
 *   'rows'        chart rows: highest salary ceiling first, negotiable salaries last.
 *                 Each row: reference, title[en/vi], min, max (int|null), hot (bool), city[en/vi],
 *                 category[en/vi] (from category_heading), experience[en/vi]
 *   'total'       number of open roles
 *   'cities'      [['name' => [en, vi], 'count' => n], ...] most roles first
 *   'city_max'    largest role count in one city (length of the longest city bar)
 *   'salary_low'  lowest salary_min (null when every salary is negotiable)
 *   'salary_high' highest salary_max (null when every salary is negotiable)
 *   'entry'       roles that need no experience
 *   'scale'       right end of the salary axis: salary_high rounded up to a round step ($1k, $2k, $2.5k, $5k…)
 *   'ticks'       axis labels in USD, from 0 to scale
 *   'step'        gap between two ticks (also the gridline spacing in styles/index.css)
 */
function jobs_pulse_summary(int $hotCount = 2): array
{
    $jobs = jobs_fetch_all();

    // Short city name: drop ", Vietnam" (and ", Việt Nam"); the Vietnamese "Thành phố …" (City of …) becomes "TP. …".
    $cityName = static function (array $place): array {
        $en = trim(explode(',', (string) ($place['en'] ?? ''))[0]);
        $vi = trim(explode(',', (string) ($place['vi'] ?? ''))[0]);
        $vi = preg_replace('/^Thành phố\s+/u', 'TP. ', $vi);
        return ['en' => $en, 'vi' => $vi !== '' ? $vi : $en];
    };
    // "Software Development | Full-time" → "Software Development".
    $firstPart = static fn (string $text): string => trim(explode('|', $text)[0]);

    $rows = [];
    $cities = [];
    $entry = 0;
    foreach ($jobs as $job) {
        $min = isset($job['salary_min']) && is_numeric($job['salary_min']) ? (int) $job['salary_min'] : null;
        $max = isset($job['salary_max']) && is_numeric($job['salary_max']) ? (int) $job['salary_max'] : null;
        if ($min === null || $max === null) {
            $min = $max = null; // only half a range is treated as negotiable
        } elseif ($min > $max) {
            [$min, $max] = [$max, $min];
        }
        $city = $cityName($job['location_display'] ?? []);
        $rows[] = [
            'reference' => (string) $job['reference'],
            'title' => $job['title'],
            'min' => $min,
            'max' => $max,
            'hot' => false,
            'city' => $city,
            'category' => [
                'en' => $firstPart((string) ($job['category_heading']['en'] ?? '')),
                'vi' => $firstPart((string) ($job['category_heading']['vi'] ?? '')),
            ],
            'experience' => $job['experience_display'] ?? ['en' => '', 'vi' => ''],
        ];

        $key = $city['en'];
        if (!isset($cities[$key])) {
            $cities[$key] = ['name' => $city, 'count' => 0];
        }
        $cities[$key]['count']++;

        if ((int) ($job['experience_years'] ?? 0) === 0) {
            $entry++;
        }
    }

    // Highest salary ceiling first; negotiable salaries (null) go to the bottom.
    usort($rows, static function (array $a, array $b): int {
        if ($a['max'] === null || $b['max'] === null) {
            return ($a['max'] === null) <=> ($b['max'] === null);
        }
        return [$b['max'], $b['min']] <=> [$a['max'], $a['min']];
    });
    // The first $hotCount roles with a salary are marked HOT.
    $marked = 0;
    foreach ($rows as &$row) {
        if ($row['max'] !== null && $marked < $hotCount) {
            $row['hot'] = true;
            $marked++;
        }
    }
    unset($row);

    $cities = array_values($cities);
    usort($cities, static fn (array $a, array $b): int => $b['count'] <=> $a['count']);

    $mins = array_filter(array_column($rows, 'min'), static fn ($v) => $v !== null);
    $maxs = array_filter(array_column($rows, 'max'), static fn ($v) => $v !== null);
    $low = $mins ? min($mins) : null;
    $high = $maxs ? max($maxs) : null;

    // Axis: pick the smallest "round" step that needs at most 5 gaps, then round the top salary up to it.
    // $3,000 → $0 $1k $2k $3k;  $4,500 → $0 … $5k;  $7,000 → $0 $2k $4k $6k $8k.
    $top = max(1000, $high ?? 1000);
    foreach ([1000, 2000, 2500, 5000, 10000, 20000, 25000, 50000] as $step) {
        $scale = (int) (ceil($top / $step) * $step);
        if ($scale / $step <= 5) {
            break;
        }
    }
    $ticks = range(0, $scale, $step);

    return [
        'jobs' => $jobs,
        'rows' => $rows,
        'total' => count($rows),
        'cities' => $cities,
        'city_max' => $cities ? max(array_column($cities, 'count')) : 1,
        'salary_low' => $low,
        'salary_high' => $high,
        'entry' => $entry,
        'scale' => $scale,
        'step' => $step,
        'ticks' => $ticks,
    ];
}
