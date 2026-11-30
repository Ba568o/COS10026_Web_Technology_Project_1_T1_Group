<?php
/**
 * header.inc — start of every page: <!doctype>, <head> (title, description, CSS, icons) and the opening <header>.
 * Requirement A1: shared HTML lives in .inc files (header.inc, nav.inc, footer.inc) and every page includes them.
 *
 * The page sets these variables BEFORE including this file:
 *   $pageTitle        text of <title>
 *   $pageDescription  <meta name="description"> (optional)
 *   $pageStylesheet   page CSS file inside styles/, e.g. 'jobs.css' (optional; styles/style.css is always loaded)
 *   $bodyClass        class on <body>, e.g. 'jobs-page' (page CSS rules start with it)
 *   $bodyId           id on <body>; the footer's "back to top" link points at it (default 'top')
 *   $currentPage      file name used by nav.inc to mark the current menu item
 * Order on every page:  header.inc → nav.inc → <main> ... </main> → footer.inc
 * Note: the <header class="site-header"> opened at the end of this file is closed at the end of nav.inc.
 */
require_once __DIR__ . '/auth/session.php';
require_once __DIR__ . '/includes/lang.php';
auth_start();   // the session is needed by nav.inc (Login / username button) and by most pages

// The Vary header tells caches that the page may change based on the cookie values.
if (!headers_sent()) {
    header('Vary: Cookie');
}

// Display settings saved by preferences.php (gear menu in nav.inc).
// Each cookie is checked against its allowed values; a missing or changed cookie uses the default.
// nav.inc reads $prefs to print "checked" on the saved options (theme and text size are done in CSS);
// the language is read by includes/lang.php, which every page uses to print its text.
$prefs = [
    'theme' => ($_COOKIE['t1_theme'] ?? '') === 'dark' ? 'dark' : 'light',
    'lang' => t1_lang(),
    'font' => in_array($_COOKIE['t1_font'] ?? '', ['super-small', 'small', 'normal', 'large', 'super-large'], true)
        ? $_COOKIE['t1_font'] : 'normal',
];
?>
<!doctype html>
<html lang="<?= $prefs['lang'] ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="google-site-verification" content="KamfaQ0k0vBLnnJTvuiAl6BYDqPvM8UuqhwmHeVXWhk" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php if (!empty($pageDescription)): ?>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>" />
    <?php endif; ?>
    <title><?= htmlspecialchars($pageTitle ?? 'T1 Health &amp; Wellness', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" href="images/logo.png" type="image/png" />

    <!-- Shared site styles (styles/style.css is the file name the assignment folder structure asks for) -->
    <link rel="stylesheet" href="styles/style.css" />
    <?php if (!empty($pageStylesheet)): ?>
    <link rel="stylesheet" href="styles/<?= htmlspecialchars($pageStylesheet, ENT_QUOTES, 'UTF-8') ?>" />
    <?php endif; ?>

    <!-- Font Awesome icons (loaded from a CDN; only the icons need internet, the site itself does not) -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
      integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <?php /* Optional extra tags in <head> that a page can add (trusted HTML written by the team, never user input). */ ?>
    <?= $pageHeadExtra ?? '' ?>
  </head>
  <body id="<?= htmlspecialchars($bodyId ?? 'top', ENT_QUOTES, 'UTF-8') ?>" class="<?= htmlspecialchars($bodyClass ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <!-- Hidden until focused with Tab: lets keyboard users jump past the menu. -->
    <a class="skip-link" href="#main-content"><?= t1_e('Skip to main content', 'Chuyển đến nội dung chính') ?></a>
    <header class="site-header">
