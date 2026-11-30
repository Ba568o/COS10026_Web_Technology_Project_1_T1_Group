<?php
/**
 * process_eoi.php — receives the job application form from apply.php,
 * validates every field on the server and stores one row in the eoi table.
 *
 * Flow (Post/Redirect/Get):
 *   apply.php --POST--> process_eoi.php --303 redirect--> apply.php
 *   - Success: the new EOInumber is put in $_SESSION['apply_eoi'] and apply.php shows it.
 *   - Errors:  the messages and the cleaned values go in $_SESSION['apply_form'];
 *              apply.php shows the messages and fills the form in again.
 * Redirecting after the POST means a browser refresh cannot insert the same application twice.
 *
 * This page prints no HTML of its own. Opening it directly (GET), or posting
 * without the form's fields, sends the visitor back to apply.php.
 */
require_once __DIR__ . '/auth/session.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/database/eoi_helpers.php';
require_once __DIR__ . '/database/jobs_helpers.php';
require_once __DIR__ . '/includes/apply_options.php';   // $applyPositions, $applyStates, $applyGenders, $applySkills
auth_start();

/** Sends the browser back to the application form and stops this script. */
function process_eoi_back(): void
{
    // 303 tells the browser to load apply.php with GET, so the POST is not repeated on refresh.
    header('Location: apply.php#application', true, 303);
    exit;
}

/** Stores the error messages and the typed values for apply.php, then returns to the form. */
function process_eoi_fail(array $errors, array $values): void
{
    // apply.php reads this once and removes it (a "flash" message).
    $_SESSION['apply_form'] = ['errors' => $errors, 'values' => $values];
    process_eoi_back();
}

/** Trims posted text and removes tags or extra slashes; anything that is not a string becomes ''. */
function process_eoi_clean($value): string
{
    if (!is_string($value)) return '';
    return trim(strip_tags(stripslashes($value)));
}

// ---------------------------------------------------------------------------
// 1. Block direct access
// ---------------------------------------------------------------------------
// Only a POST from the form may use this page. Typing the URL (GET) goes back to the form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    process_eoi_back();
}

// When an upload is larger than PHP's post_max_size, PHP drops the whole request body,
// so $_POST is empty even though the form was sent. Tell the user instead of silently redirecting.
if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    process_eoi_fail(['The form was too large to send. Keep the CV at 5 MB or smaller. / Dữ liệu gửi quá lớn. CV tối đa 5 MB.'], []);
}

// The real form always sends these text inputs (an empty box sends '').
// If one is missing, the request did not come from apply.php, so return to the form.
// Radio buttons, checkboxes and selects with a disabled placeholder are not listed:
// browsers leave them out when nothing is chosen, and the checks below report that.
foreach (['first_name', 'last_name', 'date_of_birth', 'email', 'phone', 'street_address', 'suburb', 'postcode', 'job_reference', 'other_skills'] as $key) {
    if (!array_key_exists($key, $_POST)) {
        process_eoi_back();
    }
}

// ---------------------------------------------------------------------------
// 2. Read and sanitise every field
// ---------------------------------------------------------------------------
$values = [];
foreach (['first_name', 'last_name', 'date_of_birth', 'gender', 'email', 'phone', 'street_address', 'suburb', 'state', 'postcode', 'job_reference', 'position', 'other_skills'] as $key) {
    $values[$key] = process_eoi_clean($_POST[$key] ?? null);
}
// Codes are stored in upper case so "dhs02" and "DHS02" are the same job.
$values['job_reference'] = strtoupper($values['job_reference']);
$values['state'] = strtoupper($values['state']);

// Keep only skill values that appear on the form, each once.
$values['skills'] = [];
foreach (is_array($_POST['skills'] ?? null) ? $_POST['skills'] : [] as $skill) {
    $skill = process_eoi_clean($skill);
    if (in_array($skill, $applySkills, true) && !in_array($skill, $values['skills'], true)) {
        $values['skills'][] = $skill;
    }
}
// An unticked checkbox is not sent at all, so isset() tells whether the terms were accepted.
$values['terms'] = isset($_POST['terms']);

// ---------------------------------------------------------------------------
// 3. Validate formats (all checks run here; the form has novalidate)
// ---------------------------------------------------------------------------
// Each message is "English / Tiếng Việt"; apply.php shows the half that matches the language.
$errors = [];

// Names: 1–50 letters. \p{L} accepts accented letters such as "Nguyễn"; spaces, dots, apostrophes and hyphens are allowed.
if ($values['first_name'] === '' || mb_strlen($values['first_name']) > 50 || !preg_match("/^[\\p{L}\\s.'-]+$/u", $values['first_name'])) {
    $errors[] = 'First name: 1–50 letters. / Tên: 1–50 chữ.';
}
if ($values['last_name'] === '' || mb_strlen($values['last_name']) > 50 || !preg_match("/^[\\p{L}\\s.'-]+$/u", $values['last_name'])) {
    $errors[] = 'Last name: 1–50 letters. / Họ: 1–50 chữ.';
}

// Date of birth must be a real date (YYYY-MM-DD from <input type="date">).
// Formatting it again and comparing rejects impossible dates such as 2024-02-31.
$dob = DateTime::createFromFormat('!Y-m-d', $values['date_of_birth']);
if (!$dob || $dob->format('Y-m-d') !== $values['date_of_birth']) {
    $errors[] = 'Enter a valid date of birth. / Nhập ngày sinh hợp lệ.';
} else {
    $age = $dob->diff(new DateTime('today'))->y;
    if ($age < 15 || $age > 80) $errors[] = 'Age must be from 15 to 80. / Tuổi từ 15 đến 80.';
}

if (!in_array($values['gender'], $applyGenders, true)) $errors[] = 'Choose a gender. / Chọn giới tính.';

// 254 characters is the longest valid email address.
if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 254) {
    $errors[] = 'Enter a valid email. / Nhập email hợp lệ.';
}

// Phone: 8–15 digits, at most 15 characters (spaces and + ( ) - are allowed between digits).
$phoneDigits = preg_replace('/\D/', '', $values['phone']);
if ($values['phone'] === '' || strlen($values['phone']) > 15 || strlen($phoneDigits) < 8) {
    $errors[] = 'Phone: 8–15 digits, maximum 15 characters. / Số điện thoại: 8–15 chữ số, tối đa 15 ký tự.';
}

if ($values['street_address'] === '' || mb_strlen($values['street_address']) > 100) $errors[] = 'Street address is required, maximum 100 characters. / Địa chỉ tối đa 100 ký tự.';
if ($values['suburb'] === '' || mb_strlen($values['suburb']) > 50) $errors[] = 'Suburb is required, maximum 50 characters. / Quận hoặc thành phố tối đa 50 ký tự.';
if (!in_array($values['state'], $applyStates, true)) $errors[] = 'Choose a state. / Chọn bang.';
if (!preg_match('/^\d{4}$/', $values['postcode'])) $errors[] = 'Postcode must be 4 digits. / Mã bưu chính gồm 4 số.';

// (Hoang) Check both the 5-character format and that the reference belongs to an active opening.
if (!preg_match('/^[A-Z0-9]{5}$/', $values['job_reference'])) {
    $errors[] = 'Job reference must be 5 letters or digits. / Mã việc gồm 5 chữ hoặc số.';
} elseif (jobs_find_by_reference($values['job_reference']) === null) {
    $errors[] = 'Job reference does not match an active opening. / Mã việc không tồn tại trong danh sách đang tuyển.';
}

if (!in_array($values['position'], $applyPositions, true)) $errors[] = 'Choose a position. / Chọn vị trí.';
if (mb_strlen($values['other_skills']) > 500) $errors[] = 'Other skills: maximum 500 characters. / Kỹ năng khác tối đa 500 ký tự.';
if (!$values['terms']) $errors[] = 'Please accept the terms. / Vui lòng đồng ý điều khoản.';

// ---------------------------------------------------------------------------
// 4. Validate the uploaded CV
// ---------------------------------------------------------------------------
$cv = $_FILES['cv'] ?? null;
$cvData = '';
$cvName = '';
$cvMime = '';
if (!is_array($cv) || !isset($cv['error']) || is_array($cv['error']) || $cv['error'] === UPLOAD_ERR_NO_FILE) {
    // No file chosen (or a tampered request that sent several files under one name).
    $errors[] = 'Upload a CV. / Hãy tải CV lên.';
} elseif ($cv['error'] === UPLOAD_ERR_INI_SIZE || $cv['error'] === UPLOAD_ERR_FORM_SIZE) {
    $errors[] = 'CV must be 5 MB or smaller. / CV tối đa 5 MB.';
} elseif ($cv['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($cv['tmp_name'])) {
    // is_uploaded_file() confirms the temporary file really came from this upload.
    $errors[] = 'The CV could not be uploaded. / Không tải được CV.';
} else {
    // basename() drops any folder path a browser may send with the file name.
    $cvName = process_eoi_clean(basename((string) $cv['name']));
    $extension = strtolower(pathinfo($cvName, PATHINFO_EXTENSION));
    if (!in_array($extension, ['pdf', 'doc', 'docx'], true)) $errors[] = 'CV must be PDF, DOC or DOCX. / CV phải là PDF, DOC hoặc DOCX.';
    if ($cv['size'] < 1 || $cv['size'] > 5 * 1024 * 1024) $errors[] = 'CV must be 5 MB or smaller. / CV tối đa 5 MB.';
    if (!$errors) {
        // Read the file only when everything else is valid, so a bad form never loads a large file.
        $cvData = file_get_contents($cv['tmp_name']);
        if ($cvData === false || $cvData === '') $errors[] = 'The CV file is empty. / Tệp CV trống.';
        // The MIME type is detected from the file content, not taken from the browser.
        $detected = function_exists('mime_content_type') ? mime_content_type($cv['tmp_name']) : false;
        $cvMime = is_string($detected) ? substr($detected, 0, 100) : 'application/octet-stream';
        // cv_name holds 255 characters; keep the end so the extension survives.
        if (strlen($cvName) > 255) $cvName = substr($cvName, -255);
    }
}

// Any error: back to the form with the messages. The CV is never kept, so the user chooses it again.
if ($errors) {
    process_eoi_fail($errors, $values);
}

// ---------------------------------------------------------------------------
// 5. Save the application
// ---------------------------------------------------------------------------
try {
    $db = database_connection();   // settings.php: one shared PDO connection
    eoi_ensure_table($db);         // creates the eoi table if it does not exist yet

    // Prepared statement: values are sent separately from the SQL, so input cannot change the query.
    // status is not listed, so MySQL uses its default value 'New'.
    $insert = $db->prepare('INSERT INTO eoi
        (first_name, last_name, date_of_birth, gender, email, phone, street_address, suburb, state, postcode,
         job_reference, position, skills, other_skills, cv_name, cv_mime, cv, terms)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $insert->execute([
        $values['first_name'], $values['last_name'], $values['date_of_birth'], $values['gender'],
        $values['email'], $values['phone'], $values['street_address'], $values['suburb'],
        $values['state'], $values['postcode'], $values['job_reference'], $values['position'],
        // Skills are stored as a JSON list, e.g. ["php","sql"]; manage.php decodes it for display.
        json_encode($values['skills'], JSON_UNESCAPED_UNICODE),
        $values['other_skills'], $cvName, $cvMime, $cvData, 1,
    ]);

    // EOInumber is AUTO_INCREMENT; lastInsertId() returns the number MySQL just gave this row.
    $_SESSION['apply_eoi'] = (int) $db->lastInsertId();
    process_eoi_back();
} catch (PDOException $exception) {
    // The technical message goes to the server log only; the visitor sees a short message.
    error_log('process_eoi save error: ' . $exception->getMessage());
    process_eoi_fail(['The application could not be saved. Please try again later. / Không lưu được đơn, vui lòng thử lại sau.'], $values);
}
