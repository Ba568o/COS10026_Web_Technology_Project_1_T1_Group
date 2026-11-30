<?php
/**
 * about.php — the team page: group information, member contributions, team photo, fun facts.
 *
 * Requirement A7: the member contributions (Project 1 and Project 2) are read from the `about` table
 * (database/about_helpers.php → about_fetch_members()). The other cards are fixed HTML.
 * To change a member's contributions, edit the `about` table (or database/about_seed.php, see the TODO there).
 */
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/database/about_helpers.php';

// Validate phase filter against strict allowlist (zero JavaScript, server-side GET filter).
$rawPhase = $_GET['phase'] ?? 'all';
$activePhase = is_string($rawPhase) && in_array($rawPhase, ['all', 'P1', 'P2'], true) ? $rawPhase : 'all';

// Member contributions (Project 1 and Project 2) come from the 1NF about_members + about_member_tasks tables.
try {
    $pdo = database_connection();
} catch (Throwable $exception) {
    error_log('about.php connection: ' . $exception->getMessage());
    $pdo = null;
}
$members = about_fetch_all($pdo, $activePhase);
$roleClassMap = [
    'thai-bao' => 'role-leader',
    'minh-hoang' => 'role-coordinator',
    'sy-tho' => 'role-developer',
    'anh-vu' => 'role-developer',
    'vu' => 'role-developer',
];

// Values read by header.inc and nav.inc.
$pageTitle = 'About Us - T1 Health & Wellness';
$pageDescription = 'Learn about T1 Health & Wellness – our mission, our team, and the values that drive everything we do.';
$bodyClass = 'about-page';
$pageStylesheet = 'about.css';
$bodyId = 'top';
$currentPage = basename($_SERVER['PHP_SELF']);
include 'header.inc';
include 'nav.inc';
?>
<main id="main-content" tabindex="-1">
      <!-- ===== HERO BANNER ===== -->
      <section class="about-hero" aria-labelledby="about-heading">
        <!-- Decorative ambient glow (same layer as index.php / jobs.php) -->
        <div class="about-hero-bg" aria-hidden="true">
          <div class="about-hero-glow"></div>
        </div>

        <div class="about-hero-layout">
          <!-- Left: pill tag, H1 heading, description, and CTA -->
          <div class="about-hero-content">
            <p class="about-tag">
              <span class="language-en">T1 GROUP &middot; ABOUT US</span>
              <span class="language-vi">NHÓM T1 &middot; VỀ CHÚNG TÔI</span>
            </p>
            <h1 id="about-heading">
              <span class="language-en">
                Great things start
                <br />
                with our team.
              </span>
              <span class="language-vi">
                Những điều tuyệt vời
                <br />
                bắt đầu từ đội ngũ chúng tôi.
              </span>
            </h1>
            <p class="about-hero-text">
              <span class="language-en">
                We are a passionate group of health &amp; wellness professionals united by one goal: helping people live better every day.
              </span>
              <span class="language-vi">
                Chúng tôi là tập thể đầy nhiệt huyết trong lĩnh vực y tế và chăm sóc sức khỏe số, cùng chung một mục tiêu: giúp mọi người
                sống khỏe hơn mỗi ngày.
              </span>
            </p>
            <a class="about-btn" href="#our-team">
              <span>
                <span class="language-en">EXPLORE OUR TEAM</span>
                <span class="language-vi">KHÁM PHÁ ĐỘI NGŨ</span>
              </span>
              <i class="fa-solid fa-arrow-right-long about-btn-arrow" aria-hidden="true"></i>
            </a>
          </div>

          <!-- Right: animated team connection hub -->
          <div class="about-hero-visual">
            <div class="about-hub-orbit about-hub-orbit-outer" aria-hidden="true"></div>
            <div class="about-hub-orbit about-hub-orbit-inner" aria-hidden="true"></div>

            <svg class="about-hub-lines" viewBox="0 0 520 440" aria-hidden="true" focusable="false">
              <defs>
                <linearGradient id="about-line-gradient" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#d92f44" stop-opacity=".7" />
                  <stop offset="1" stop-color="#2f9e8f" stop-opacity=".65" />
                </linearGradient>
              </defs>

              <!-- Dashed connections -->
              <path id="about-path-people" class="about-hub-line" d="M260 220 L125 105" />
              <path id="about-path-growth" class="about-hub-line" d="M260 220 L395 105" />
              <path id="about-path-trust" class="about-hub-line" d="M260 220 L125 335" />
              <path id="about-path-impact" class="about-hub-line" d="M260 220 L395 335" />

              <!-- Moving dots: each dot follows its own dashed connection -->
              <circle class="about-hub-line-dot" r="4">
                <animateMotion dur="3.8s" repeatCount="indefinite" begin="0s" rotate="auto">
                  <mpath href="#about-path-people" />
                </animateMotion>
              </circle>
              <circle class="about-hub-line-dot about-hub-dot-teal" r="4">
                <animateMotion dur="3.8s" repeatCount="indefinite" begin=".95s" rotate="auto">
                  <mpath href="#about-path-growth" />
                </animateMotion>
              </circle>
              <circle class="about-hub-line-dot" r="4">
                <animateMotion dur="3.8s" repeatCount="indefinite" begin="1.9s" rotate="auto">
                  <mpath href="#about-path-trust" />
                </animateMotion>
              </circle>
              <circle class="about-hub-line-dot about-hub-dot-teal" r="4">
                <animateMotion dur="3.8s" repeatCount="indefinite" begin="2.85s" rotate="auto">
                  <mpath href="#about-path-impact" />
                </animateMotion>
              </circle>
            </svg>

            <div class="about-hub-core">
              <span class="about-hub-core-ring" aria-hidden="true"></span>
              <span class="about-hub-core-mark">T1</span>
              <span class="about-hub-core-caption">
                <span class="language-en">ONE SHARED VISION</span>
                <span class="language-vi">CHUNG MỘT TẦM NHÌN</span>
              </span>
            </div>

            <div class="about-hub-node about-hub-node-one">
              <span class="about-hub-node-icon" aria-hidden="true">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <circle cx="12" cy="8" r="3.5" />
                  <path d="M5 20v-1.5a7 7 0 0 1 14 0V20" />
                </svg>
              </span>
              <span class="about-hub-node-label">
                <span class="language-en">People</span>
                <span class="language-vi">Con người</span>
              </span>
            </div>

            <div class="about-hub-node about-hub-node-two">
              <span class="about-hub-node-icon" aria-hidden="true">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M4 19V5m0 14h16" />
                  <path d="m7 15 4-4 3 2 5-6" />
                  <path d="M15 7h4v4" />
                </svg>
              </span>
              <span class="about-hub-node-label">
                <span class="language-en">Growth</span>
                <span class="language-vi">Phát triển</span>
              </span>
            </div>

            <div class="about-hub-node about-hub-node-three">
              <span class="about-hub-node-icon" aria-hidden="true">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M12 3 4.5 6v5.2c0 4.5 3.1 7.8 7.5 9.8 4.4-2 7.5-5.3 7.5-9.8V6L12 3Z" />
                  <path d="m9 12 2 2 4-4" />
                </svg>
              </span>
              <span class="about-hub-node-label">
                <span class="language-en">Trust</span>
                <span class="language-vi">Tin cậy</span>
              </span>
            </div>

            <div class="about-hub-node about-hub-node-four">
              <span class="about-hub-node-icon" aria-hidden="true">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M12 3v18M3 12h18" />
                  <circle cx="12" cy="12" r="8" />
                </svg>
              </span>
              <span class="about-hub-node-label">
                <span class="language-en">Impact</span>
                <span class="language-vi">Tác động</span>
              </span>
            </div>

            <span class="about-hub-spark about-hub-spark-one" aria-hidden="true"></span>
            <span class="about-hub-spark about-hub-spark-two" aria-hidden="true"></span>
            <span class="about-hub-spark about-hub-spark-three" aria-hidden="true"></span>
          </div>
        </div>
      </section>

      <!-- ===== MAIN CONTENT (white area: index sidebar on the left, cards on the right) ===== -->
      <!-- Main area: sticky section menu on the left, four cards on the right. Styles in styles/about.css. -->
      <section class="about-content-section" id="our-team">
        <div class="about-container">
          <div class="about-split-layout">
            <!-- ── LEFT: sticky sidebar navigation ── -->
            <aside class="about-sidebar" aria-label="About page sections">
              <div class="about-sidebar-content">
                <p class="about-eyebrow">
                  <span class="language-en">IN THIS PAGE</span>
                  <span class="language-vi">TRONG TRANG NÀY</span>
                </p>
                <h2>
                  <span class="language-en">
                    About
                    <br />
                    our group.
                  </span>
                  <span class="language-vi">
                    Giới thiệu
                    <br />
                    về nhóm.
                  </span>
                </h2>
                <p class="about-sidebar-desc">
                  <span class="language-en">Get to know T1 &mdash; who we are, what we built, and the people behind it.</span>
                  <span class="language-vi">
                    Khám phá T1 &mdash; chúng tôi là ai, những gì chúng tôi đã tạo dựng và các thành viên phía sau dự án.
                  </span>
                </p>
                <nav class="about-section-nav" aria-label="Jump to section">
                  <ol>
                    <li>
                      <a href="#group-info" aria-label="Section 01: Group Information">
                        <span class="about-step-number" aria-hidden="true">01</span>
                        <span class="about-step-text">
                          <span class="language-en">
                            Group Information
                            <small>Who we are</small>
                          </span>
                          <span class="language-vi">
                            Thông tin nhóm
                            <small>Chúng tôi là ai</small>
                          </span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#contributions" aria-label="Section 02: Member Contributions">
                        <span class="about-step-number" aria-hidden="true">02</span>
                        <span class="about-step-text">
                          <span class="language-en">
                            Member Contributions
                            <small>What each of us built</small>
                          </span>
                          <span class="language-vi">
                            Đóng góp thành viên
                            <small>Phần việc từng cá nhân</small>
                          </span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#our-team-cards" aria-label="Section 03: Our Team">
                        <span class="about-step-number" aria-hidden="true">03</span>
                        <span class="about-step-text">
                          <span class="language-en">
                            Our Team
                            <small>Faces behind T1</small>
                          </span>
                          <span class="language-vi">
                            Đội ngũ của chúng tôi
                            <small>Gương mặt phía sau T1</small>
                          </span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <a href="#fun-facts" aria-label="Section 04: Fun Facts">
                        <span class="about-step-number" aria-hidden="true">04</span>
                        <span class="about-step-text">
                          <span class="language-en">
                            Fun Facts
                            <small>The lighter side of us</small>
                          </span>
                          <span class="language-vi">
                            Thông tin thú vị
                            <small>Những điều thú vị về thành viên</small>
                          </span>
                        </span>
                      </a>
                    </li>
                  </ol>
                </nav>
              </div>
            </aside>

            <!-- ── RIGHT: content cards ── -->
            <div class="about-cards-area">
              <!-- CARD 01: Group Information -->
              <article class="about-card" id="group-info">
                <header class="about-card-header">
                  <span class="about-card-badge" aria-hidden="true">01</span>
                  <h2>
                    <span class="language-en">Group Information</span>
                    <span class="language-vi">Thông tin nhóm</span>
                  </h2>
                </header>

                <div class="about-card-body">
                  <!-- Group name -->
                  <div class="about-info-block">
                    <p class="about-info-label">
                      <svg class="about-info-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" />
                        <line x1="4" y1="22" x2="4" y2="15" />
                      </svg>
                      <span>
                        <span class="language-en">Group Name</span>
                        <span class="language-vi">Tên nhóm</span>
                      </span>
                    </p>
                    <p class="about-info-value">
                      T1 &mdash;
                      <strong>
                        <span class="language-en">Together as One</span>
                        <span class="language-vi">Together as One</span>
                      </strong>
                    </p>
                  </div>

                  <!-- Subject -->
                  <div class="about-info-block">
                    <p class="about-info-label">
                      <svg class="about-info-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                        <path d="M22 10 12 5 2 10l10 5 10-5z" />
                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                      </svg>
                      <span>
                        <span class="language-en">Subject</span>
                        <span class="language-vi">Môn học</span>
                      </span>
                    </p>
                    <p class="about-info-value">
                      <span class="language-en">COS10026 &mdash; Web Technology Project, Project 1</span>
                      <span class="language-vi">COS10026 &mdash; Web Technology Project, Dự án 1</span>
                      <br />
                      <span class="about-uni">
                        <span class="language-en">Swinburne University of Technology</span>
                        <span class="language-vi">Swinburne University of Technology</span>
                      </span>
                    </p>
                  </div>

                  <!-- Schedule using a valid nested list -->
                  <div class="about-info-block">
                    <p class="about-info-label">
                      <svg class="about-info-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                      </svg>
                      <span>
                        <span class="language-en">Class Schedule</span>
                        <span class="language-vi">Lịch học</span>
                      </span>
                    </p>
                    <ul class="about-schedule-list">
                      <li>
                        <strong>
                          <span class="language-en">Lecture</span>
                          <span class="language-vi">Bài giảng</span>
                        </strong>
                        <ul>
                          <li>
                            <span class="language-en">Wednesday &mdash; 9:00&nbsp;AM &ndash; 12:00&nbsp;PM</span>
                            <span class="language-vi">Thứ Tư &mdash; 9:00&nbsp;Sáng &ndash; 12:00&nbsp;Trưa</span>
                          </li>
                        </ul>
                      </li>
                    </ul>
                  </div>

                  <!-- Member list: micro-cards with role badge + student ID -->
                  <div class="about-info-block">
                    <p class="about-info-label">
                      <svg class="about-info-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                      </svg>
                      <span>
                        <span class="language-en">Group Members</span>
                        <span class="language-vi">Thành viên trong nhóm</span>
                      </span>
                    </p>
                    <ul class="about-member-list">
                      <li class="about-member-card">
                        <span class="about-member-avatar" aria-hidden="true">TB</span>
                        <span class="about-member-info">
                          <span class="about-member-name">Thai Bao Nguyen</span>
                          <span class="about-member-role role-leader">
                            <span class="language-en">TEAM LEADER</span>
                            <span class="language-vi">TRƯỞNG NHÓM</span>
                          </span>
                        </span>
                        <span class="member-id">
                          <span class="visually-hidden">
                            <span class="language-en">Student ID:</span>
                            <span class="language-vi">Mã số sinh viên:</span>
                          </span>
                          104848806
                        </span>
                      </li>
                      <li class="about-member-card">
                        <span class="about-member-avatar" aria-hidden="true">MH</span>
                        <span class="about-member-info">
                          <span class="about-member-name">Minh Hoang Bui</span>
                          <span class="about-member-role role-coordinator">
                            <span class="language-en">COORDINATOR</span>
                            <span class="language-vi">ĐIỀU PHỐI VIÊN</span>
                          </span>
                        </span>
                        <span class="member-id">
                          <span class="visually-hidden">
                            <span class="language-en">Student ID:</span>
                            <span class="language-vi">Mã số sinh viên:</span>
                          </span>
                          106208127
                        </span>
                      </li>
                      <li class="about-member-card">
                        <span class="about-member-avatar" aria-hidden="true">ST</span>
                        <span class="about-member-info">
                          <span class="about-member-name">Sy Tho Nguyen</span>
                          <span class="about-member-role role-developer">
                            <span class="language-en">DEVELOPER</span>
                            <span class="language-vi">LẬP TRÌNH VIÊN</span>
                          </span>
                        </span>
                        <span class="member-id">
                          <span class="visually-hidden">
                            <span class="language-en">Student ID:</span>
                            <span class="language-vi">Mã số sinh viên:</span>
                          </span>
                          105705546
                        </span>
                      </li>
                      <li class="about-member-card">
                        <span class="about-member-avatar" aria-hidden="true">AV</span>
                        <span class="about-member-info">
                          <span class="about-member-name">Anh Vu Duong</span>
                          <span class="about-member-role role-developer">
                            <span class="language-en">DEVELOPER</span>
                            <span class="language-vi">LẬP TRÌNH VIÊN</span>
                          </span>
                        </span>
                        <span class="member-id">
                          <span class="visually-hidden">
                            <span class="language-en">Student ID:</span>
                            <span class="language-vi">Mã số sinh viên:</span>
                          </span>
                          106404734
                        </span>
                      </li>
                    </ul>
                  </div>
                </div>
                <!-- /.about-card-body -->
              </article>
              <!-- /#group-info -->

              <!-- CARD 02: Member Contributions — rows come from the `about` table (database/about_helpers.php). -->
              <article class="about-card" id="contributions">
                <header class="about-card-header">
                  <span class="about-card-badge" aria-hidden="true">02</span>
                  <h2>
                    <span class="language-en">Member Contributions</span>
                    <span class="language-vi">Đóng góp của thành viên</span>
                  </h2>
                </header>

                <div class="about-card-body">
                  <!-- Zero-JS server-side phase filter bar -->
                  <nav class="contribution-filter-bar" aria-label="Filter contributions by project phase">
                    <a
                      href="?phase=all#contributions"
                      class="contribution-filter-pill"<?= $activePhase === 'all' ? ' aria-current="page"' : '' ?>
                    >
                      <span class="language-en">All Phases</span>
                      <span class="language-vi">Tất cả giai đoạn</span>
                    </a>
                    <a
                      href="?phase=P1#contributions"
                      class="contribution-filter-pill"<?= $activePhase === 'P1' ? ' aria-current="page"' : '' ?>
                    >
                      <span class="language-en">Project 1 (HTML &amp; CSS)</span>
                      <span class="language-vi">Project 1 (HTML &amp; CSS)</span>
                    </a>
                    <a
                      href="?phase=P2#contributions"
                      class="contribution-filter-pill"<?= $activePhase === 'P2' ? ' aria-current="page"' : '' ?>
                    >
                      <span class="language-en">Project 2 (PHP &amp; MySQL)</span>
                      <span class="language-vi">Project 2 (PHP &amp; MySQL)</span>
                    </a>
                  </nav>

                  <!-- One item per row of the 1NF about_members + about_member_tasks tables. -->
                  <dl class="contributions-list">
                    <?php foreach ($members as $member): ?>
                    <?php
                      $memberKey = (string) ($member['member_key'] ?? '');
                      $roleClass = $roleClassMap[$memberKey] ?? 'role-developer';
                      $isHighlighted = !empty($member['is_highlighted']) || in_array($memberKey, ['anh-vu', 'vu'], true);
                      $phases = [
                          'p1_tasks' => ['Project 1 (Static Web & Accessibility)', 'Project 1 (Web Tĩnh & Khả năng tiếp cận)'],
                          'p2_tasks' => ['Project 2 (PHP & MySQL Integration)', 'Project 2 (Tích hợp PHP & MySQL)'],
                      ];
                    ?>
                    <div class="contribution-item">
                      <dt class="contribution-member">
                        <span class="contribution-name"><?= auth_escape((string) $member['full_name']) ?></span>
                        <span class="member-id">
                          <span class="visually-hidden">
                            <span class="language-en">Student ID:</span>
                            <span class="language-vi">Mã số sinh viên:</span>
                          </span>
                          <?= auth_escape((string) $member['student_id']) ?>
                        </span>
                        <span class="contribution-role <?= auth_escape($roleClass) ?>">
                          <span class="language-en"><?= auth_escape((string) $member['role_en']) ?></span>
                          <span class="language-vi"><?= auth_escape((string) $member['role_vi']) ?></span>
                        </span>
                      </dt>
                      <dd class="contribution-page">
                        <span class="contribution-label">
                          <span class="language-en">Assigned Page</span>
                          <span class="language-vi">Trang được phân công</span>
                        </span>
                        <code class="contribution-file">
                          <span class="language-en"><?= auth_escape((string) $member['assigned_page_en']) ?></span>
                          <span class="language-vi"><?= auth_escape((string) $member['assigned_page_vi']) ?></span>
                        </code>
                      </dd>
                      <?php foreach ($phases as $taskKey => [$phaseEn, $phaseVi]): ?>
                        <?php $phaseTasks = $member[$taskKey] ?? []; ?>
                        <?php if (!empty($phaseTasks)): ?>
                        <dd class="contribution-details">
                          <span class="contribution-label contribution-phase">
                            <span class="language-en"><?= auth_escape($phaseEn) ?></span>
                            <span class="language-vi"><?= auth_escape($phaseVi) ?></span>
                          </span>
                          <ul class="contribution-tasks">
                            <?php foreach ($phaseTasks as $task): ?>
                            <li>
                              <span class="language-en"><?= about_task_html((string) ($task['en'] ?? $task['task_en'] ?? '')) ?></span>
                              <span class="language-vi"><?= about_task_html((string) ($task['vi'] ?? $task['task_vi'] ?? '')) ?></span>
                            </li>
                            <?php endforeach; ?>
                          </ul>
                        </dd>
                        <?php endif; ?>
                      <?php endforeach; ?>
                      <?php if (($member['quote_en'] ?? '') !== '' || ($member['quote_vi'] ?? '') !== ''): ?>
                      <dd class="contribution-quote">
                        <?php if ($isHighlighted): ?>
                        <!-- inline style required by assignment rubric (demonstration of inline CSS) -->
                        <blockquote
                          style="
                            margin: 0;
                            padding: 1.25rem 1.5rem;
                            border-left: 4px solid #e2231a;
                            border-radius: 0 12px 12px 0;
                            background: #fff5f5;
                            box-shadow: inset 0 0 0 1px #fde4e4;
                            font-family: &quot;Lora&quot;, &quot;Merriweather&quot;, &quot;Times New Roman&quot;, Georgia, serif;
                            font-style: italic;
                            line-height: 1.7;
                          "
                        >
                        <?php else: ?>
                        <blockquote>
                        <?php endif; ?>
                          <p lang="vi" class="contribution-quote-vi"><?= auth_escape((string) $member['quote_vi']) ?></p>
                          <p lang="en" class="contribution-quote-en"><?= auth_escape((string) $member['quote_en']) ?></p>
                          <footer class="contribution-quote-attr">&mdash; <?= auth_escape((string) $member['full_name']) ?></footer>
                        </blockquote>
                      </dd>
                      <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                  </dl>
                </div>
                <!-- /.about-card-body -->
              </article>
              <!-- /#contributions -->

              <!-- CARD 03: Our Team -->
              <article class="about-card" id="our-team-cards">
                <header class="about-card-header">
                  <span class="about-card-badge" aria-hidden="true">03</span>
                  <h2>
                    <span class="language-en">Our Team</span>
                    <span class="language-vi">Đội ngũ của chúng tôi</span>
                  </h2>
                </header>

                <div class="about-card-body">
                  <figure class="team-photo-wrapper">
                    <div class="team-photo-frame">
                      <img
                        src="images/t1_team.jpg"
                        alt="Group photo of the four T1 members — Thai Bao Nguyen, Minh Hoang Bui, Sy Tho Nguyen and Anh Vu Duong — standing together and smiling at the camera."
                        loading="lazy"
                        decoding="async"
                      />
                    </div>
                    <figcaption>
                      <strong class="language-en">T1 Team Members</strong>
                      <strong class="language-vi">Các thành viên nhóm T1</strong>
                      <span>
                        <span class="language-en">Working together on COS10026 Web Technology Project &mdash; Project 1.</span>
                        <span class="language-vi">Cùng nhau hợp tác trong môn Web Technology Project COS10026 &mdash; Dự án 1.</span>
                      </span>
                    </figcaption>
                  </figure>
                </div>
                <!-- /.about-card-body -->
              </article>
              <!-- /#our-team-cards -->

              <!-- CARD 04: Fun Facts -->
              <article class="about-card" id="fun-facts">
                <header class="about-card-header">
                  <span class="about-card-badge" aria-hidden="true">04</span>
                  <h2>
                    <span class="language-en">Fun Facts</span>
                    <span class="language-vi">Thông tin thú vị</span>
                  </h2>
                </header>

                <div class="about-card-body">
                  <div class="about-table-container table-responsive">
                    <table class="about-fun-facts-table">
                      <caption>
                        <span class="language-en">Team T1 Member Fun Facts &amp; Preferences</span>
                        <span class="language-vi">Sở thích &amp; Thông tin thú vị về thành viên nhóm T1</span>
                      </caption>
                      <thead>
                        <tr>
                          <th scope="col">
                            <span class="language-en">Member</span>
                            <span class="language-vi">Thành viên</span>
                          </th>
                          <th scope="col">
                            <span class="language-en">Hometown</span>
                            <span class="language-vi">Quê quán</span>
                          </th>
                          <th scope="col">
                            <span class="language-en">Dream Role</span>
                            <span class="language-vi">Vị trí mơ ước</span>
                          </th>
                          <th scope="col">
                            <span class="language-en">Favorite Tech</span>
                            <span class="language-vi">Công nghệ yêu thích</span>
                          </th>
                          <th scope="col">
                            <span class="language-en">Hobbies</span>
                            <span class="language-vi">Sở thích</span>
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th scope="row">Thai Bao Nguyen</th>
                          <td>
                            <span class="language-en">Hai Duong</span>
                            <span class="language-vi">Hải Dương</span>
                          </td>
                          <td>
                            <span class="language-en">Full-stack Lead</span>
                            <span class="language-vi">Trưởng nhóm Full-stack</span>
                          </td>
                          <td>React &amp; Spring Boot</td>
                          <td>
                            <span class="language-en">Gaming &amp; Coding</span>
                            <span class="language-vi">Chơi game &amp; Lập trình</span>
                          </td>
                        </tr>
                        <tr>
                          <th scope="row">Minh Hoang Bui</th>
                          <td>
                            <span class="language-en">Hai Phong</span>
                            <span class="language-vi">Hải Phòng</span>
                          </td>
                          <td>
                            <span class="language-en">AI Engineer</span>
                            <span class="language-vi">Kỹ sư Trí tuệ nhân tạo (AI)</span>
                          </td>
                          <td>Python &amp; React</td>
                          <td>
                            <span class="language-en">Music &amp; Football</span>
                            <span class="language-vi">Âm nhạc &amp; Bóng đá</span>
                          </td>
                        </tr>
                        <tr>
                          <th scope="row">Sy Tho Nguyen</th>
                          <td>
                            <span class="language-en">Nghe An</span>
                            <span class="language-vi">Nghệ An</span>
                          </td>
                          <td>
                            <span class="language-en">Backend Engineer</span>
                            <span class="language-vi">Kỹ sư Backend</span>
                          </td>
                          <td>Java &amp; Node.js</td>
                          <td>
                            <span class="language-en">Chess &amp; LeetCode</span>
                            <span class="language-vi">Cờ vua &amp; Thuật toán (LeetCode)</span>
                          </td>
                        </tr>
                        <tr>
                          <th scope="row">Anh Vu Duong</th>
                          <td>
                            <span class="language-en">Ha Tinh</span>
                            <span class="language-vi">Hà Tĩnh</span>
                          </td>
                          <td>
                            <span class="language-en">UI/UX Developer</span>
                            <span class="language-vi">Lập trình viên UI/UX</span>
                          </td>
                          <td>HTML5/CSS3 &amp; Vite</td>
                          <td>
                            <span class="language-en">Gaming &amp; Football</span>
                            <span class="language-vi">Chơi game &amp; Bóng đá</span>
                          </td>
                        </tr>
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="5">
                            <span class="language-en">T1 Team &mdash; Built with passion and 100% pure HTML5/CSS3.</span>
                            <span class="language-vi">Nhóm T1 &mdash; Được kiến tạo bằng đam mê và 100% HTML5/CSS3 thuần túy.</span>
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                <!-- /.about-card-body -->
              </article>
              <!-- /#fun-facts -->
            </div>
            <!-- /.about-cards-area -->
          </div>
          <!-- /.about-split-layout -->
        </div>
        <!-- /.about-container -->
      </section>
    </main>

    <!-- FOOTER: company information, project links, and website standards. -->

    <?php include 'footer.inc'; ?>
