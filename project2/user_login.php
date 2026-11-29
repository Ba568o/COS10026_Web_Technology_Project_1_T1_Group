<?php
/**
 * user_login.php — sign-in page for job seekers (accounts in the users table, created on signup.php).
 * After signing in, the visitor returns to the page they came from (or the home page).
 *
 * The page itself is shared with hr_login.php: auth/login_form.php checks the password and prints the form.
 * $portal tells it which table to check ('user' → users).
 */
$portal = 'user';
require __DIR__ . '/auth/login_form.php';
