<?php
/**
 * hr_cv.php — downloads the CV stored with one EOI (HR only).
 *
 * Used by:  the "CV" link on each row of manage.php  →  hr_cv.php?eoi=<EOInumber>
 * Reads:    eoi.cv_name, eoi.cv_mime, eoi.cv (the file is stored in the database as a MEDIUMBLOB)
 * Security: - auth_require_hr() sends anyone who is not a signed-in HR user to the login page.
 *           - The EOI number must be a positive whole number (FILTER_VALIDATE_INT).
 *           - The file is always sent as a download (attachment, octet-stream, nosniff, sandbox),
 *             so an uploaded file can never run as a web page inside this site.
 */
require_once __DIR__ . '/auth/session.php';
auth_require_hr();   // also loads auth/users.php, which provides auth_database()

// 1. Read and check ?eoi= (null or false when missing or not a number).
$id = filter_input(INPUT_GET, 'eoi', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);   // Bad Request
    exit('Invalid EOI.');
}

try {
    // 2. Load the CV of that application (prepared statement: the id is sent separately from the SQL).
    $stmt = auth_database()->prepare('SELECT cv_name, cv_mime, cv FROM eoi WHERE EOInumber = ?');
    $stmt->execute([$id]);
    $cv = $stmt->fetch();
    if (!$cv || $cv['cv'] === '') {
        http_response_code(404);   // Not Found
        exit('CV not found.');
    }

    // 3. Clean the stored file name: no folders, no line breaks (a line break could inject an extra HTTP header).
    $name = str_replace(["\r", "\n"], '', basename($cv['cv_name']));

    // 4. Send the file as a download only.
    header('X-Content-Type-Options: nosniff');                       // the browser must not guess the type
    header("Content-Security-Policy: sandbox; default-src 'none'");  // nothing in the file may run
    header('Content-Type: application/octet-stream');                // "just bytes", never HTML
    // filename = a safe ASCII fallback; filename* = the real name, URL-encoded (works with Vietnamese letters).
    header("Content-Disposition: attachment; filename=\"cv-" . $id . "\"; filename*=UTF-8''" . rawurlencode($name));
    header('Content-Length: ' . strlen($cv['cv']));
    echo $cv['cv'];
} catch (PDOException $e) {
    // Database problem: log the detail for the team, show a short message to the user.
    error_log($e->getMessage());
    http_response_code(503);   // Service Unavailable
    echo 'CV unavailable.';
}
