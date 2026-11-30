<?php
/**
 * auth/users.php — the two account tables and password checking. Requirement A6.
 *   users     job seekers (created on signup.php)
 *   hr_users  HR staff (created in the database; admin / admin is required by the assignment)
 * Passwords are stored only as password_hash() values (bcrypt) and checked with password_verify().
 * auth_verify() also locks an account for 10 minutes after 5 wrong passwords in a row.
 */
require_once __DIR__ . '/../settings.php';
/** Opens MySQL and creates the user and HR tables if they are missing. */
function auth_database(): PDO
{
    $db = database_connection();
    // Create the applicant table on the first call.
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
        locked_until DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    // Users are applicants only. Drop the old role column when it is still there.
    if ($db->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch()) {
        $db->exec('ALTER TABLE users DROP COLUMN role');
    }
    // HR accounts live in their own table and are not created by signup.
    $db->exec("CREATE TABLE IF NOT EXISTS hr_users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
        locked_until DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    // Assignment requirement: one HR account with username "admin" and password "admin".
    // If the HR table is empty (e.g. the SQL file was not imported), create it so manage.php can always be reached.
    // The password is stored only as a password_hash() value, never as plain text.
    if ((int) $db->query('SELECT COUNT(*) FROM hr_users')->fetchColumn() === 0) {
        $db->prepare('INSERT INTO hr_users (username, password_hash) VALUES (?, ?)')
            ->execute(['admin', password_hash('admin', PASSWORD_DEFAULT)]);
    }
    return $db;
}
/** Wrong passwords allowed before an account is locked, and how long the lock lasts. */
const AUTH_MAX_FAILED_ATTEMPTS = 5;
const AUTH_LOCK_MINUTES = 10;

/**
 * Checks a password against the stored hash. User and HR use separate tables.
 * After AUTH_MAX_FAILED_ATTEMPTS wrong passwords in a row, the account is locked for AUTH_LOCK_MINUTES
 * (failed_attempts / locked_until columns). Returns null for a wrong password, an unknown user or a locked account,
 * so the login page shows the same message in every case and does not reveal which usernames exist.
 */
function auth_verify(PDO $db, string $username, string $password, string $portal = 'user'): ?array
{
    // Each portal checks only its own table. $table is one of two fixed names, never user input.
    $table = $portal === 'hr' ? 'hr_users' : 'users';
    $stmt = $db->prepare("SELECT id, username, password_hash, failed_attempts, locked_until FROM $table WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if (!$user) {
        return null;
    }

    // Still locked: refuse without even checking the password.
    if ($user['locked_until'] !== null && strtotime((string) $user['locked_until']) > time()) {
        return null;
    }

    // password_verify compares the typed password with the stored hash.
    if (!password_verify($password, $user['password_hash'])) {
        $attempts = (int) $user['failed_attempts'] + 1;
        if ($attempts >= AUTH_MAX_FAILED_ATTEMPTS) {
            // Lock the account and start counting again after the lock ends.
            $lockUntil = date('Y-m-d H:i:s', time() + AUTH_LOCK_MINUTES * 60);
            $db->prepare("UPDATE $table SET failed_attempts = 0, locked_until = ? WHERE id = ?")->execute([$lockUntil, $user['id']]);
        } else {
            $db->prepare("UPDATE $table SET failed_attempts = ? WHERE id = ?")->execute([$attempts, $user['id']]);
        }
        return null;
    }

    // Correct password: clear the counter and any old lock.
    if ((int) $user['failed_attempts'] !== 0 || $user['locked_until'] !== null) {
        $db->prepare("UPDATE $table SET failed_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$user['id']]);
    }
    return ['id' => $user['id'], 'username' => $user['username'], 'role' => $portal === 'hr' ? 'manager' : 'applicant'];
}
