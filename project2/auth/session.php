<?php
/**
 * auth/session.php — session, sign-in checks, CSRF tokens and HTML escaping. Loaded by almost every page.
 *
 *   auth_start()          start the PHP session once (HttpOnly, SameSite=Lax cookie)
 *   auth_csrf_*()         one random token per session for forms that change data (manage.php)
 *   auth_escape()         make any text safe to print in HTML
 *   auth_language_pair()  print the active-language half of an "English / Vietnamese" message
 *   auth_logged_in()      true while someone is signed in (signed out after 30 minutes without activity)
 *   auth_require_login()  send visitors who are not signed in to login.php
 *   auth_require_hr()     allow only HR accounts that still exist in hr_users
 * Session keys used: user_id, username, role ('applicant' | 'manager'), last_active, auth_version, return_to, csrf_token.
 */

require_once __DIR__ . '/../includes/lang.php'; // t1_text(): the language chosen in the gear menu

/** Starts the session once, with a cookie the browser script cannot read. */
function auth_start(): void
{
    // Do nothing when a page already started the session.
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    // HttpOnly keeps page scripts from reading the session cookie.
    session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax']);
    session_start();
}
/**
 * CSRF protection for forms that change data (manage.php delete / status).
 * Each session gets one random token; every such form sends it back in a hidden field,
 * and the POST is refused when it does not match. A page on another website cannot know the token.
 */
function auth_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input that carries the token; print it inside every POST form that changes data. */
function auth_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . auth_csrf_token() . '">';
}

/** True when the posted token matches this session's token (hash_equals avoids timing leaks). */
function auth_csrf_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $sent);
}

/** Encodes text so it is safe to print inside HTML. */
function auth_escape(string $value): string
{
    // Encode quotes and tags before the value is printed in HTML.
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Takes an "English / Vietnamese" message (as stored by the form handlers) and returns only the part
 * for the active language, HTML-escaped. Falls back to the whole text when there is no " / ".
 */
function auth_language_pair(string $value): string
{
    $parts = explode(' / ', $value, 2);
    return auth_escape(t1_text($parts[0], $parts[1] ?? $parts[0]));
}
/** True when a login session exists and has been used within 30 minutes. */
function auth_logged_in(): bool
{
    // Version 2 ignores sessions created by the older login code.
    if (empty($_SESSION['user_id']) || ($_SESSION['auth_version'] ?? 0) !== 2) return false;
    // 1800 seconds is the 30-minute idle limit.
    if (time() - ($_SESSION['last_active'] ?? 0) > 1800) {
        unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'], $_SESSION['last_active']);
        return false;
    }
    $_SESSION['last_active'] = time();
    return true;
}
/** Sends a visitor who is not signed in back to the login chooser. */
function auth_require_login(): void
{
    auth_start();
    header('Cache-Control: no-store');
    if (!auth_logged_in()) {
        // Save this page name so login can return here afterwards.
        $_SESSION['return_to'] = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
        header('Location: login.php');
        exit;
    }
}

/** Allows the page only for an HR account that still exists in hr_users. */
function auth_require_hr(): void
{
    auth_require_login();
    // Applicant sessions are rejected before any HR query runs.
    if (($_SESSION['role'] ?? '') !== 'manager') {
        http_response_code(403);
        exit('HR access only / Chỉ dành cho HR.');
    }
    require_once __DIR__ . '/users.php';
    // The id and username must still match a real hr_users row.
    $check = auth_database()->prepare('SELECT id FROM hr_users WHERE id = ? AND username = ?');
    $check->execute([$_SESSION['user_id'], $_SESSION['username']]);
    if (!$check->fetch()) {
        unset($_SESSION['user_id'], $_SESSION['role']);
        header('Location: hr_login.php'); exit;
    }
}
