<?php
/**
 * tos.php — Terms of Use for the T1 Health & Wellness careers portal.
 * Linked from the sign-up form (signup.php) and the terms checkbox on the apply form (apply.php).
 *
 * Layout (styles/tos.css):
 *   1. Hero      — title, short intro, last-updated date and reading time
 *   2. Summary   — "the short version" in four points
 *   3. Body      — table of contents on the left (sticky on wide screens), numbered sections on the right
 *   4. Contact   — how to ask a question or ask for data to be removed
 *
 * Every section is an entry in $tosSections, so adding or editing a clause does not touch the HTML.
 * The text is written in code (trusted, not user input), so it may contain simple HTML such as
 * <strong> or <a>; it is printed with t1_text() in the language chosen in the gear menu.
 * The facts below match the site: CV rules from process_eoi.php, the 30-minute sign-out from
 * auth/session.php, the lockout from auth/users.php and the cookies from preferences.php.
 */
require_once __DIR__ . '/includes/lang.php';

$pageTitle = t1_text('Terms of Use - T1 Health & Wellness', 'Điều khoản sử dụng - T1 Health & Wellness');
$pageDescription = 'Terms of Use for the T1 Health & Wellness careers portal: accounts, applications, CVs, cookies and acceptable use.';
$pageStylesheet = 'tos.css';
$bodyClass = 'tos-page';
$currentPage = 'tos.php';

// Change this date whenever the terms change (section 10 tells visitors to check it).
$tosUpdated = ['en' => '30 November 2026', 'vi' => '30 tháng 11, 2026'];

// "The short version": four plain-language points shown above the full terms.
$tosSummary = [
    ['fa-file-lines', 'Apply honestly', 'Ứng tuyển trung thực',
        'Give accurate details and only upload a CV that is yours.', 'Cung cấp thông tin chính xác và chỉ tải lên CV của chính bạn.'],
    ['fa-user-shield', 'Only HR sees your CV', 'Chỉ bộ phận nhân sự xem CV',
        'Applications are used for recruitment only and are never sold.', 'Hồ sơ chỉ dùng cho tuyển dụng và không bao giờ được bán.'],
    ['fa-cookie-bite', 'Four small cookies', 'Bốn cookie nhỏ',
        'One keeps you signed in; three remember language, theme and text size.', 'Một cookie giữ đăng nhập; ba cookie ghi nhớ ngôn ngữ, giao diện và cỡ chữ.'],
    ['fa-lock', 'Your account, your password', 'Tài khoản của bạn, mật khẩu của bạn',
        'Keep it private. Five wrong passwords lock the account for 10 minutes.', 'Hãy giữ bí mật. Sai mật khẩu 5 lần sẽ khóa tài khoản 10 phút.'],
];

// Full terms. Each section: id (anchor), title [en, vi], blocks: ['p', en, vi] or ['list', [[en, vi], ...]].
$tosSections = [
    ['about', ['About these terms', 'Về các điều khoản này'], [
        ['p', 'These Terms of Use apply to the T1 Health & Wellness careers portal: the home page, job listings, the application form, the job seeker and HR sign-in pages and the HR tools. By using the portal, creating an account or sending an application, you agree to them. If you do not agree, please do not use the portal.',
              'Các Điều khoản sử dụng này áp dụng cho cổng tuyển dụng T1 Health & Wellness: trang chủ, danh sách việc làm, biểu mẫu ứng tuyển, trang đăng nhập cho người tìm việc và nhân sự, cùng các công cụ nhân sự. Khi sử dụng cổng, tạo tài khoản hoặc gửi hồ sơ, bạn đồng ý với các điều khoản này. Nếu không đồng ý, vui lòng không sử dụng cổng.'],
        ['p', '“T1”, “we” and “us” mean the T1 Health & Wellness team. “You” means anyone who visits or uses the portal.',
              '“T1” và “chúng tôi” là nhóm T1 Health & Wellness. “Bạn” là bất kỳ ai truy cập hoặc sử dụng cổng.'],
    ]],
    ['accounts', ['Accounts and security', 'Tài khoản và bảo mật'], [
        ['list', [
            ['<strong>Job seekers</strong> create their own account on the sign-up page. One person, one account.',
             '<strong>Người tìm việc</strong> tự tạo tài khoản ở trang đăng ký. Mỗi người một tài khoản.'],
            ['<strong>HR accounts</strong> are issued by T1. There is no public HR registration, and HR accounts must not be shared.',
             '<strong>Tài khoản nhân sự</strong> do T1 cấp. Không có trang đăng ký nhân sự công khai và không được chia sẻ tài khoản nhân sự.'],
            ['Passwords are stored only as secure hashes; nobody at T1 can read your password.',
             'Mật khẩu chỉ được lưu dưới dạng mã băm an toàn; không ai ở T1 đọc được mật khẩu của bạn.'],
            ['After <strong>5 wrong passwords</strong> in a row, the account is locked for <strong>10 minutes</strong>.',
             'Sau <strong>5 lần sai mật khẩu</strong> liên tiếp, tài khoản bị khóa <strong>10 phút</strong>.'],
            ['You are signed out automatically after <strong>30 minutes</strong> without activity.',
             'Bạn sẽ tự động bị đăng xuất sau <strong>30 phút</strong> không hoạt động.'],
            ['You are responsible for what happens under your account, so keep your password private and sign out on shared computers.',
             'Bạn chịu trách nhiệm cho mọi hoạt động dưới tài khoản của mình, vì vậy hãy giữ bí mật mật khẩu và đăng xuất khi dùng máy tính chung.'],
        ]],
    ]],
    ['applications', ['Applications and CVs', 'Hồ sơ ứng tuyển và CV'], [
        ['p', 'When you apply for a role you send us an Expression of Interest (EOI). Each EOI receives a number, shown after you submit, and starts with the status <strong>New</strong>; HR may change it to <strong>Current</strong> or <strong>Final</strong> as it is reviewed.',
              'Khi ứng tuyển, bạn gửi cho chúng tôi một Thư bày tỏ nguyện vọng (EOI). Mỗi EOI có một mã số, hiển thị sau khi gửi, và bắt đầu ở trạng thái <strong>Mới</strong>; nhân sự có thể đổi sang <strong>Đang xử lý</strong> hoặc <strong>Hoàn tất</strong> trong quá trình xem xét.'],
        ['list', [
            ['The details you give must be true, complete and your own.', 'Thông tin bạn cung cấp phải đúng sự thật, đầy đủ và là của chính bạn.'],
            ['Your CV must be a <strong>PDF, DOC or DOCX</strong> file of <strong>5 MB or less</strong>, and must not contain anything harmful.',
             'CV phải là tệp <strong>PDF, DOC hoặc DOCX</strong> có dung lượng <strong>tối đa 5 MB</strong> và không được chứa nội dung độc hại.'],
            ['You keep ownership of your CV. You allow T1 HR staff to store and read it for recruitment.',
             'Bạn vẫn là chủ sở hữu CV. Bạn cho phép nhân sự T1 lưu trữ và đọc CV để phục vụ tuyển dụng.'],
            ['Sending an application does not guarantee an interview or a job offer.', 'Việc gửi hồ sơ không đảm bảo bạn được phỏng vấn hay nhận việc.'],
        ]],
    ]],
    ['privacy', ['How we use your information', 'Cách chúng tôi sử dụng thông tin của bạn'], [
        ['p', 'We store only what the portal needs: your username and password hash if you create an account, and the fields and CV of any application you send.',
              'Chúng tôi chỉ lưu những gì cổng cần: tên đăng nhập và mã băm mật khẩu nếu bạn tạo tài khoản, cùng các trường thông tin và CV của hồ sơ bạn gửi.'],
        ['list', [
            ['Applications are used <strong>only</strong> to assess you for the roles you applied for.', 'Hồ sơ <strong>chỉ</strong> được dùng để đánh giá bạn cho vị trí bạn đã ứng tuyển.'],
            ['Only signed-in HR staff can open applications and CVs.', 'Chỉ nhân sự đã đăng nhập mới mở được hồ sơ và CV.'],
            ['We never sell your information or share it with advertisers.', 'Chúng tôi không bao giờ bán thông tin của bạn hay chia sẻ với bên quảng cáo.'],
            ['Applications are kept until HR removes them. You can ask for yours to be deleted at any time (see Contact).',
             'Hồ sơ được lưu cho đến khi nhân sự xóa. Bạn có thể yêu cầu xóa hồ sơ của mình bất cứ lúc nào (xem mục Liên hệ).'],
        ]],
    ]],
    ['cookies', ['Cookies', 'Cookie'], [
        ['p', 'The portal uses four small cookies and no tracking or advertising cookies:',
              'Cổng sử dụng bốn cookie nhỏ và không có cookie theo dõi hay quảng cáo:'],
        ['table', [
            ['PHPSESSID', 'Keeps you signed in. Deleted when you close the browser or sign out.', 'Giữ trạng thái đăng nhập. Bị xóa khi bạn đóng trình duyệt hoặc đăng xuất.'],
            ['t1_lang', 'Remembers English or Vietnamese. Kept for one year.', 'Ghi nhớ tiếng Anh hay tiếng Việt. Lưu trong một năm.'],
            ['t1_theme', 'Remembers light or dark mode. Kept for one year.', 'Ghi nhớ giao diện sáng hay tối. Lưu trong một năm.'],
            ['t1_font', 'Remembers your text size. Kept for one year.', 'Ghi nhớ cỡ chữ. Lưu trong một năm.'],
        ]],
        ['p', 'You can delete cookies in your browser at any time; the display settings then return to their defaults.',
              'Bạn có thể xóa cookie trong trình duyệt bất cứ lúc nào; khi đó cài đặt hiển thị sẽ trở về mặc định.'],
    ]],
    ['use', ['Acceptable use', 'Quy tắc sử dụng'], [
        ['p', 'Use the portal only to learn about T1, browse roles and apply for them. You must not:',
              'Chỉ sử dụng cổng để tìm hiểu về T1, xem và ứng tuyển các vị trí. Bạn không được:'],
        ['list', [
            ['apply in someone else’s name or upload a CV that is not yours;', 'ứng tuyển dưới tên người khác hoặc tải lên CV không phải của bạn;'],
            ['try to reach pages, accounts or data you are not allowed to see, including the HR tools;', 'cố truy cập trang, tài khoản hoặc dữ liệu bạn không được phép xem, kể cả công cụ nhân sự;'],
            ['upload viruses or files designed to harm the portal or its users;', 'tải lên virus hoặc tệp nhằm gây hại cho cổng hay người dùng;'],
            ['send automated requests, scrape the site or overload it;', 'gửi yêu cầu tự động, thu thập dữ liệu hàng loạt hoặc làm quá tải trang;'],
            ['post false, offensive or unlawful content.', 'đăng nội dung sai sự thật, xúc phạm hoặc vi phạm pháp luật.'],
        ]],
        ['p', 'We may remove applications or close accounts that break these rules.', 'Chúng tôi có thể xóa hồ sơ hoặc đóng tài khoản vi phạm các quy tắc này.'],
    ]],
    ['content', ['Content and ownership', 'Nội dung và quyền sở hữu'], [
        ['p', 'The design, text, images and code of the portal belong to the T1 team. Job descriptions are for information and may change or close without notice.',
              'Thiết kế, nội dung, hình ảnh và mã nguồn của cổng thuộc về nhóm T1. Mô tả công việc chỉ mang tính tham khảo và có thể thay đổi hoặc đóng mà không cần báo trước.'],
    ]],
    ['liability', ['Availability and liability', 'Tính khả dụng và trách nhiệm'], [
        ['p', 'We aim to keep the portal working and accurate, but it is provided “as is”, without a promise that it will always be available or free of errors. To the extent the law allows, T1 is not responsible for indirect losses caused by using the portal.',
              'Chúng tôi cố gắng giữ cổng hoạt động ổn định và chính xác, nhưng cổng được cung cấp “nguyên trạng”, không cam kết luôn sẵn sàng hay không có lỗi. Trong phạm vi pháp luật cho phép, T1 không chịu trách nhiệm cho các thiệt hại gián tiếp phát sinh từ việc sử dụng cổng.'],
    ]],
    ['changes', ['Changes to these terms', 'Thay đổi điều khoản'], [
        ['p', 'We may update these terms. The date at the top of this page shows the latest version. If you keep using the portal after a change, you accept the new terms.',
              'Chúng tôi có thể cập nhật các điều khoản này. Ngày ở đầu trang cho biết phiên bản mới nhất. Nếu bạn tiếp tục sử dụng cổng sau khi có thay đổi, bạn chấp nhận điều khoản mới.'],
    ]],
];

include __DIR__ . '/header.inc';
include __DIR__ . '/nav.inc';
?>
<main id="main-content" class="tos-main">
  <!-- 1. HERO: title, intro and the last-updated date. -->
  <section class="tos-hero" aria-labelledby="tos-title">
    <div class="tos-container">
      <p class="tos-breadcrumb"><a href="index.php"><?= t1_e('Home', 'Trang chủ') ?></a> <span aria-hidden="true">/</span> <?= t1_e('Terms of Use', 'Điều khoản sử dụng') ?></p>
      <h1 id="tos-title"><?= t1_e('Terms of Use', 'Điều khoản sử dụng') ?></h1>
      <p class="tos-lead"><?= t1_e('The rules for using the T1 careers portal, written in plain language: what we expect from you, and what you can expect from us.',
        'Các quy định khi sử dụng cổng tuyển dụng T1, viết bằng ngôn ngữ dễ hiểu: điều chúng tôi mong đợi ở bạn và điều bạn có thể mong đợi ở chúng tôi.') ?></p>
      <ul class="tos-meta">
        <li><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?= t1_e('Last updated', 'Cập nhật lần cuối') ?>: <?= t1_e($tosUpdated['en'], $tosUpdated['vi']) ?></li>
        <li><i class="fa-regular fa-clock" aria-hidden="true"></i> <?= t1_e('About 5 minutes to read', 'Khoảng 5 phút để đọc') ?></li>
      </ul>
    </div>
  </section>

  <div class="tos-container">
    <!-- 2. SUMMARY: the four points most people need. -->
    <section class="tos-summary" aria-labelledby="tos-summary-title">
      <h2 id="tos-summary-title"><?= t1_e('The short version', 'Tóm tắt nhanh') ?></h2>
      <ul class="tos-summary-grid">
        <?php foreach ($tosSummary as [$icon, $titleEn, $titleVi, $textEn, $textVi]): ?>
        <li>
          <span class="tos-summary-icon" aria-hidden="true"><i class="fa-solid <?= $icon ?>"></i></span>
          <strong><?= t1_e($titleEn, $titleVi) ?></strong>
          <span><?= t1_e($textEn, $textVi) ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <p class="tos-summary-note"><?= t1_e('This summary is for convenience; the full terms below are what apply.', 'Phần tóm tắt chỉ để tiện theo dõi; các điều khoản đầy đủ bên dưới mới là nội dung áp dụng.') ?></p>
    </section>

    <!-- 3. BODY: contents list + numbered sections. -->
    <div class="tos-layout">
      <nav class="tos-toc" aria-labelledby="tos-toc-title">
        <h2 id="tos-toc-title"><?= t1_e('On this page', 'Nội dung') ?></h2>
        <ol>
          <?php foreach ($tosSections as $i => [$id, $title]): ?>
          <li><a href="#<?= $id ?>"><span class="tos-toc-number"><?= $i + 1 ?></span><?= t1_e($title[0], $title[1]) ?></a></li>
          <?php endforeach; ?>
          <li><a href="#contact"><span class="tos-toc-number"><?= count($tosSections) + 1 ?></span><?= t1_e('Contact', 'Liên hệ') ?></a></li>
        </ol>
      </nav>

      <div class="tos-body">
        <?php foreach ($tosSections as $i => [$id, $title, $blocks]): ?>
        <section class="tos-section" id="<?= $id ?>" aria-labelledby="<?= $id ?>-title">
          <h2 id="<?= $id ?>-title"><span class="tos-number"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><?= t1_e($title[0], $title[1]) ?></h2>
          <?php foreach ($blocks as $block): ?>
            <?php if ($block[0] === 'p'): ?>
          <p><?= t1_text($block[1], $block[2]) ?></p>
            <?php elseif ($block[0] === 'list'): ?>
          <ul class="tos-list">
              <?php foreach ($block[1] as [$en, $vi]): ?>
            <li><?= t1_text($en, $vi) ?></li>
              <?php endforeach; ?>
          </ul>
            <?php elseif ($block[0] === 'table'): ?>
          <div class="tos-table-wrap">
            <table class="tos-table">
              <thead>
                <tr><th scope="col"><?= t1_e('Cookie', 'Cookie') ?></th><th scope="col"><?= t1_e('What it does', 'Chức năng') ?></th></tr>
              </thead>
              <tbody>
                <?php foreach ($block[1] as [$name, $en, $vi]): ?>
                <tr><th scope="row"><code><?= $name ?></code></th><td><?= t1_e($en, $vi) ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </section>
        <?php endforeach; ?>

        <!-- 4. CONTACT -->
        <section class="tos-section tos-contact" id="contact" aria-labelledby="contact-title">
          <h2 id="contact-title"><span class="tos-number"><?= str_pad((string) (count($tosSections) + 1), 2, '0', STR_PAD_LEFT) ?></span><?= t1_e('Contact', 'Liên hệ') ?></h2>
          <p><?= t1_e('Questions about these terms, or want your application or account removed? Email the team and include your EOI number or username so we can find it.',
            'Có câu hỏi về điều khoản, hoặc muốn xóa hồ sơ hay tài khoản? Hãy gửi email cho nhóm kèm mã EOI hoặc tên đăng nhập để chúng tôi tìm nhanh hơn.') ?></p>
          <div class="tos-contact-actions">
            <a class="tos-button" href="mailto:104848806@student.swin.edu.au"><i class="fa-solid fa-envelope" aria-hidden="true"></i> 104848806@student.swin.edu.au</a>
            <a class="tos-button tos-button-light" href="signup.php"><?= t1_e('Back to sign up', 'Quay lại đăng ký') ?></a>
          </div>
        </section>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/footer.inc'; ?>
