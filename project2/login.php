<?php
/**
 * login.php — "choose an account type" page: Job seeker (user_login.php) or HR (hr_login.php).
 * Pages that need a sign-in (manage.php, hr_cv.php) send visitors here.
 * When someone is already signed in, the card shows their name, a Continue link and a Log out button instead.
 */
require_once __DIR__ . '/auth/session.php';
auth_start();

// Values read by header.inc and nav.inc.
$pageTitle = 'Login - T1';
$pageStylesheet = 'login.css';
$bodyClass = 'login-page';
$currentPage = 'login.php';
include __DIR__ . '/header.inc';
include __DIR__ . '/nav.inc';
?>
<!-- Left: welcome text. Right: the account chooser card. Layout comes from styles/login.css. -->
<main id="main-content" class="login-layout">
<section class="login-intro" aria-labelledby="chooser-heading">
<p class="login-eyebrow"><?= t1_e('T1 CAREERS', 'TUYỂN DỤNG T1') ?></p>
<h1 id="chooser-heading"><?= t1_e('Welcome back.', 'Chào mừng trở lại.') ?></h1>
<p><?= t1_e('Choose the account that matches what you came here to do.', 'Chọn loại tài khoản phù hợp với việc bạn cần làm.') ?></p>
<div class="login-team-note">
<img src="images/logo.png" alt="T1" width="72" height="40">
<div>
<strong><?= t1_e('One team. Two ways in.', 'Một đội ngũ. Hai cách vào.') ?></strong>
<p><?= t1_e('Job seekers can create an account. HR uses an account that is already assigned.', 'Người tìm việc có thể tạo tài khoản. HR dùng tài khoản đã được cấp.') ?></p>
</div>
</div>
</section>
<section class="login-card" aria-labelledby="portal-heading">
<div class="login-card-top"><span class="login-lock" aria-hidden="true"><i class="fa-solid fa-right-to-bracket"></i></span><?= t1_e('SIGN IN', 'ĐĂNG NHẬP') ?></div>
<!-- Already signed in: show who, where to go next, and a Log out button (POST, see logout.php). -->
<?php if (auth_logged_in()): ?>
<h2 id="portal-heading"><?= t1_e('You\'re signed in', 'Bạn đang đăng nhập') ?></h2>
<p class="login-user"><?= auth_escape($_SESSION['username']) ?></p>
<p class="login-actions"><a href="<?= $_SESSION['role'] === 'manager' ? 'manage.php' : 'index.php' ?>"><?= t1_e('Continue', 'Tiếp tục') ?> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
<form action="logout.php" method="post"><button type="submit"><?= t1_e('Log out', 'Đăng xuất') ?></button></form>
<?php else: ?>
<h2 id="portal-heading"><?= t1_e('Choose an account', 'Chọn tài khoản') ?></h2>
<!-- Not signed in: one link card per account type. -->
<div class="portal-choices">
<a class="portal-choice" href="user_login.php">
<span class="portal-icon" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
<span class="portal-copy"><strong><?= t1_e('Job seeker', 'Người tìm việc') ?></strong><span><?= t1_e('Sign in or create an account, then browse roles as usual.', 'Đăng nhập hoặc tạo tài khoản, rồi xem việc như bình thường.') ?></span></span>
<i class="fa-solid fa-arrow-right portal-arrow" aria-hidden="true"></i>
</a>
<a class="portal-choice portal-choice-hr" href="hr_login.php">
<span class="portal-icon" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></span>
<span class="portal-copy"><strong><?= t1_e('HR', 'Nhà tuyển dụng') ?></strong><span><?= t1_e('For assigned accounts. Review applications and open CVs.', 'Dành cho tài khoản được cấp. Xem hồ sơ và mở CV.') ?></span></span>
<i class="fa-solid fa-arrow-right portal-arrow" aria-hidden="true"></i>
</a>
</div>
<?php endif; ?>
</section>
</main>
<?php include __DIR__ . '/footer.inc'; ?>
