<?php
/**
 * hr_login.php — sign-in page for HR staff (accounts in the hr_users table, e.g. admin / admin).
 * After signing in, HR is sent to manage.php.
 *
 * The page itself is shared with user_login.php: auth/login_form.php checks the password and prints the form.
 * $portal tells it which table to check ('hr' → hr_users).
 */
$portal = 'hr';
require __DIR__ . '/auth/login_form.php';
