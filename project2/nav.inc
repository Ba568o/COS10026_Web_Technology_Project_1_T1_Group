<?php
/**
 * nav.inc — the top bar of every page: logo, menu links, display settings (gear), search box, Login button.
 * Included right after header.inc; it closes the <header class="site-header"> that header.inc opened.
 *
 * Uses: $currentPage (from the page) to mark the current link with aria-current="page";
 *       $prefs (from header.inc) to tick the saved display settings;
 *       the session to show "Login", the user's name, or "Applications" for HR.
 */
require_once __DIR__ . '/auth/session.php';
// '' = visitor, 'applicant' = job seeker, 'manager' = HR. Decides which button appears at the right.
$navRole = auth_logged_in() ? (string) ($_SESSION['role'] ?? '') : '';
// Saved display settings from header.inc; the defaults apply if header.inc did not set them.
$prefsNav = (isset($prefs) && is_array($prefs) ? $prefs : []) + ['theme' => 'light', 'lang' => 'en', 'font' => 'normal'];
?>
<nav class="navbar" aria-label="Main navigation">
        <!-- Brand links to the home page. -->
        <a href="index.php" class="brand" aria-label="T1 Health &amp; Wellness - home">
          <img src="images/logo.png" alt="" class="brand-logo" />
          <span class="brand-text">
            <strong>T1</strong>
            <span>HEALTH &amp; WELLNESS</span>
          </span>
        </a>

        <!-- Primary navigation; the brand provides the link to Home. -->
        <ul class="nav-links">
          <li>
            <a href="index.php" <?php echo $currentPage === 'index.php' ? 'aria-current="page"' : ''; ?>>
              <?= t1_e('Home', 'Trang chủ') ?>
            </a>
          </li>
          <li>
            <a href="jobs.php" <?php echo $currentPage === 'jobs.php' ? 'aria-current="page"' : ''; ?>>
              <?= t1_e('Jobs', 'Tuyển dụng') ?>
            </a>
          </li>
          <li>
            <a href="apply.php" <?php echo $currentPage === 'apply.php' ? 'aria-current="page"' : ''; ?>>
              <?= t1_e('Apply', 'Ứng tuyển') ?>
            </a>
          </li>
          <li>
            <a href="about.php" <?php echo $currentPage === 'about.php' ? 'aria-current="page"' : ''; ?>>
              <?= t1_e('About', 'Giới thiệu') ?>
            </a>
          </li>
        </ul>

        <!-- Display settings, site search, and the primary call to action. -->
        <div class="nav-actions">
          <input class="visually-hidden" type="checkbox" id="setting-toggle" />

          <!-- Display settings menu: language, theme, and text size.
               Every option is a submit button: one click posts that single choice to preferences.php,
               which saves it in a cookie and reloads this page. The choice then stays on every page.
               No JavaScript and no "Save" button are needed. -->
          <div id="setting-container">
            <!-- The form sits INSIDE #setting-container: the CSS rule "#setting-toggle:checked + #setting-container"
                 needs the container to stay right after #setting-toggle. display: contents keeps the old layout. -->
            <form class="settings-form" action="preferences.php" method="post">
            <!-- Page to return to after saving (checked again in preferences.php). -->
            <input type="hidden" name="return" value="<?= htmlspecialchars(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''), ENT_QUOTES, 'UTF-8') ?>" />

            <!-- State inputs for the CSS. The stylesheets switch the theme and text size with
                 :has(#dark-toggle:checked) and #font-large:checked, and adjust the menu layout for the longer
                 Vietnamese labels with #language-vi:checked; PHP ticks the saved ones. (The text itself is printed
                 in the chosen language by includes/lang.php.) They have no name (never sent) and are disabled
                 (not clickable); the buttons below are what the visitor uses. -->
            <input class="visually-hidden" type="checkbox" id="dark-toggle" tabindex="-1" aria-hidden="true" disabled <?= $prefsNav['theme'] === 'dark' ? 'checked' : '' ?> />
            <input class="visually-hidden" type="radio" id="language-en" tabindex="-1" aria-hidden="true" disabled <?= $prefsNav['lang'] === 'en' ? 'checked' : '' ?> />
            <input class="visually-hidden" type="radio" id="language-vi" tabindex="-1" aria-hidden="true" disabled <?= $prefsNav['lang'] === 'vi' ? 'checked' : '' ?> />
            <?php foreach (['super-small', 'small', 'normal', 'large', 'super-large'] as $fontKey): ?>
            <input class="visually-hidden" type="radio" id="font-<?= $fontKey ?>" tabindex="-1" aria-hidden="true" disabled <?= $prefsNav['font'] === $fontKey ? 'checked' : '' ?> />
            <?php endforeach; ?>

            <label for="setting-toggle" class="setting-icon">
              <i class="fa-solid fa-gear" aria-hidden="true"></i>
            </label>

            <!-- The panel that opens under the gear. Three groups: language (2-way switch), dark mode (toggle),
                 text size (5 letter buttons, small → large). Every button posts one setting to preferences.php. -->
            <div class="settings-dropdown">
              <div class="settings-head">
                <p class="settings-title">
                  <?= t1_e('Display settings', 'Cài đặt hiển thị') ?>
                </p>
                <p class="settings-sub">
                  <?= t1_e('Saved for every page', 'Áp dụng cho mọi trang') ?>
                </p>
              </div>

              <!-- Language: segmented control. aria-pressed marks the active language. -->
              <fieldset class="settings-group language-options">
                <legend>
                  <?= t1_e('Language', 'Ngôn ngữ') ?>
                </legend>
                <div class="pref-segment">
                  <?php foreach (['en' => ['EN', 'English'], 'vi' => ['VI', 'Tiếng Việt']] as $NavlangKey => [$langCode, $langLabel]): ?>
                  <button type="submit" class="pref-segment-btn" name="language" value="<?= $NavlangKey ?>" aria-pressed="<?= $prefsNav['lang'] === $NavlangKey ? 'true' : 'false' ?>">
                    <span class="pref-code" aria-hidden="true"><?= $langCode ?></span>
                    <?= $langLabel ?>
                  </button>
                  <?php endforeach; ?>
                </div>
              </fieldset>

              <!-- Theme: one row with a sliding switch. The button sends the opposite of the current theme. -->
              <div class="settings-group">
                <button type="submit" class="pref-theme" name="theme" value="<?= $prefsNav['theme'] === 'dark' ? 'light' : 'dark' ?>" aria-pressed="<?= $prefsNav['theme'] === 'dark' ? 'true' : 'false' ?>">
                  <span class="pref-theme-icon" aria-hidden="true">
                    <i class="fa-solid <?= $prefsNav['theme'] === 'dark' ? 'fa-moon' : 'fa-sun' ?>"></i>
                  </span>
                  <span class="pref-theme-text">
                    <?= t1_e('Dark mode', 'Chế độ tối') ?>
                    <small>
                      <?= $prefsNav['theme'] === 'dark' ? t1_e('On', 'Đang bật') : t1_e('Off', 'Đang tắt') ?>
                    </small>
                  </span>
                  <span class="pref-switch" aria-hidden="true"><span class="pref-switch-knob"></span></span>
                </button>
              </div>

              <!-- Text size: five "A" buttons growing in size; the visually hidden text names each size for screen readers. -->
              <fieldset class="settings-group font-size-options">
                <legend>
                  <?= t1_e('Text size', 'Cỡ chữ') ?>
                </legend>
                <?php $fontNames = ['super-small' => ['Super small', 'Rất nhỏ'], 'small' => ['Small', 'Nhỏ'], 'normal' => ['Normal', 'Bình thường'], 'large' => ['Large', 'Lớn'], 'super-large' => ['Super large', 'Rất lớn']]; // [English, Vietnamese] ?>
                <div class="pref-sizes">
                  <?php foreach ($fontNames as $fontKey => $fontLabel): ?>
                  <button type="submit" class="pref-size pref-size-<?= $fontKey ?>" name="font_size" value="<?= $fontKey ?>" aria-pressed="<?= $prefsNav['font'] === $fontKey ? 'true' : 'false' ?>" title="<?= $fontLabel[0] ?>">
                    <span aria-hidden="true">A</span>
                    <span class="visually-hidden">
                      <?= t1_text($fontLabel[0], $fontLabel[1]) ?>
                    </span>
                  </button>
                  <?php endforeach; ?>
                </div>
                <!-- Name of the current size under the buttons. -->
                <p class="pref-size-current">
                  <?= t1_text($fontNames[$prefsNav['font']][0], $fontNames[$prefsNav['font']][1]) ?>
                </p>
              </fieldset>
            </div>
            </form>
          </div>

          <!-- Site search: GET search.php?q=..., which searches the jobs table and the site pages.
               Labels and placeholder come from lang.php in the active language.
               No "required": every check is done on the server in search.php. -->
          <form class="nav-search" action="search.php" method="get" role="search" novalidate>
            <label class="visually-hidden" for="site-search"><?= t1_e('Search jobs', 'Tìm kiếm việc làm') ?></label>
            <button type="submit" class="nav-search-submit" aria-label="<?= t1_e('Submit search', 'Gửi tìm kiếm') ?>">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
            <input type="search" id="site-search" name="q" placeholder="<?= t1_e('SEARCH', 'TÌM KIẾM') ?>" maxlength="100" />
          </form>

          <!-- Right-most button: HR → link to manage.php; job seeker → their username; visitor → Login. -->
          <?php if ($navRole === 'manager'): ?>
          <a class="btn-pill" href="manage.php"><?= t1_e('Applications', 'Hồ sơ') ?></a>
          <?php elseif ($navRole !== ''): ?>
          <a class="btn-pill nav-user" href="login.php"><?= auth_escape((string) $_SESSION['username']) ?></a>
          <?php else: ?>
          <a class="btn-pill" href="login.php"><?= t1_e('Login', 'Đăng nhập') ?></a>
          <?php endif; ?>
        </div>
      </nav>
</header>
