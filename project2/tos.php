<?php
/**
 * tos.php — minimal Terms of Use page linked from the sign-up form.
 */
require_once __DIR__ . '/includes/lang.php';
$pageTitle = t1_text('Terms of Use - T1', 'Điều khoản sử dụng - T1');
$currentPage = 'tos.php';
$pageHeadExtra = '<style>.tos-main{max-width:52rem;margin:0 auto;padding:4rem clamp(1.5rem,5vw,3rem);line-height:1.7}.tos-main h1{font-size:clamp(2rem,4vw,2.75rem);margin:0 0 .5rem}.tos-meta{color:#5f5f5a;font-size:.9rem;margin:0 0 2rem}.tos-main h2{font-size:1.2rem;margin:1.75rem 0 .5rem}body:has(#dark-toggle:checked) .tos-meta{color:#c6c6bf}</style>';
include __DIR__ . '/header.inc';
include __DIR__ . '/nav.inc';
?>
<main id="main-content" class="tos-main">
  <h1><?= t1_e('Terms of Use', 'Điều khoản sử dụng') ?></h1>
  <p class="tos-meta"><?= t1_e('T1 Health & Wellness — Effective 2026', 'T1 Health & Wellness — Hiệu lực từ năm 2026') ?></p>

  <h2><?= t1_e('1. Acceptance of Terms', '1. Chấp nhận điều khoản') ?></h2>
  <p><?= t1_e(
    'By creating an account or using the T1 Health & Wellness Careers portal, you agree to these Terms of Use. If you do not agree, do not register or use the service.',
    'Bằng việc tạo tài khoản hoặc sử dụng cổng tuyển dụng T1 Health & Wellness, bạn đồng ý với các Điều khoản sử dụng này. Nếu không đồng ý, vui lòng không đăng ký hoặc sử dụng dịch vụ.'
  ) ?></p>

  <h2><?= t1_e('2. Accounts & Security', '2. Tài khoản & Bảo mật') ?></h2>
  <p><?= t1_e(
    'You must provide accurate information and keep your password confidential. You are responsible for all activity under your account.',
    'Bạn phải cung cấp thông tin chính xác và bảo mật mật khẩu của mình. Bạn chịu trách nhiệm cho mọi hoạt động phát sinh từ tài khoản của bạn.'
  ) ?></p>

  <h2><?= t1_e('3. Acceptable Use', '3. Quy tắc sử dụng') ?></h2>
  <p><?= t1_e(
    'Use this portal only to browse roles and submit genuine job applications. Do not attempt unauthorized access, automated scraping, or submission of false or unlawful content.',
    'Chỉ sử dụng cổng thông tin này để tìm hiểu vị trí tuyển dụng và nộp hồ sơ ứng tuyển hợp lệ. Không truy cập trái phép, thu thập dữ liệu tự động hoặc gửi nội dung sai sự thật hay vi phạm pháp luật.'
  ) ?></p>

  <h2><?= t1_e('4. Application Data', '4. Dữ liệu ứng tuyển') ?></h2>
  <p><?= t1_e(
    'Information and CVs you submit are used solely for recruitment evaluation by T1 Health & Wellness HR staff.',
    'Thông tin và CV bạn gửi chỉ được sử dụng cho mục đích đánh giá tuyển dụng bởi bộ phận nhân sự T1 Health & Wellness.'
  ) ?></p>

  <h2><?= t1_e('5. Availability & Liability', '5. Khả dụng & Giới hạn trách nhiệm') ?></h2>
  <p><?= t1_e(
    'The service is provided "as is" without warranties of uninterrupted availability. T1 Health & Wellness is not liable for indirect or incidental damages arising from portal use.',
    'Dịch vụ được cung cấp theo nguyên trạng, không bảo đảm hoạt động liên tục không gián đoạn. T1 Health & Wellness không chịu trách nhiệm đối với các thiệt hại gián tiếp phát sinh từ việc sử dụng cổng thông tin.'
  ) ?></p>

  <h2><?= t1_e('6. Changes & Contact', '6. Thay đổi & Liên hệ') ?></h2>
  <p><?= t1_e(
    'We may update these terms at any time; continued use constitutes acceptance. Questions may be sent to ',
    'Chúng tôi có thể cập nhật điều khoản bất kỳ lúc nào; việc tiếp tục sử dụng đồng nghĩa với việc chấp nhận. Mọi thắc mắc xin gửi về '
  ) ?><a href="mailto:104848806@student.swin.edu.au">104848806@student.swin.edu.au</a>.</p>
</main>
<?php include __DIR__ . '/footer.inc'; ?>
