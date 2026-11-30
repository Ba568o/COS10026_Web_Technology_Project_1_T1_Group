<?php
/**
 * auth/login_form.php — the shared sign-in page behind user_login.php and hr_login.php.
 *
 * Input:  $portal, set by the page that includes this file: 'user' (users table) or 'hr' (hr_users table).
 * Flow:   GET  → print the form
 *         POST → check username + password with auth_verify() (auth/users.php)
 *                success → new session id, user stored in the session, redirect (303)
 *                failure → one general message for wrong details AND locked accounts,
 *                          so the page never reveals which usernames exist
 * After login: HR goes to manage.php; a job seeker goes back to $_SESSION['return_to'] when that page
 * is on the allowed list, otherwise to the home page.
 */
require_once dirname(__DIR__) . '/auth/session.php';
auth_start();
header('Cache-Control: no-store');   // never cache a page that handles passwords

$portal = $portal ?? 'user';
$loginPath = $portal === 'hr' ? 'hr_login.php' : 'user_login.php';   // the form posts back to its own page

// One-time "account created" flag set by signup.php.
$registered = !empty($_SESSION['signup_success']);
unset($_SESSION['signup_success']);

$error = '';
$username = '';
$loggedIn = auth_logged_in();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$loggedIn) {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    // Passwords are checked exactly as entered; do not trim or HTML-escape them.
    $passwordInput = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($username === '' || strlen($username) > 50 || $passwordInput === '' || strlen($passwordInput) > 4096) {
        $error = 'Enter a valid username and password. / Vui lòng nhập tên đăng nhập và mật khẩu hợp lệ.';
    } else {
        try {
            require_once dirname(__DIR__) . '/auth/users.php';
            $user = auth_verify(auth_database(), $username, $passwordInput, $portal);
            if ($user) {
                // A new session id after login stops "session fixation" (reusing an id an attacker already knows).
                session_regenerate_id(true);
                $_SESSION['auth_version'] = 2;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_active'] = time();
                // Redirect only to pages on this list, so return_to can never send the user to another website.
                $home = $user['role'] === 'manager' ? 'manage.php' : 'index.php';
                $destination = $_SESSION['return_to'] ?? $home;
                $allowed = ['index.php', 'jobs.php', 'apply.php', 'about.php'];
                if ($user['role'] === 'manager') $allowed = array_merge($allowed, ['manage.php']);
                if (!in_array($destination, $allowed, true)) $destination = $home;
                unset($_SESSION['return_to']);
                header('Location: ' . $destination, true, 303);
                exit;
            }
            $error = 'Incorrect credentials or temporarily locked account. Please try again later. / Sai thông tin hoặc tài khoản tạm khóa. Vui lòng thử lại sau.';
        } catch (PDOException $exception) {
            error_log('Applicant login database error: ' . $exception->getMessage());
            http_response_code(503);
            $error = 'Login is temporarily unavailable. Please try again later. / Đăng nhập tạm thời không khả dụng. Vui lòng thử lại sau.';
        }
    }
}
// ---- Page output (values read by header.inc and nav.inc) ----
$isHr = $portal === 'hr';
$pageTitle = $isHr ? 'HR Login - T1 Health & Wellness' : 'Applicant Login - T1 Health & Wellness';
$pageDescription = $isHr ? 'Sign in with an assigned HR account.' : 'Sign in to your T1 job seeker account.';
$pageStylesheet = 'login.css';
$bodyClass = 'login-page';
$currentPage = 'login.php';
include dirname(__DIR__) . '/header.inc';
include dirname(__DIR__) . '/nav.inc';
?>
<!-- Left: welcome text (different for HR and job seekers). Right: the sign-in card. Layout in styles/login.css. -->
<main id="main-content" class="login-layout">
    <section class="login-intro" aria-labelledby="login-heading">
        <?php if ($isHr): ?>
        <p class="login-eyebrow"><?= t1_e('HR WORKSPACE', 'KHU VỰC NHÂN SỰ') ?></p>
        <h1 id="login-heading"><?= t1_e('HR sign in.', 'Đăng nhập HR.') ?></h1>
        <p><?= t1_e('Use the account assigned to you. HR registration is not available.', 'Dùng tài khoản được cấp. HR không có phần đăng ký.') ?></p>
        <?php else: ?>
        <p class="login-eyebrow"><?= t1_e('PEOPLE BEHIND BETTER CARE', 'CON NGƯỜI LÀM NÊN SỰ KHÁC BIỆT') ?></p>
        <h1 id="login-heading"><?= t1_e('Welcome back.', 'Chào mừng trở lại.') ?></h1>
        <p><?= t1_e('Sign in to your job seeker account.', 'Đăng nhập vào tài khoản tìm việc của bạn.') ?></p>
        <?php endif; ?>
        <div class="login-team-note">
            <img src="images/logo.png" alt="T1" width="72" height="40">
            <div>
                <strong><?= t1_e('Great care starts with great people.', 'Chăm sóc tận tâm bắt đầu từ con người.') ?></strong>
                <p><?= t1_e('Together, we build a healthier tomorrow.', 'Cùng nhau xây dựng một ngày mai khỏe mạnh hơn.') ?></p>
            </div>
        </div>
        <?php if ($isHr): ?>
        <a class="login-jobs-link" href="login.php"><?= t1_e('Choose a different account →', 'Chọn loại tài khoản khác →') ?></a>
        <?php else: ?>
        <a class="login-jobs-link" href="jobs.php"><?= t1_e('Looking for a role? Explore jobs →', 'Bạn đang tìm việc? Xem các vị trí →') ?></a>
        <?php endif; ?>
    </section>
    <section class="login-card" aria-labelledby="form-heading">
        <div class="login-card-top"><span class="login-lock" aria-hidden="true"><i class="fa-solid fa-lock"></i></span><?= $isHr ? t1_e('HR PORTAL', 'CỔNG NHÂN SỰ') : t1_e('CAREER PORTAL', 'CỔNG VIỆC LÀM') ?></div>
        <!-- Four cases: job seeker on the HR page / HR on the job seeker page / already signed in / the sign-in form. -->
        <?php if ($loggedIn && $isHr && ($_SESSION['role'] ?? '') !== 'manager'): ?>
            <h2 id="form-heading"><?= t1_e('Job seeker session', 'Đang đăng nhập người tìm việc') ?></h2>
            <p class="login-description"><?= t1_e('Sign out before using an HR account.', 'Hãy đăng xuất trước khi dùng tài khoản HR.') ?></p>
            <p class="login-user"><?= auth_escape((string) $_SESSION['username']) ?></p>
            <form action="logout.php" method="post">
                <button type="submit"><?= t1_e('Sign out', 'Đăng xuất') ?></button>
            </form>
        <?php elseif ($loggedIn && !$isHr && ($_SESSION['role'] ?? '') === 'manager'): ?>
            <h2 id="form-heading"><?= t1_e('You\'re signed in as HR', 'Đang đăng nhập HR') ?></h2>
            <p class="login-actions"><a href="manage.php"><?= t1_e('EOIs and CVs', 'Hồ sơ và CV') ?></a></p>
            <p class="login-user"><?= auth_escape((string) $_SESSION['username']) ?></p>
            <form action="logout.php" method="post">
                <button type="submit"><?= t1_e('Sign out', 'Đăng xuất') ?></button>
            </form>
        <?php elseif ($loggedIn): ?>
            <h2 id="form-heading"><?= t1_e('You\'re signed in', 'Đăng nhập thành công') ?></h2>
            <p class="login-actions"><?php if (($_SESSION['role'] ?? '') === 'manager'): ?><a href="manage.php"><?= t1_e('EOIs and CVs', 'Hồ sơ và CV') ?></a><?php else: ?><a href="jobs.php"><?= t1_e('Find jobs', 'Tìm việc') ?></a><a href="apply.php"><?= t1_e('Apply with CV', 'Ứng tuyển kèm CV') ?></a><?php endif; ?></p>
            <p class="login-user"><?= auth_escape((string) $_SESSION['username']) ?></p>
            <p><?= t1_e('Your session is active.', 'Phiên đăng nhập đang hoạt động.') ?></p>
            <form action="logout.php" method="post">
                <button type="submit"><?= t1_e('Sign out', 'Đăng xuất') ?></button>
            </form>
        <?php else: ?>
            <h2 id="form-heading"><?php if ($isHr): ?><?= t1_e('HR sign in', 'Đăng nhập HR') ?><?php else: ?><?= t1_e('Job seeker sign in', 'Đăng nhập người tìm việc') ?><?php endif; ?></h2>
            <p class="login-description"><?php if ($isHr): ?><?= t1_e('Enter the username and password assigned to you.', 'Nhập tên và mật khẩu đã được cấp.') ?><?php else: ?><?= t1_e('Enter your details to continue.', 'Nhập thông tin để tiếp tục.') ?><?php endif; ?></p>
            <?php if ($registered): ?><p class="login-success" role="status"><?= t1_e('Account created. Please sign in.', 'Đã tạo tài khoản. Vui lòng đăng nhập.') ?></p><?php endif; ?>
            <?php if (!$isHr): ?><p class="login-switch"><a href="signup.php"><?= t1_e('Create an account', 'Tạo tài khoản mới') ?></a></p><?php else: ?><p class="login-description"><?= t1_e('There is no registration on this page.', 'Trang này không có phần đăng ký.') ?></p><?php endif; ?>
            <?php if ($error): ?><p class="login-error" id="login-error" role="alert"><?= auth_language_pair($error) ?></p><?php endif; ?>
            <!-- novalidate: the server checks the input (assignment requirement). aria-describedby links the error to the form. -->
            <form action="<?= auth_escape($loginPath) ?>" method="post" novalidate <?= $error ? 'aria-describedby="login-error"' : '' ?>>
                <label for="username"><?= t1_e('Username', 'Tên đăng nhập') ?></label>
                <input id="username" name="username" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" value="<?= auth_escape($username) ?>" aria-required="true">
                <label for="password"><?= t1_e('Password', 'Mật khẩu') ?></label>
                <input id="password" name="password" type="password" autocomplete="current-password" aria-required="true">
                <button type="submit"><?= t1_e('Sign in', 'Đăng nhập') ?></button>
            </form>
        <?php endif; ?>
        <p class="login-footnote"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> <?php if ($isHr): ?><?= t1_e('Assigned HR access only', 'Chỉ tài khoản HR được cấp') ?><?php else: ?><?= t1_e('Find your next opportunity with T1', 'Tìm cơ hội tiếp theo cùng T1') ?><?php endif; ?></p>
    </section>
</main>
<?php include dirname(__DIR__) . '/footer.inc'; ?>
