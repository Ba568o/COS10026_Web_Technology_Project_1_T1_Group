<?php
/**
 * apply.php — shows the job application form.
 * The form posts to process_eoi.php, which validates and saves the EOI, then redirects back here.
 * This page only displays the result:
 *   - $_SESSION['apply_eoi']  : EOInumber of the application just saved (success)
 *   - $_SESSION['apply_form'] : error messages + the values the user typed (validation failed)
 * Both are "flash" values: read once, then removed, so a refresh shows a clean form.
 */
require_once __DIR__ . '/auth/session.php';
require_once __DIR__ . '/database/jobs_helpers.php';
require_once __DIR__ . '/includes/apply_options.php';   // option lists shared with process_eoi.php
auth_start();

// Empty form values. Keys match the input names and the eoi table columns.
$values = [
    'first_name' => '', 'last_name' => '', 'date_of_birth' => '', 'gender' => '',
    'email' => '', 'phone' => '', 'street_address' => '', 'suburb' => '', 'state' => '',
    'postcode' => '', 'job_reference' => '', 'position' => '', 'other_skills' => '',
    'skills' => [], 'terms' => false,
];
// (Hoang) Validate ?job= against active jobs before prefilling the form; warn instead of filling invalid codes.
$selectedJob = null;
$invalidJobNotice = false;
if (is_string($_GET['job'] ?? null) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $rawJob = trim($_GET['job']);
    if ($rawJob !== '') {
        $matchedJob = jobs_find_by_reference($rawJob);
        if ($matchedJob !== null) {
            $selectedJob = $matchedJob;
            $values['job_reference'] = $matchedJob['reference'];
            // (Hoang) Auto-select the matching dropdown option when the job defines one.
            if (in_array($matchedJob['apply_position'] ?? '', $applyPositions, true)) {
                $values['position'] = $matchedJob['apply_position'];
            }
        } else {
            $invalidJobNotice = true;
        }
    }
}
$errors = [];
$eoiNumber = null;

// Success message from process_eoi.php.
if (!empty($_SESSION['apply_eoi'])) {
    $eoiNumber = (int) $_SESSION['apply_eoi'];
    unset($_SESSION['apply_eoi']);
}

// Validation errors from process_eoi.php: show the messages and refill what the user typed.
if (isset($_SESSION['apply_form']) && is_array($_SESSION['apply_form'])) {
    $flash = $_SESSION['apply_form'];
    unset($_SESSION['apply_form']);
    $errors = is_array($flash['errors'] ?? null) ? $flash['errors'] : [];
    if (is_array($flash['values'] ?? null)) {
        // array_intersect_key keeps only the known form keys; every value is escaped when printed below.
        $values = array_intersect_key($flash['values'], $values) + $values;
    }
}

// Values read by header.inc and nav.inc.
$pageTitle = 'Job Application - T1 Health & Wellness';
$pageDescription = 'Apply for a job position at T1 Health & Wellness. Fill out the application form with your details.';
$bodyClass = 'apply-page';
$pageStylesheet = 'apply.css';
$bodyId = 'top';
$currentPage = basename($_SERVER['PHP_SELF']);
include 'header.inc';
include 'nav.inc';
?>
<!-- Page layout: hero → application area (guide on the left, the form on the right). Styles in styles/apply.css. -->
<main id="main-content">
      <section class="hero" aria-labelledby="apply-heading">
        <div class="container hero-layout">
          <div class="hero-content">
            <p class="tag">
              <span class="language-en">YOUR FUTURE AT T1</span>
              <span class="language-vi">TƯƠNG LAI CỦA BẠN TẠI T1</span>
            </p>
            <h1 id="apply-heading">
              <span class="language-en">
                Great things start
                <br />
                with you.
              </span>
              <span class="language-vi">
                Những điều tuyệt vời
                <br />
                bắt đầu từ bạn.
              </span>
            </h1>
            <p class="hero-text">
              <span class="language-en">
                Bring your curiosity, your ideas, and your ambition. Let&rsquo;s take the next step, together.
              </span>
              <span class="language-vi">Hãy mang theo sự tò mò, ý tưởng và khát vọng của bạn. Cùng nhau bước tiếp.</span>
            </p>
            <a class="btn btn-submit" href="jobs.php">
              <span class="language-en">Explore open roles</span>
              <span class="language-vi">Xem vị trí đang tuyển</span>
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
          </div>

          <div class="team-animation apply-team-animation">
            <div class="team-orbit team-orbit-one" aria-hidden="true"></div>
            <div class="team-orbit team-orbit-two" aria-hidden="true"></div>

            <div class="team-member team-member-one" aria-hidden="true">
              <span class="member-head"></span>
              <span class="member-body"></span>
            </div>
            <div class="team-member team-member-two" aria-hidden="true">
              <span class="member-head"></span>
              <span class="member-body"></span>
            </div>
            <div class="team-member team-member-three" aria-hidden="true">
              <span class="member-head"></span>
              <span class="member-body"></span>
            </div>

            <div class="team-message-card">
              <img src="images/logo.png" alt="" class="team-logo" />
              <p>
                <span class="language-en">
                  Different strengths.
                  <br />
                  <strong>One team.</strong>
                </span>
                <span class="language-vi">
                  Khác biệt về thế mạnh.
                  <br />
                  <strong>Một đội ngũ.</strong>
                </span>
              </p>
              <span class="team-caption">
                <span class="language-en">That&rsquo;s the T1 spirit.</span>
                <span class="language-vi">Đó chính là tinh thần T1.</span>
              </span>
            </div>

            <div class="team-floating-note team-note-one" aria-hidden="true">
              <i class="fa-solid fa-heart-pulse"></i>
            </div>
            <div class="team-floating-note team-note-two" aria-hidden="true">
              <i class="fa-solid fa-handshake"></i>
            </div>
            <span class="team-spark team-spark-one" aria-hidden="true"></span>
            <span class="team-spark team-spark-two" aria-hidden="true"></span>
            <span class="team-spark team-spark-three" aria-hidden="true"></span>
          </div>
        </div>
      </section>

      <section class="application-section" id="skip-to-application">
        <div class="container">
          <div class="application-layout">
            <!-- Left column: the steps of the application and what to prepare. -->
            <aside class="application-sidebar" aria-label="Application guide">
              <div class="sidebar-content">
                <p class="eyebrow">
                  <span class="language-en">YOUR APPLICATION</span>
                  <span class="language-vi">HỒ SƠ ỨNG TUYỂN</span>
                </p>
                <h2>
                  <span class="language-en">
                    A little about you.
                    <br />
                    A world of possibility.
                  </span>
                  <span class="language-vi">
                    Một chút về bạn.
                    <br />
                    Một thế giới cơ hội.
                  </span>
                </h2>
                <p class="sidebar-description">
                  <span class="language-en">Have your job reference ready, then tell us what you can bring to the team.</span>
                  <span class="language-vi">Hãy chuẩn bị mã tham chiếu công việc, rồi cho chúng tôi biết bạn mang đến điều gì.</span>
                </p>
                <nav class="section-nav" aria-label="Jump to application section">
                  <ol>
                    <li>
                      <a href="#personal-info">
                        <span class="step-number">01</span>
                        <span class="step-text">
                          <span class="language-en">Personal information</span>
                          <span class="language-vi">Thông tin cá nhân</span>
                          <small>
                            <span class="language-en">Start with the basics</span>
                            <span class="language-vi">Bắt đầu từ thông tin cơ bản</span>
                          </small>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#address-info">
                        <span class="step-number">02</span>
                        <span class="step-text">
                          <span class="language-en">Your address</span>
                          <span class="language-vi">Địa chỉ của bạn</span>
                          <small>
                            <span class="language-en">Where you&rsquo;re based</span>
                            <span class="language-vi">Nơi bạn đang sinh sống</span>
                          </small>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#job-details">
                        <span class="step-number">03</span>
                        <span class="step-text">
                          <span class="language-en">The right fit</span>
                          <span class="language-vi">Vị trí phù hợp</span>
                          <small>
                            <span class="language-en">Your role and skills</span>
                            <span class="language-vi">Vai trò và kỹ năng của bạn</span>
                          </small>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#submit-section">
                        <span class="step-number">04</span>
                        <span class="step-text">
                          <span class="language-en">Review &amp; submit</span>
                          <span class="language-vi">Xem lại &amp; gửi</span>
                          <small>
                            <span class="language-en">Ready for what&rsquo;s next</span>
                            <span class="language-vi">Sẵn sàng cho bước tiếp theo</span>
                          </small>
                        </span>
                      </a>
                    </li>
                  </ol>
                </nav>
                <p class="sidebar-help">
                  <span class="language-en">
                    Still finding your fit?
                    <br />
                    <a href="jobs.php">Take a look at our open roles</a>
                  </span>
                  <span class="language-vi">
                    Vẫn đang tìm vị trí phù hợp?
                    <br />
                    <a href="jobs.php">Xem các vị trí đang tuyển</a>
                  </span>
                </p>
              </div>
            </aside>

            <div class="application-card" id="application">
              <div class="form-heading">
                <div>
                  <p class="eyebrow">
                    <span class="language-en">MAKE YOUR NEXT MOVE</span>
                    <span class="language-vi">BƯỚC TIẾP THEO CỦA BẠN</span>
                  </p>
                  <h2>
                    <span class="language-en">Job application</span>
                    <span class="language-vi">Đơn ứng tuyển</span>
                  </h2>
                </div>
                <p class="required-note">
                  <span class="required">*</span>
                  <span class="language-en">Required fields</span>
                  <span class="language-vi">Trường bắt buộc</span>
                </p>
              </div>

              <!-- Result box: the EOI number after saving, the errors from process_eoi.php,
                   or a note about the job chosen through ?job= (only one is shown). -->
              <?php if ($eoiNumber): ?>
              <p class="apply-result ok" role="status"><span class="language-en">Application received. Your EOI number is <?= (int) $eoiNumber ?>.</span><span class="language-vi">Đã nhận đơn. Số EOI của bạn là <?= (int) $eoiNumber ?>.</span></p>
              <?php elseif ($errors): ?>
              <div class="apply-result bad" role="alert"><?php foreach ($errors as $error): ?><p><?= auth_language_pair($error) ?></p><?php endforeach; ?></div>
              <?php elseif ($selectedJob): /* (Hoang) Show a confirmation badge when ?job= matched an active role. */ ?>
              <p class="apply-result ok" role="status"><span class="language-en">Applying for <strong><?= auth_escape($selectedJob['reference']) ?></strong> &mdash; <?= auth_escape($selectedJob['title']['en'] ?? '') ?>.</span><span class="language-vi">Đang ứng tuyển <strong><?= auth_escape($selectedJob['reference']) ?></strong> &mdash; <?= auth_escape($selectedJob['title']['vi'] ?? '') ?>.</span></p>
              <?php elseif ($invalidJobNotice): /* (Hoang) Warn gently without echoing unvalidated query input. */ ?>
              <p class="apply-result bad" role="status"><span class="language-en">The selected job reference was not found among active openings. Please choose a valid role below.</span><span class="language-vi">Không tìm thấy mã công việc trong danh sách đang tuyển. Vui lòng chọn lại vị trí hợp lệ bên dưới.</span></p>
              <?php endif; ?>
              <!-- The application form. It posts to process_eoi.php (requirement A4).
                   enctype multipart/form-data is needed to send the CV file; novalidate turns off all browser checks
                   because every field is checked on the server. value="..." refills the fields after an error. -->
              <form
                action="process_eoi.php"
                method="POST"
                enctype="multipart/form-data"
                class="apply-form"
                novalidate
              >
                <!-- Section 1: name, date of birth, gender, email, phone. -->
                <fieldset class="form-section" id="personal-info">
                  <legend>
                    <span class="section-number" aria-hidden="true">01</span>
                    <span class="language-en">Personal information</span>
                    <span class="language-vi">Thông tin cá nhân</span>
                  </legend>
                  <p class="section-description">
                    <span class="language-en">Let&rsquo;s start with your details and how we can reach you.</span>
                    <span class="language-vi">Hãy bắt đầu với thông tin của bạn và cách chúng tôi có thể liên hệ.</span>
                  </p>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="first-name">
                        <span class="language-en">First Name</span>
                        <span class="language-vi">Tên</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="text"
                          id="first-name"
                          autocomplete="given-name"
                          name="first_name"
                          placeholder=" "
                        value="<?= auth_escape($values['first_name']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. Sy Tho</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: Sỹ Thọ</span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label for="last-name">
                        <span class="language-en">Last Name</span>
                        <span class="language-vi">Họ</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="text"
                          id="last-name"
                          autocomplete="family-name"
                          name="last_name"
                          placeholder=" "
                        value="<?= auth_escape($values['last_name']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. Nguyen</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: Nguyễn</span>
                      </span>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="dob">
                        <span class="language-en">Date of Birth</span>
                        <span class="language-vi">Ngày sinh</span>
                        <span class="required">*</span>
                      </label>
                      <input type="date" id="dob" autocomplete="bday" name="date_of_birth" value="<?= auth_escape($values['date_of_birth']) ?>" />
                    </div>
                    <div class="form-group">
                      <span class="field-label" id="gender-label">
                        <span class="language-en">Gender</span>
                        <span class="language-vi">Giới tính</span>
                        <span class="required">*</span>
                      </span>
                      <div class="radio-group" role="radiogroup" aria-labelledby="gender-label">
                        <label class="radio-label">
                          <input type="radio" name="gender" value="male" <?= $values['gender'] === 'male' ? 'checked' : '' ?> />
                          <span class="language-en">Male</span>
                          <span class="language-vi">Nam</span>
                        </label>
                        <label class="radio-label">
                          <input type="radio" name="gender" value="female" <?= $values['gender'] === 'female' ? 'checked' : '' ?> />
                          <span class="language-en">Female</span>
                          <span class="language-vi">Nữ</span>
                        </label>
                        <label class="radio-label">
                          <input type="radio" name="gender" value="other" <?= $values['gender'] === 'other' ? 'checked' : '' ?> />
                          <span class="language-en">Other</span>
                          <span class="language-vi">Khác</span>
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="email">
                        <span class="language-en">Email Address</span>
                        <span class="language-vi">Địa chỉ email</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input type="text" id="email" autocomplete="email" name="email" placeholder=" " value="<?= auth_escape($values['email']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. example@email.com</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: tên_mẫu@email.com</span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label for="phone">
                        <span class="language-en">Phone Number</span>
                        <span class="language-vi">Số điện thoại</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="tel"
                          id="phone"
                          autocomplete="tel"
                          name="phone"
                          placeholder=" "
                        value="<?= auth_escape($values['phone']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. 0412 345 678</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: 0412 345 678</span>
                      </span>
                    </div>
                  </div>
                </fieldset>

                <!-- Section 2: street address, suburb/town, state, postcode. -->
                <fieldset class="form-section" id="address-info">
                  <legend>
                    <span class="section-number" aria-hidden="true">02</span>
                    <span class="language-en">Your address</span>
                    <span class="language-vi">Địa chỉ của bạn</span>
                  </legend>
                  <p class="section-description">
                    <span class="language-en">Tell us where you&rsquo;re currently based.</span>
                    <span class="language-vi">Cho chúng tôi biết bạn đang sinh sống ở đâu.</span>
                  </p>

                  <div class="form-group form-group-full">
                    <label for="street">
                      <span class="language-en">Street Address</span>
                      <span class="language-vi">Địa chỉ đường</span>
                      <span class="required">*</span>
                    </label>
                    <span class="placeholder-field">
                      <input type="text" id="street" name="street_address" placeholder=" " value="<?= auth_escape($values['street_address']) ?>" />
                      <span class="input-placeholder language-en" aria-hidden="true">e.g. 123 Burwood Road</span>
                      <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: 123 đường Burwood</span>
                    </span>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="suburb">
                        <span class="language-en">Suburb/City</span>
                        <span class="language-vi">Quận/Thành phố</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="text"
                          id="suburb"
                          autocomplete="address-level2"
                          name="suburb"
                          placeholder=" "
                        value="<?= auth_escape($values['suburb']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. Hawthorn</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: Thành phố Hawthorn</span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label id="state-label" for="state-en">
                        <span class="language-en">State</span>
                        <span class="language-vi">Bang/Tỉnh</span>
                        <span class="required">*</span>
                      </label>
                      <select id="state-en" aria-labelledby="state-label" autocomplete="address-level1" name="state">
                        <option value="" disabled <?= $values['state'] === '' ? 'selected' : '' ?> class="language-en">-- Select State --</option>
                        <option value="" disabled <?= $values['state'] === '' ? 'selected' : '' ?> class="language-vi">-- Chọn bang --</option>
                        <?php foreach (['VIC', 'NSW', 'QLD', 'SA', 'WA', 'TAS', 'NT', 'ACT'] as $state): ?>
                        <option value="<?= $state ?>" <?= $values['state'] === $state ? 'selected' : '' ?>><?= $state ?></option>
                        <?php endforeach; ?>
                      </select>

                    </div>
                    <div class="form-group">
                      <label for="postcode">
                        <span class="language-en">Postcode</span>
                        <span class="language-vi">Mã bưu chính</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="text"
                          id="postcode"
                          inputmode="numeric"
                          autocomplete="postal-code"
                          name="postcode"
                          placeholder=" "
                        value="<?= auth_escape($values['postcode']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. 3122</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: 3122</span>
                      </span>
                    </div>
                  </div>
                </fieldset>

                <!-- Section 3: job reference, position (options from includes/apply_options.php), skills, other skills, CV. -->
                <fieldset class="form-section" id="job-details">
                  <legend>
                    <span class="section-number" aria-hidden="true">03</span>
                    <span class="language-en">Your role &amp; skills</span>
                    <span class="language-vi">Vai trò &amp; kỹ năng</span>
                  </legend>
                  <p class="section-description">
                    <span class="language-en">Choose your role, the skills you&rsquo;d bring to T1, and upload your CV.</span>
                    <span class="language-vi">Chọn vị trí, kỹ năng bạn mang đến T1, và tải lên sơ yếu lý lịch của bạn.</span>
                  </p>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="job-ref">
                        <span class="language-en">Job Reference Number</span>
                        <span class="language-vi">Mã tham chiếu công việc</span>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="text"
                          id="job-ref"
                          name="job_reference"
                          placeholder=" "
                        value="<?= auth_escape($values['job_reference']) ?>" />
                        <span class="input-placeholder language-en" aria-hidden="true">e.g. AB123</span>
                        <span class="input-placeholder language-vi" aria-hidden="true">Ví dụ: AB123</span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label id="position-label" for="position-en">
                        <span class="language-en">Preferred Position</span>
                        <span class="language-vi">Vị trí mong muốn</span>
                        <span class="required">*</span>
                      </label>
                      <select id="position-en" aria-labelledby="position-label" name="position">
                        <option value="" disabled <?= $values['position'] === '' ? 'selected' : '' ?> class="language-en">-- Select Position --</option>
                        <option value="" disabled <?= $values['position'] === '' ? 'selected' : '' ?> class="language-vi">-- Chọn vị trí --</option>
                        <?php /* (Hoang) Render every position defined in $applyPositionLabels in EN and VI. */ ?>
                        <?php foreach ($applyPositionLabels as $position => $label): ?>
                        <option value="<?= $position ?>" <?= $values['position'] === $position ? 'selected' : '' ?> class="language-en"><?= $label[0] ?></option>
                        <option value="<?= $position ?>" <?= $values['position'] === $position ? 'selected' : '' ?> class="language-vi"><?= $label[1] ?></option>
                        <?php endforeach; ?>
                      </select>

                    </div>
                  </div>

                  <div class="form-group form-group-full">
                    <span class="field-label" id="skills-label">
                      <span class="language-en">Key Skills</span>
                      <span class="language-vi">Kỹ năng chính</span>
                      <span class="optional">
                        <span class="language-en">(optional)</span>
                        <span class="language-vi">(không bắt buộc)</span>
                      </span>
                    </span>
                    <div class="checkbox-group" role="group" aria-labelledby="skills-label">
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="html-css" <?= in_array('html-css', $values['skills'], true) ? 'checked' : '' ?> />
                        HTML/CSS
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="javascript" <?= in_array('javascript', $values['skills'], true) ? 'checked' : '' ?> />
                        JavaScript
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="php" <?= in_array('php', $values['skills'], true) ? 'checked' : '' ?> />
                        PHP
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="sql" <?= in_array('sql', $values['skills'], true) ? 'checked' : '' ?> />
                        <span class="language-en">SQL/Database</span>
                        <span class="language-vi">SQL/Cơ sở dữ liệu</span>
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="python" <?= in_array('python', $values['skills'], true) ? 'checked' : '' ?> />
                        Python
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="project-management" <?= in_array('project-management', $values['skills'], true) ? 'checked' : '' ?> />
                        <span class="language-en">Project Management</span>
                        <span class="language-vi">Quản lý dự án</span>
                      </label>
                    </div>
                  </div>

                  <div class="form-group form-group-full">
                    <label for="other-skills">
                      <span class="language-en">Other Skills &amp; Qualifications</span>
                      <span class="language-vi">Kỹ năng &amp; bằng cấp khác</span>
                    </label>
                    <span class="placeholder-field">
                      <textarea
                        id="other-skills"
                        name="other_skills"
                        rows="5"
                        placeholder=" "
                        aria-describedby="other-skills-help"
                      ><?= auth_escape($values['other_skills']) ?></textarea>
                      <span class="input-placeholder language-en" aria-hidden="true">
                        Describe any additional skills, certifications, or relevant experience...
                      </span>
                      <span class="input-placeholder language-vi" aria-hidden="true">
                        Mô tả kỹ năng, chứng chỉ hoặc kinh nghiệm liên quan khác...
                      </span>
                    </span>
                    <small id="other-skills-help" class="form-help">
                      <span class="language-en">Maximum 500 characters</span>
                      <span class="language-vi">Tối đa 500 ký tự</span>
                    </small>
                  </div>

                  <div class="form-group form-group-full">
                    <label for="cv">
                      <span class="language-en">Upload CV</span>
                      <span class="language-vi">Tải lên sơ yếu lí lịch</span>
                      <span class="required">*</span>
                    </label>
                    <span class="file-input-wrap">
                      <input type="file" id="cv" name="cv" aria-describedby="cv-help" />
                      <label class="file-button-label" for="cv"><span class="language-en">Choose File</span><span class="language-vi">Chọn tệp</span></label>
                    </span>
                    <small id="cv-help" class="form-help file-note">
                      <span class="language-en">PDF, DOC or DOCX, maximum 5 MB</span>
                      <span class="language-vi">PDF, DOC hoặc DOCX, tối đa 5 MB</span>
                    </small>
                  </div>
                </fieldset>

                <!-- Section 4: accept the terms and send. -->
                <fieldset class="form-section" id="submit-section">
                  <legend>
                    <span class="section-number" aria-hidden="true">04</span>
                    <span class="language-en">Review &amp; submit</span>
                    <span class="language-vi">Xem lại &amp; gửi</span>
                  </legend>
                  <p class="section-description">
                    <span class="language-en">One last look, then you&rsquo;re ready to take the next step.</span>
                    <span class="language-vi">Xem lại lần cuối, rồi bạn sẵn sàng cho bước tiếp theo.</span>
                  </p>

                  <div class="acknowledgement">
                    <h3>
                      <span class="language-en">Acknowledgement of Country</span>
                      <span class="language-vi">Lời tri ân tới Chủ nhân Truyền thống</span>
                    </h3>
                    <p>
                      <span class="language-en">
                        We acknowledge the Traditional Owners of the land on which we work and live, and pay our respects to Elders past,
                        present and emerging.
                      </span>
                      <span class="language-vi">
                        Chúng tôi tri ân các Chủ nhân Truyền thống của vùng đất nơi chúng tôi làm việc và sinh sống, và gửi lời kính trọng
                        tới các bậc trưởng lão trong quá khứ, hiện tại và tương lai.
                      </span>
                    </p>
                  </div>

                  <div class="form-group form-group-full">
                    <label class="checkbox-label terms-label">
                      <input type="checkbox" id="terms" name="terms" <?= $values['terms'] ? 'checked' : '' ?> />
                      <span>
                        <span class="language-en">
                          I confirm that all information provided is accurate and I agree to the
                          <a href="#">terms and conditions</a>
                          .
                        </span>
                        <span class="language-vi">
                          Tôi xác nhận mọi thông tin đã cung cấp là chính xác và đồng ý với
                          <a href="#">điều khoản và điều kiện</a>
                          .
                        </span>
                        <span class="required">*</span>
                      </span>
                    </label>
                  </div>

                  <div class="form-buttons">
                    <button type="reset" class="btn btn-reset"><span class="language-en">Reset Form</span><span class="language-vi">Đặt lại biểu mẫu</span></button>
                    <button type="submit" class="btn btn-submit"><span class="language-en">Submit Application</span><span class="language-vi">Gửi đơn ứng tuyển</span></button>
                  </div>
                </fieldset>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>

    <?php include 'footer.inc'; ?>
