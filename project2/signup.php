<?php
/**
 * signup.php — lets a job seeker create an account (a row in the users table).
 * HR accounts cannot be created here; they are added in the database (see database/t1_health.sql).
 *
 * Flow: GET shows the form → POST checks it (auth/registration.php) → on success the password is stored
 *       as a hash and the visitor is sent to user_login.php with a "account created" message.
 * The form has novalidate: every check happens on the server in registration_errors().
 */
require_once __DIR__ . '/auth/session.php';
require_once __DIR__ . '/auth/registration.php';
auth_start();
header('Cache-Control: no-store');   // the form may hold typed data; do not cache it

// Already signed in: there is nothing to sign up for, so go to the right page.
if (auth_logged_in()) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'manager' ? 'manage.php' : 'jobs.php'));
    exit;
}

$errors = [];
// The username is printed back into the form (escaped); passwords are never printed back.
$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
$terms = isset($_POST['terms']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Returns a list of "English / Tiếng Việt" messages, empty when everything is valid.
    $errors = registration_errors($username, $_POST['password'] ?? null, $_POST['confirmation'] ?? null, $terms);
    if (!$errors) {
        try {
            register_applicant(auth_database(), $username, $_POST['password']);
            // One-time flag read by auth/login_form.php to show "Account created".
            $_SESSION['signup_success'] = true;
            header('Location: user_login.php', true, 303);
            exit;
        } catch (PDOException $e) {
            // 23000 = duplicate key: the username is already taken (users.username is UNIQUE).
            if ($e->getCode() === '23000') {
                $errors[] = 'Username unavailable. / Tên đăng nhập đã được sử dụng.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Registration unavailable. Try again later. / Chưa thể tạo tài khoản, vui lòng thử lại sau.';
            }
        }
    }
}

// Values read by header.inc and nav.inc.
$pageTitle = 'Create account - T1';
$pageStylesheet = 'login.css';   // same look as the login pages
$bodyClass = 'login-page';
$currentPage = 'signup.php';
include __DIR__ . '/header.inc';
include __DIR__ . '/nav.inc';
?>
<!-- Left: short welcome text. Right: the sign-up card. Layout comes from styles/login.css. -->
<main id="main-content" class="login-layout">
<section class="login-intro" aria-labelledby="signup-heading">
<p class="login-eyebrow"><span class="language-en">YOUR FUTURE AT T1</span><span class="language-vi">TƯƠNG LAI CỦA BẠN TẠI T1</span></p>
<h1 id="signup-heading"><span class="language-en">Create your account.</span><span class="language-vi">Tạo tài khoản.</span></h1>
<p><span class="language-en">Save your details and come back to the roles that fit you.</span><span class="language-vi">Lưu thông tin và quay lại với những vị trí phù hợp.</span></p>
</section>
<section class="login-card" aria-labelledby="signup-form-heading">
<div class="login-card-top"><span class="login-lock" aria-hidden="true"><i class="fa-solid fa-user-plus"></i></span><span class="language-en">NEW ACCOUNT</span><span class="language-vi">TÀI KHOẢN MỚI</span></div>
<h2 id="signup-form-heading"><span class="language-en">Sign up</span><span class="language-vi">Đăng ký</span></h2>
<p class="login-description"><span class="language-en">Username: 3–50 characters, starting with a letter. Password: more than 8 characters.</span><span class="language-vi">Tên đăng nhập: 3–50 ký tự, bắt đầu bằng chữ. Mật khẩu dài hơn 8 ký tự.</span></p>
<!-- Error messages from registration_errors(); role="alert" makes screen readers read them at once. -->
<?php if ($errors): ?><div role="alert" class="login-error"><?php foreach ($errors as $error): ?><p><?= auth_language_pair($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<!-- novalidate: no browser checks, the server checks everything (assignment requirement). -->
<form method="post" action="signup.php" novalidate>
<label for="username"><span class="language-en">Username</span><span class="language-vi">Tên đăng nhập</span></label>
<input id="username" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" value="<?= auth_escape($username) ?>">
<label for="password"><span class="language-en">Password</span><span class="language-vi">Mật khẩu</span></label>
<input type="password" id="password" name="password" autocomplete="new-password">
<label for="confirmation"><span class="language-en">Confirm password</span><span class="language-vi">Nhập lại mật khẩu</span></label>
<input type="password" id="confirmation" name="confirmation" autocomplete="new-password">
<label class="login-terms">
<input type="checkbox" id="terms" name="terms"<?= $terms ? ' checked' : '' ?>>
<span><?= t1_e('I agree to the ', 'Tôi đồng ý với ') ?><a href="tos.php" target="_blank" rel="noopener"><?= t1_e('Terms of Use', 'Điều khoản sử dụng') ?></a>.</span>
</label>
<button type="submit"><span class="language-en">Create account</span><span class="language-vi">Tạo tài khoản</span></button>
</form>
<p class="login-switch"><a href="user_login.php"><span class="language-en">Already registered? Sign in</span><span class="language-vi">Đã có tài khoản? Đăng nhập</span></a></p>
</section></main>
<?php include __DIR__ . '/footer.inc'; ?>
