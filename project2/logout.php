<?php
/**
 * logout.php — ends the current session (job seeker or HR), then shows the login chooser.
 *
 * Used by: the "Log out" button in nav.inc and manage.php (a small POST form).
 * Only POST is accepted: a plain link (GET) could be triggered by another website or an image tag
 * and sign the user out without asking, so a GET just goes back to login.php.
 */
require_once __DIR__ . '/auth/session.php';
auth_start();
header('Cache-Control: no-store');   // never keep this response in the browser cache

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 1. Empty everything stored in the session (user id, role, CSRF token...).
$_SESSION = [];

// 2. Expire the session cookie in the browser, with the same settings it was created with.
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 42000,           // a date in the past = delete the cookie
    'path' => $params['path'],
    'domain' => $params['domain'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'] ?? 'Lax',
]);

// 3. Delete the session data on the server, then go to the login chooser (303 = load it with GET).
session_destroy();
header('Location: login.php', true, 303);
exit;
