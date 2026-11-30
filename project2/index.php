<?php
/**
 * index.php — home page of the T1 Health & Wellness careers site.
 *
 * Sections, top to bottom (styles in styles/index.css use the same numbers):
 *   2. Hero          — looping video background (images/hero-loop.mp4, poster images/hero-poster.jpg)
 *   3. Role ticker   — open role titles sliding sideways
 *   4. Section 1     — What we build (bento grid of the three products)
 *   5. Section 2     — Why work at T1 (three values)
 *   6. Section 3     — Careers banner (kept from Project 1)
 *   7. Section 4     — Job pulse (salary chart of the open roles)
 * Header/navigation come from header.inc + nav.inc, the footer from footer.inc.
 * No JavaScript: every animation is CSS. The hero figures, the role ticker and Job Pulse (section 4) are read
 * from the jobs table through jobs_pulse_summary() in database/jobs_helpers.php, so they always match jobs.php.
 */

// Values read by header.inc (title, meta description, stylesheet, <body> id/class) and nav.inc (current page).
$pageTitle = 'T1 Group - Health & Wellness';
$pageDescription = 'T1 Health & Wellness careers: open roles in digital health, what our teams build and why to work with us.';
$bodyClass = 'index-page';      // every rule in styles/index.css starts with body.index-page
$pageStylesheet = 'index.css';
$bodyId = 'top';                // target of the footer's "back to top" link
$currentPage = basename($_SERVER['PHP_SELF']);

// ---- Data from the jobs table (falls back to database/jobs_seed.php if MySQL is down) ----
require_once __DIR__ . '/includes/lang.php';   // t1_text(), t1_e(), t1_pick(): print the language chosen in the gear menu
require_once __DIR__ . '/database/jobs_helpers.php';
$pulse = jobs_pulse_summary();

// Small output helpers for this page.
$h = static fn ($text): string => htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$usd = static fn (int $amount): string => '$' . number_format($amount);
$usdShort = static fn (int $amount): string => $amount === 0 ? '$0' : '$' . rtrim(rtrim(number_format($amount / 1000, 1), '0'), '.') . 'k';
// Number as a word in the active language ("six" / "sáu"); digits above twelve.
$word = static function (int $n): string {
    $words = [
        'en' => ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve'],
        'vi' => ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín', 'mười', 'mười một', 'mười hai'],
    ];
    return $words[t1_lang()][$n] ?? (string) $n;
};
$capital = static fn (string $text): string => mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
$roles = $pulse['total'];
$cityCount = count($pulse['cities']);
// Sentence under the Job Pulse heading, e.g. "Six open roles across four cities, ranked by…".
$pulseLead = t1_text(
    sprintf('%s open %s across %s %s, ranked by how high the monthly salary can go.',
        $capital($word($roles)), $roles === 1 ? 'role' : 'roles', $word($cityCount), $cityCount === 1 ? 'city' : 'cities'),
    sprintf('%s vị trí tại %s thành phố, xếp theo mức lương tối đa mỗi tháng.', $capital($word($roles)), $word($cityCount))
);

include 'header.inc';
include 'nav.inc';
?>
<!-- MAIN CONTENT: home page of the T1 careers site — video hero, what T1 builds, why work here, careers, and the open roles at a glance. -->

    <main id="main-content">
      <!-- HERO: full-width looping video behind the headline.
           The video is muted, loops and plays inline, so browsers allow it to start on its own (no JavaScript).
           poster = still frame shown while the video loads or if it cannot play.
           aria-hidden: the video is decoration only; all the information is in the text. -->
      <section class="home-hero" aria-labelledby="hero-heading">
        <video class="home-hero-video" autoplay muted loop playsinline preload="metadata" poster="images/hero-poster.jpg" aria-hidden="true">
          <source src="images/hero-loop.mp4" type="video/mp4" />
        </video>
        <!-- Dark gradient over the video so the white text stays readable. -->
        <div class="home-hero-shade" aria-hidden="true"></div>

        <div class="home-hero-inner">
          <p class="home-hero-eyebrow">
            <span class="live-dot" aria-hidden="true"></span>
            <?= t1_e('NOW HIRING · 6 OPEN ROLES', 'ĐANG TUYỂN · 6 VỊ TRÍ') ?>
          </p>

          <h1 id="hero-heading">
            <?= t1_e('Build better health.', 'Kiến tạo sức khỏe.') ?>
            <br />
            <em>
              <?= t1_e('Shape smarter care.', 'Định hình chăm sóc.') ?>
            </em>
          </h1>

          <p class="home-hero-text">
            <?= t1_e('T1 builds online patient platforms, booking systems and health information websites. Join the designers, developers, analysts, testers and support specialists who make care easier to reach.', 'T1 xây dựng nền tảng bệnh nhân trực tuyến, hệ thống đặt lịch và website thông tin sức khỏe. Hãy cùng các nhà thiết kế, lập trình viên, chuyên viên dữ liệu, kiểm thử và hỗ trợ giúp việc chăm sóc sức khỏe dễ tiếp cận hơn.') ?>
          </p>

          <div class="home-hero-actions">
            <a class="hero-btn hero-btn-primary" href="jobs.php">
              <?= t1_e('Explore jobs', 'Xem việc làm') ?>
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
            <a class="hero-btn hero-btn-ghost" href="about.php">
              <?= t1_e('Meet the team', 'Gặp đội ngũ') ?>
            </a>
          </div>

          <!-- Three quick facts, counted from the jobs table. -->
          <ul class="home-hero-facts">
            <li>
              <strong><?= $roles ?></strong>
              <?= t1_e($roles === 1 ? 'open role' : 'open roles', 'vị trí đang tuyển') ?>
            </li>
            <li>
              <strong><?= $cityCount ?></strong>
              <?= t1_e(($cityCount === 1 ? 'city' : 'cities') . ' in Vietnam', 'thành phố tại Việt Nam') ?>
            </li>
            <li>
              <?php if ($pulse['salary_low'] !== null): ?>
              <strong><?= $usd($pulse['salary_low']) ?>–<?= $usd($pulse['salary_high']) ?></strong>
              <?php else: ?>
              <strong>
                <?= t1_e('Negotiable', 'Thỏa thuận') ?>
              </strong>
              <?php endif; ?>
              <?= t1_e('monthly salary', 'lương mỗi tháng') ?>
            </li>
          </ul>
        </div>

        <!-- Jump to the next section. -->
        <a class="home-hero-scroll" href="#what-we-build">
          <?= t1_e('Scroll', 'Cuộn xuống') ?>
          <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
        </a>
      </section>

      <!-- ROLE TICKER: the open roles scroll sideways (CSS animation). The list is printed twice so the loop has no gap;
           the second copy is aria-hidden so screen readers read the roles once. Hover pauses it. -->
      <div class="role-ticker">
        <ul class="role-ticker-track">
          <?php
          // Role titles from the jobs table. [English, Vietnamese]
          $tickerRoles = array_map(static fn (array $job): array => [$job['title']['en'], $job['title']['vi']], $pulse['jobs']);
          foreach ([false, true] as $isCopy):
              foreach ($tickerRoles as [$roleEn, $roleVi]): ?>
          <li<?= $isCopy ? ' aria-hidden="true"' : '' ?>>
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            <?= $h(t1_text($roleEn, $roleVi)) ?>
          </li>
          <?php endforeach;
          endforeach; ?>
        </ul>
      </div>

      <!-- SECTION 1: WHAT WE BUILD — the three products as a bento grid.
           Each card says who uses the product and which T1 teams work on it. -->
      <section class="build" id="what-we-build" aria-labelledby="build-heading">
        <div class="home-container">
          <div class="build-heading">
            <div>
              <p class="section-label">
                <?= t1_e('WHAT WE BUILD', 'CHÚNG TÔI XÂY DỰNG GÌ') ?>
              </p>
              <h2 id="build-heading">
                <?= t1_e('Three products. One goal: care people can reach.', 'Ba sản phẩm. Một mục tiêu: chăm sóc ai cũng tiếp cận được.') ?>
              </h2>
            </div>
            <p class="build-intro">
              <?= t1_e('Every role at T1 works on at least one of these, from the first line of code to the last word on the page.', 'Mỗi vị trí ở T1 đều góp phần vào ít nhất một sản phẩm, từ dòng code đầu tiên đến chữ cuối cùng trên trang.') ?>
            </p>
          </div>

          <div class="build-grid">
            <!-- Card 01 (large): patient platforms, with a small CSS-drawn app preview. -->
            <article class="build-card build-card-feature">
              <span class="build-number" aria-hidden="true">01</span>
              <div class="build-icon" aria-hidden="true"><i class="fa-solid fa-laptop-medical"></i></div>
              <h3>
                <?= t1_e('Online Patient Platforms', 'Nền tảng bệnh nhân trực tuyến') ?>
              </h3>
              <p>
                <?= t1_e('We support digital platforms that help patients access healthcare services conveniently.', 'Chúng tôi phát triển các nền tảng số giúp bệnh nhân tiếp cận dịch vụ chăm sóc sức khỏe một cách thuận tiện.') ?>
              </p>
              <!-- Decorative app preview drawn with CSS boxes. -->
              <div class="build-preview" aria-hidden="true">
                <div class="preview-bar"><span></span><span></span><span></span></div>
                <div class="preview-row preview-row-strong"></div>
                <div class="preview-row"></div>
                <div class="preview-chart">
                  <span style="--h: 40%"></span><span style="--h: 65%"></span><span style="--h: 50%"></span><span style="--h: 85%"></span><span style="--h: 70%"></span><span style="--h: 95%"></span>
                </div>
              </div>
              <dl class="build-meta">
                <div>
                  <dt><?= t1_e('Used by', 'Người dùng') ?></dt>
                  <dd><?= t1_e('Patients', 'Bệnh nhân') ?></dd>
                </div>
                <div>
                  <dt><?= t1_e('Teams', 'Đội ngũ') ?></dt>
                  <dd><?= t1_e('Support · Development · QA', 'Hỗ trợ · Phát triển · Kiểm thử') ?></dd>
                </div>
              </dl>
            </article>

            <!-- Card 02 -->
            <article class="build-card">
              <span class="build-number" aria-hidden="true">02</span>
              <div class="build-icon" aria-hidden="true"><i class="fa-regular fa-calendar-check"></i></div>
              <h3>
                <?= t1_e('Appointment Booking Systems', 'Hệ thống đặt lịch hẹn') ?>
              </h3>
              <p>
                <?= t1_e('We make it easier for patients to book and manage healthcare appointments online.', 'Chúng tôi giúp bệnh nhân dễ dàng đặt và quản lý lịch hẹn chăm sóc sức khỏe trực tuyến.') ?>
              </p>
              <dl class="build-meta">
                <div>
                  <dt><?= t1_e('Used by', 'Người dùng') ?></dt>
                  <dd><?= t1_e('Patients, Clinics', 'Bệnh nhân, phòng khám') ?></dd>
                </div>
                <div>
                  <dt><?= t1_e('Teams', 'Đội ngũ') ?></dt>
                  <dd><?= t1_e('Development · UX/UI Design', 'Phát triển · Thiết kế UX/UI') ?></dd>
                </div>
              </dl>
            </article>

            <!-- Card 03 -->
            <article class="build-card">
              <span class="build-number" aria-hidden="true">03</span>
              <div class="build-icon" aria-hidden="true"><i class="fa-solid fa-book-open"></i></div>
              <h3>
                <?= t1_e('Health Information Websites', 'Trang web thông tin sức khỏe') ?>
              </h3>
              <p>
                <?= t1_e('We provide accessible digital resources to help people find useful health information.', 'Chúng tôi cung cấp các tài nguyên số dễ tiếp cận để mọi người tìm kiếm thông tin sức khỏe hữu ích.') ?>
              </p>
              <dl class="build-meta">
                <div>
                  <dt><?= t1_e('Used by', 'Người dùng') ?></dt>
                  <dd><?= t1_e('General public', 'Công chúng') ?></dd>
                </div>
                <div>
                  <dt><?= t1_e('Teams', 'Đội ngũ') ?></dt>
                  <dd><?= t1_e('Content · Data Analytics', 'Nội dung · Phân tích dữ liệu') ?></dd>
                </div>
              </dl>
            </article>

            <!-- Wide red card: the mission line and a link to the jobs. -->
            <a class="build-card build-card-cta" href="jobs.php">
              <span class="build-cta-text">
                <?= t1_e('Technology designed to improve digital healthcare access.', 'Công nghệ nâng cao khả năng tiếp cận chăm sóc sức khỏe số.') ?>
              </span>
              <span class="build-cta-link">
                <?= t1_e('See the teams that are hiring', 'Xem các đội đang tuyển') ?>
                <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
              </span>
            </a>
          </div>
        </div>
      </section>

      <!-- SECTION 2: WHY WORK AT T1 — dark band; heading on the left, three values on the right.
           Hovering a value slides a red bar across it. -->
      <section class="values" aria-labelledby="values-heading">
        <div class="home-container values-layout">
          <div class="values-intro">
            <p class="section-label">
              <?= t1_e('WHY WORK AT T1', 'VÌ SAO LÀM VIỆC TẠI T1') ?>
            </p>
            <h2 id="values-heading">
              <?= t1_e('Technology with people in mind.', 'Công nghệ lấy con người làm trọng tâm.') ?>
            </h2>
            <p>
              <?= t1_e('At T1 you build simple, accessible and reliable products that connect people with healthcare information and services.', 'Tại T1, bạn tạo ra những sản phẩm đơn giản, dễ tiếp cận và đáng tin cậy, kết nối mọi người với thông tin và dịch vụ chăm sóc sức khỏe.') ?>
            </p>
            <a class="values-link" href="about.php">
              <?= t1_e('How our team works', 'Cách đội ngũ làm việc') ?>
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
          </div>

          <ol class="values-list">
            <li class="value-item">
              <span class="value-number" aria-hidden="true">01</span>
              <div class="value-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></div>
              <div>
                <h3>
                  <?= t1_e('User-focused', 'Lấy người dùng làm trung tâm') ?>
                </h3>
                <p>
                  <?= t1_e('We design with real people and their needs in mind.', 'Chúng tôi thiết kế dựa trên nhu cầu thực tế của người dùng.') ?>
                </p>
              </div>
            </li>
            <li class="value-item">
              <span class="value-number" aria-hidden="true">02</span>
              <div class="value-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>
                  <?= t1_e('Reliable', 'Đáng tin cậy') ?>
                </h3>
                <p>
                  <?= t1_e('We build secure and dependable technology you can trust.', 'Chúng tôi xây dựng công nghệ an toàn và ổn định để bạn có thể tin tưởng.') ?>
                </p>
              </div>
            </li>
            <li class="value-item">
              <span class="value-number" aria-hidden="true">03</span>
              <div class="value-icon" aria-hidden="true"><i class="fa-regular fa-lightbulb"></i></div>
              <div>
                <h3>
                  <?= t1_e('Innovative', 'Đổi mới') ?>
                </h3>
                <p>
                  <?= t1_e('We continuously improve for a healthier tomorrow.', 'Chúng tôi không ngừng cải tiến vì một tương lai khỏe mạnh hơn.') ?>
                </p>
              </div>
            </li>
          </ol>
        </div>
      </section>

      <!-- SECTION 3: careers banner linking visitors to job opportunities. -->

      <section class="careers-banner" aria-labelledby="careers-heading">
        <div class="careers-card">
          <!-- Hero text, introduction, and call-to-action link. -->
          <div class="careers-content">
            <p class="section-label">
              <?= t1_e('CAREERS AT T1', 'CƠ HỘI NGHỀ NGHIỆP TẠI T1') ?>
            </p>

            <h2 id="careers-heading">
              <?= t1_e('We\'re building a healthier future!', 'Chúng tôi đang xây dựng một tương lai khỏe mạnh hơn!') ?>
            </h2>

            <p class="careers-description">
              <?= t1_e('Join T1 Health & Wellness and help create better digital healthcare experiences for everyone.', 'Hãy tham gia T1 Health & Wellness và cùng tạo nên những trải nghiệm chăm sóc sức khỏe số tốt hơn cho mọi người.') ?>
            </p>

            <!-- Career highlights -->
            <div class="careers-stats">
              <div class="career-stat">
                <strong>6</strong>
                <span>
                  <?= t1_e('Open positions', 'Vị trí đang tuyển') ?>
                </span>
              </div>

              <div class="career-stat">
                <strong>4</strong>
                <span>
                  <?= t1_e('Cities', 'Thành phố') ?>
                </span>
              </div>
            </div>

            <a href="jobs.php" class="careers-button">
              <?= t1_e('Explore Careers', 'Khám phá cơ hội nghề nghiệp') ?>
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
          </div>

          <!-- Right image -->
          <div class="careers-image">
            <img src="images/hero_t1.png" alt="T1 team collaborating on digital healthcare solutions" loading="lazy" />
          </div>
        </div>
      </section>

      <!-- SECTION 4: JOB PULSE — the open roles at a glance, drawn with HTML and CSS only (no JavaScript, no images).
           Every number comes from the jobs table (jobs_pulse_summary() in database/jobs_helpers.php):
           add a job, change a salary or a city in the database and this chart, the hero figures and the
           role ticker change on the next page load. The chart is a real <table>, so screen readers and
           visitors with CSS turned off still get every number. -->
      <section class="job-pulse" id="job-pulse" aria-labelledby="pulse-heading" style="--pulse-scale: <?= $pulse['scale'] ?>; --pulse-step: <?= $pulse['step'] ?>">
        <div class="home-container">
          <!-- Section heading with a decorative heartbeat line (CSS draws it in once; turned off for reduced motion). -->
          <div class="pulse-heading">
            <div>
              <p class="section-label">
                <?= t1_e('JOB PULSE', 'NHỊP TUYỂN DỤNG') ?>
              </p>
              <h2 id="pulse-heading">
                <?= t1_e('Where the demand is right now.', 'Những vị trí đang được săn đón.') ?>
              </h2>
              <p class="pulse-lead">
                <?= $h($pulseLead) ?>
              </p>
            </div>
            <svg class="pulse-beat" viewBox="0 0 320 60" aria-hidden="true" focusable="false">
              <polyline points="0,32 70,32 88,32 100,8 114,54 128,20 140,32 210,32 222,32 232,16 244,44 254,32 320,32" />
            </svg>
          </div>

          <div class="pulse-layout">
            <!-- MAIN CHART: one row per role, highest salary ceiling first. Each bar runs from the lowest to the
                 highest monthly salary: --min and --max (inline CSS custom properties) are the salary in USD and
                 styles/index.css turns them into the bar position on the 0 → --pulse-scale axis set on the section. -->
            <div class="pulse-card">
              <table class="pulse-chart">
                <caption>
                  <?= t1_e('Monthly salary range by role (USD)', 'Khoảng lương theo vị trí (USD/tháng)') ?>
                </caption>
                <thead>
                  <tr>
                    <th scope="col">
                      <?= t1_e('Role', 'Vị trí') ?>
                    </th>
                    <th scope="col" class="pulse-axis-head">
                      <span class="visually-hidden">
                        <?= t1_e('Salary range', 'Khoảng lương') ?>
                      </span>
                      <!-- Axis ticks from $0 to the axis end, placed with --at. -->
                      <span class="pulse-axis" aria-hidden="true">
                        <?php foreach ($pulse['ticks'] as $tick): ?>
                        <span style="--at: <?= $tick ?>"><?= $usdShort($tick) ?></span>
                        <?php endforeach; ?>
                      </span>
                    </th>
                    <th scope="col" class="pulse-exp-head">
                      <?= t1_e('Experience', 'Kinh nghiệm') ?>
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($pulse['rows'] as $row):
                      $negotiable = $row['max'] === null;
                      $rowClass = $negotiable ? 'is-negotiable' : ($row['hot'] ? 'is-hot' : ''); ?>
                  <tr<?= $rowClass !== '' ? ' class="' . $rowClass . '"' : '' ?>>
                    <th scope="row">
                      <a href="jobs.php#job-<?= $h($row['reference']) ?>">
                        <?= $h(t1_pick($row['title'])) ?>
                      </a>
                      <span class="pulse-ref"><?= $h($row['reference']) ?></span>
                      <?php if ($row['hot']): ?>
                      <span class="pulse-hot"><i class="fa-solid fa-fire" aria-hidden="true"></i> HOT</span>
                      <?php endif; ?>
                    </th>
                    <td>
                      <?php if ($negotiable): ?>
                      <!-- Negotiable salary: no bar, a dashed full-width track instead, so it is not read as $0. -->
                      <span class="pulse-track"></span>
                      <span class="pulse-value">
                        <?= t1_e('Negotiable', 'Thỏa thuận') ?>
                      </span>
                      <?php else: ?>
                      <span class="pulse-track"><span class="pulse-range" style="--min: <?= $row['min'] ?>; --max: <?= $row['max'] ?>"></span></span>
                      <span class="pulse-value"><?= $usd($row['min']) ?> – <?= $usd($row['max']) ?></span>
                      <?php endif; ?>
                      <!-- Shown when the row is hovered or focused. -->
                      <span class="pulse-tip">
                        <?= $h(t1_pick($row['city'])) ?> · <?= $h(t1_pick($row['category'])) ?>
                      </span>
                    </td>
                    <td class="pulse-exp">
                      <?= $h(t1_pick($row['experience'])) ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <p class="pulse-note">
                <i class="fa-solid fa-fire" aria-hidden="true"></i>
                <?= t1_e('HOT = the two roles with the highest salary ceiling. Figures come live from the jobs database.', 'HOT = hai vị trí có mức lương tối đa cao nhất. Số liệu lấy trực tiếp từ cơ sở dữ liệu việc làm.') ?>
              </p>
            </div>

            <!-- SIDE PANEL: headline figures and roles per city. -->
            <aside class="pulse-side" aria-label="Open roles summary">
              <dl class="pulse-stats">
                <div>
                  <dt>
                    <?= t1_e('Top salary', 'Lương cao nhất') ?>
                  </dt>
                  <?php if ($pulse['salary_high'] !== null): ?>
                  <dd><?= $usd($pulse['salary_high']) ?></dd>
                  <?php else: ?>
                  <dd>
                    <?= t1_e('Negotiable', 'Thỏa thuận') ?>
                  </dd>
                  <?php endif; ?>
                </div>
                <div>
                  <dt>
                    <?= t1_e('Entry level', 'Không cần kinh nghiệm') ?>
                  </dt>
                  <dd>
                    <?= t1_e($pulse['entry'] . ($pulse['entry'] === 1 ? ' role' : ' roles'), $pulse['entry'] . ' vị trí') ?>
                  </dd>
                </div>
              </dl>

              <!-- Roles per city: bar width = roles in the city / the largest count (--count / --count-max). -->
              <h3>
                <?= t1_e('Roles by city', 'Vị trí theo thành phố') ?>
              </h3>
              <ul class="pulse-cities" style="--count-max: <?= $pulse['city_max'] ?>">
                <?php foreach ($pulse['cities'] as $city): ?>
                <li style="--count: <?= $city['count'] ?>">
                  <span class="pulse-city-name">
                    <?= $h(t1_pick($city['name'])) ?>
                  </span>
                  <span class="pulse-city-bar" aria-hidden="true"></span>
                  <span class="pulse-city-count"><?= $city['count'] ?></span>
                </li>
                <?php endforeach; ?>
              </ul>

              <a class="pulse-cta" href="jobs.php">
                <?= t1_e('See every role', 'Xem tất cả vị trí') ?>
                <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
              </a>
              <a class="pulse-cta pulse-cta-light" href="apply.php">
                <?= t1_e('Apply now', 'Ứng tuyển ngay') ?>
              </a>
            </aside>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER: company information, project links, and website standards. -->

    <?php include 'footer.inc'; ?>
