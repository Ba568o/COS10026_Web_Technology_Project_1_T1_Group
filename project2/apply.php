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
              <?= t1_e('YOUR FUTURE AT T1', 'TƯƠNG LAI CỦA BẠN TẠI T1') ?>
            </p>
            <h1 id="apply-heading">
              <?= t1_text('Great things start <br /> with you.', 'Những điều tuyệt vời <br /> bắt đầu từ bạn.') ?>
            </h1>
            <p class="hero-text">
              <?= t1_e('Bring your curiosity, your ideas, and your ambition. Let’s take the next step, together.', 'Hãy mang theo sự tò mò, ý tưởng và khát vọng của bạn. Cùng nhau bước tiếp.') ?>
            </p>
            <a class="btn btn-submit" href="jobs.php">
              <?= t1_e('Explore open roles', 'Xem vị trí đang tuyển') ?>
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
                <?= t1_text('Different strengths. <br /> <strong>One team.</strong>', 'Khác biệt về thế mạnh. <br /> <strong>Một đội ngũ.</strong>') ?>
              </p>
              <span class="team-caption">
                <?= t1_e('That’s the T1 spirit.', 'Đó chính là tinh thần T1.') ?>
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
                  <?= t1_e('YOUR APPLICATION', 'HỒ SƠ ỨNG TUYỂN') ?>
                </p>
                <h2>
                  <?= t1_text('A little about you. <br /> A world of possibility.', 'Một chút về bạn. <br /> Một thế giới cơ hội.') ?>
                </h2>
                <p class="sidebar-description">
                  <?= t1_e('Have your job reference ready, then tell us what you can bring to the team.', 'Hãy chuẩn bị mã tham chiếu công việc, rồi cho chúng tôi biết bạn mang đến điều gì.') ?>
                </p>
                <nav class="section-nav" aria-label="Jump to application section">
                  <ol>
                    <li>
                      <a href="#personal-info">
                        <span class="step-number">01</span>
                        <span class="step-text">
                          <?= t1_e('Personal information', 'Thông tin cá nhân') ?>
                          <small>
                            <?= t1_e('Start with the basics', 'Bắt đầu từ thông tin cơ bản') ?>
                          </small>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#address-info">
                        <span class="step-number">02</span>
                        <span class="step-text">
                          <?= t1_e('Your address', 'Địa chỉ của bạn') ?>
                          <small>
                            <?= t1_e('Where you’re based', 'Nơi bạn đang sinh sống') ?>
                          </small>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#job-details">
                        <span class="step-number">03</span>
                        <span class="step-text">
                          <?= t1_e('The right fit', 'Vị trí phù hợp') ?>
                          <small>
                            <?= t1_e('Your role and skills', 'Vai trò và kỹ năng của bạn') ?>
                          </small>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#submit-section">
                        <span class="step-number">04</span>
                        <span class="step-text">
                          <?= t1_e('Review & submit', 'Xem lại & gửi') ?>
                          <small>
                            <?= t1_e('Ready for what’s next', 'Sẵn sàng cho bước tiếp theo') ?>
                          </small>
                        </span>
                      </a>
                    </li>
                  </ol>
                </nav>
                <p class="sidebar-help">
                  <?= t1_text('Still finding your fit? <br /> <a href="jobs.php">Take a look at our open roles</a>', 'Vẫn đang tìm vị trí phù hợp? <br /> <a href="jobs.php">Xem các vị trí đang tuyển</a>') ?>
                </p>
              </div>
            </aside>

            <div class="application-card" id="application">
              <div class="form-heading">
                <div>
                  <p class="eyebrow">
                    <?= t1_e('MAKE YOUR NEXT MOVE', 'BƯỚC TIẾP THEO CỦA BẠN') ?>
                  </p>
                  <h2>
                    <?= t1_e('Job application', 'Đơn ứng tuyển') ?>
                  </h2>
                </div>
                <p class="required-note">
                  <span class="required">*</span>
                  <?= t1_e('Required fields', 'Trường bắt buộc') ?>
                </p>
              </div>

              <!-- Result box: the EOI number after saving, the errors from process_eoi.php,
                   or a note about the job chosen through ?job= (only one is shown). -->
              <?php if ($eoiNumber): ?>
              <p class="apply-result ok" role="status"><?= t1_e('Application received. Your EOI number is ' . (int) $eoiNumber . '.', 'Đã nhận đơn. Số EOI của bạn là ' . (int) $eoiNumber . '.') ?></p>
              <?php elseif ($errors): ?>
              <div class="apply-result bad" role="alert"><?php foreach ($errors as $error): ?><p><?= auth_language_pair($error) ?></p><?php endforeach; ?></div>
              <?php elseif ($selectedJob): /* (Hoang) Show a confirmation badge when ?job= matched an active role. */ ?>
              <p class="apply-result ok" role="status"><?= t1_e('Applying for', 'Đang ứng tuyển') ?> <strong><?= auth_escape($selectedJob['reference']) ?></strong> &mdash; <?= auth_escape(t1_pick($selectedJob['title'])) ?>.</p>
              <?php elseif ($invalidJobNotice): /* (Hoang) Warn gently without echoing unvalidated query input. */ ?>
              <p class="apply-result bad" role="status"><?= t1_e('The selected job reference was not found among active openings. Please choose a valid role below.', 'Không tìm thấy mã công việc trong danh sách đang tuyển. Vui lòng chọn lại vị trí hợp lệ bên dưới.') ?></p>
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
                    <?= t1_e('Personal information', 'Thông tin cá nhân') ?>
                  </legend>
                  <p class="section-description">
                    <?= t1_e('Let’s start with your details and how we can reach you.', 'Hãy bắt đầu với thông tin của bạn và cách chúng tôi có thể liên hệ.') ?>
                  </p>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="first-name">
                        <?= t1_e('First Name', 'Tên') ?>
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
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. Sy Tho', 'Ví dụ: Sỹ Thọ') ?></span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label for="last-name">
                        <?= t1_e('Last Name', 'Họ') ?>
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
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. Nguyen', 'Ví dụ: Nguyễn') ?></span>
                      </span>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="dob">
                        <?= t1_e('Date of Birth', 'Ngày sinh') ?>
                        <span class="required">*</span>
                      </label>
                      <input type="date" id="dob" autocomplete="bday" name="date_of_birth" value="<?= auth_escape($values['date_of_birth']) ?>" />
                    </div>
                    <div class="form-group">
                      <span class="field-label" id="gender-label">
                        <?= t1_e('Gender', 'Giới tính') ?>
                        <span class="required">*</span>
                      </span>
                      <div class="radio-group" role="radiogroup" aria-labelledby="gender-label">
                        <label class="radio-label">
                          <input type="radio" name="gender" value="male" <?= $values['gender'] === 'male' ? 'checked' : '' ?> />
                          <?= t1_e('Male', 'Nam') ?>
                        </label>
                        <label class="radio-label">
                          <input type="radio" name="gender" value="female" <?= $values['gender'] === 'female' ? 'checked' : '' ?> />
                          <?= t1_e('Female', 'Nữ') ?>
                        </label>
                        <label class="radio-label">
                          <input type="radio" name="gender" value="other" <?= $values['gender'] === 'other' ? 'checked' : '' ?> />
                          <?= t1_e('Other', 'Khác') ?>
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="email">
                        <?= t1_e('Email Address', 'Địa chỉ email') ?>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input type="text" id="email" autocomplete="email" name="email" placeholder=" " value="<?= auth_escape($values['email']) ?>" />
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. example@email.com', 'Ví dụ: tên_mẫu@email.com') ?></span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label for="phone">
                        <?= t1_e('Phone Number', 'Số điện thoại') ?>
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
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. 0412 345 678', 'Ví dụ: 0412 345 678') ?></span>
                      </span>
                    </div>
                  </div>
                </fieldset>

                <!-- Section 2: street address, suburb/town, state, postcode. -->
                <fieldset class="form-section" id="address-info">
                  <legend>
                    <span class="section-number" aria-hidden="true">02</span>
                    <?= t1_e('Your address', 'Địa chỉ của bạn') ?>
                  </legend>
                  <p class="section-description">
                    <?= t1_e('Tell us where you’re currently based.', 'Cho chúng tôi biết bạn đang sinh sống ở đâu.') ?>
                  </p>

                  <div class="form-group form-group-full">
                    <label for="street">
                      <?= t1_e('Street Address', 'Địa chỉ đường') ?>
                      <span class="required">*</span>
                    </label>
                    <span class="placeholder-field">
                      <input type="text" id="street" name="street_address" placeholder=" " value="<?= auth_escape($values['street_address']) ?>" />
                      <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. 123 Burwood Road', 'Ví dụ: 123 đường Burwood') ?></span>
                    </span>
                  </div>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="suburb">
                        <?= t1_e('Suburb/City', 'Quận/Thành phố') ?>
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
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. Hawthorn', 'Ví dụ: Thành phố Hawthorn') ?></span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label id="state-label" for="state-en">
                        <?= t1_e('State', 'Bang/Tỉnh') ?>
                        <span class="required">*</span>
                      </label>
                      <select id="state-en" aria-labelledby="state-label" autocomplete="address-level1" name="state">
                        <option value="" disabled <?= $values['state'] === '' ? 'selected' : '' ?>><?= t1_e('-- Select State --', '-- Chọn bang --') ?></option>
                        <?php foreach (['VIC', 'NSW', 'QLD', 'SA', 'WA', 'TAS', 'NT', 'ACT'] as $state): ?>
                        <option value="<?= $state ?>" <?= $values['state'] === $state ? 'selected' : '' ?>><?= $state ?></option>
                        <?php endforeach; ?>
                      </select>

                    </div>
                    <div class="form-group">
                      <label for="postcode">
                        <?= t1_e('Postcode', 'Mã bưu chính') ?>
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
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. 3122', 'Ví dụ: 3122') ?></span>
                      </span>
                    </div>
                  </div>
                </fieldset>

                <!-- Section 3: job reference, position (options from includes/apply_options.php), skills, other skills, CV. -->
                <fieldset class="form-section" id="job-details">
                  <legend>
                    <span class="section-number" aria-hidden="true">03</span>
                    <?= t1_e('Your role & skills', 'Vai trò & kỹ năng') ?>
                  </legend>
                  <p class="section-description">
                    <?= t1_e('Choose your role, the skills you’d bring to T1, and upload your CV.', 'Chọn vị trí, kỹ năng bạn mang đến T1, và tải lên sơ yếu lý lịch của bạn.') ?>
                  </p>

                  <div class="form-row">
                    <div class="form-group">
                      <label for="job-ref">
                        <?= t1_e('Job Reference Number', 'Mã tham chiếu công việc') ?>
                        <span class="required">*</span>
                      </label>
                      <span class="placeholder-field">
                        <input
                          type="text"
                          id="job-ref"
                          name="job_reference"
                          placeholder=" "
                        value="<?= auth_escape($values['job_reference']) ?>" />
                        <span class="input-placeholder" aria-hidden="true"><?= t1_e('e.g. AB123', 'Ví dụ: AB123') ?></span>
                      </span>
                    </div>
                    <div class="form-group">
                      <label id="position-label" for="position-en">
                        <?= t1_e('Preferred Position', 'Vị trí mong muốn') ?>
                        <span class="required">*</span>
                      </label>
                      <select id="position-en" aria-labelledby="position-label" name="position">
                        <option value="" disabled <?= $values['position'] === '' ? 'selected' : '' ?>><?= t1_e('-- Select Position --', '-- Chọn vị trí --') ?></option>
                        <?php /* (Hoang) One option per position in $applyPositionLabels, labelled in the active language. */ ?>
                        <?php foreach ($applyPositionLabels as $position => $label): ?>
                        <option value="<?= $position ?>" <?= $values['position'] === $position ? 'selected' : '' ?>><?= t1_e($label[0], $label[1]) ?></option>
                        <?php endforeach; ?>
                      </select>

                    </div>
                  </div>

                  <div class="form-group form-group-full">
                    <span class="field-label" id="skills-label">
                      <?= t1_e('Key Skills', 'Kỹ năng chính') ?>
                      <span class="optional">
                        <?= t1_e('(optional)', '(không bắt buộc)') ?>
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
                        <?= t1_e('SQL/Database', 'SQL/Cơ sở dữ liệu') ?>
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="python" <?= in_array('python', $values['skills'], true) ? 'checked' : '' ?> />
                        Python
                      </label>
                      <label class="checkbox-label">
                        <input type="checkbox" name="skills[]" value="project-management" <?= in_array('project-management', $values['skills'], true) ? 'checked' : '' ?> />
                        <?= t1_e('Project Management', 'Quản lý dự án') ?>
                      </label>
                    </div>
                  </div>

                  <div class="form-group form-group-full">
                    <label for="other-skills">
                      <?= t1_e('Other Skills & Qualifications', 'Kỹ năng & bằng cấp khác') ?>
                    </label>
                    <span class="placeholder-field">
                      <textarea
                        id="other-skills"
                        name="other_skills"
                        rows="5"
                        placeholder=" "
                        aria-describedby="other-skills-help"
                      ><?= auth_escape($values['other_skills']) ?></textarea>
                      <span class="input-placeholder" aria-hidden="true"><?= t1_e('Describe any additional skills, certifications, or relevant experience...', 'Mô tả kỹ năng, chứng chỉ hoặc kinh nghiệm liên quan khác...') ?></span>
                    </span>
                    <small id="other-skills-help" class="form-help">
                      <?= t1_e('Maximum 500 characters', 'Tối đa 500 ký tự') ?>
                    </small>
                  </div>

                  <div class="form-group form-group-full">
                    <label for="cv">
                      <?= t1_e('Upload CV', 'Tải lên sơ yếu lí lịch') ?>
                      <span class="required">*</span>
                    </label>
                    <span class="file-input-wrap">
                      <input type="file" id="cv" name="cv" aria-describedby="cv-help" />
                      <label class="file-button-label" for="cv"><?= t1_e('Choose File', 'Chọn tệp') ?></label>
                    </span>
                    <small id="cv-help" class="form-help file-note">
                      <?= t1_e('PDF, DOC or DOCX, maximum 5 MB', 'PDF, DOC hoặc DOCX, tối đa 5 MB') ?>
                    </small>
                  </div>
                </fieldset>

                <!-- Section 4: accept the terms and send. -->
                <fieldset class="form-section" id="submit-section">
                  <legend>
                    <span class="section-number" aria-hidden="true">04</span>
                    <?= t1_e('Review & submit', 'Xem lại & gửi') ?>
                  </legend>
                  <p class="section-description">
                    <?= t1_e('One last look, then you’re ready to take the next step.', 'Xem lại lần cuối, rồi bạn sẵn sàng cho bước tiếp theo.') ?>
                  </p>

                  <div class="acknowledgement">
                    <h3>
                      <?= t1_e('Acknowledgement of Country', 'Lời tri ân tới Chủ nhân Truyền thống') ?>
                    </h3>
                    <p>
                      <?= t1_e('We acknowledge the Traditional Owners of the land on which we work and live, and pay our respects to Elders past, present and emerging.', 'Chúng tôi tri ân các Chủ nhân Truyền thống của vùng đất nơi chúng tôi làm việc và sinh sống, và gửi lời kính trọng tới các bậc trưởng lão trong quá khứ, hiện tại và tương lai.') ?>
                    </p>
                  </div>

                  <div class="form-group form-group-full">
                    <label class="checkbox-label terms-label">
                      <input type="checkbox" id="terms" name="terms" <?= $values['terms'] ? 'checked' : '' ?> />
                      <span>
                        <?= t1_text('I confirm that all information provided is accurate and I agree to the <a href="tos.php" target="_blank" rel="noopener">terms and conditions</a>.', 'Tôi xác nhận mọi thông tin đã cung cấp là chính xác và đồng ý với <a href="tos.php" target="_blank" rel="noopener">điều khoản và điều kiện</a>.') ?>
                        <span class="required">*</span>
                      </span>
                    </label>
                  </div>

                  <div class="form-buttons">
                    <button type="reset" class="btn btn-reset"><?= t1_e('Reset Form', 'Đặt lại biểu mẫu') ?></button>
                    <button type="submit" class="btn btn-submit"><?= t1_e('Submit Application', 'Gửi đơn ứng tuyển') ?></button>
                  </div>
                </fieldset>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>

    <?php include 'footer.inc'; ?>
