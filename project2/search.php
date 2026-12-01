<?php
/**
 * search.php — Global local fuzzy search across Jobs (MySQL/seed) and Pages (site_index.php).
 *
 * Handles GET ?q=...&scope=all|jobs|pages|people submitted from nav.inc or the on-page search form.
 * Runs completely server-side (zero JS) with bilingual labels via includes/lang.php.
 *
 * Steps:
 *   1. Clean q (text only, max 100 characters) and scope (only all / jobs / pages).
 *   2. Score every job (jobs table, read by jobs_fetch_all()) and every page in includes/site_index.php
 *      with t1_fuzzy_score() from includes/search_engine.php: exact match > part of a word > close spelling.
 *   3. Sort by score, keep the groups the chosen tab asks for, and suggest a close word when nothing matches.
 *
 * Extras (includes/search_extras.php + includes/search_people_results.php):
 *   - Highlighting: the words typed are marked in titles and excerpts, and excerpts start near the match.
 *   - People: team members from the about_members / about_member_tasks tables are searched too
 *     (name, student ID, role, assigned page, tasks) and shown in their own "People" tab.
 * Every value printed in the HTML goes through t1_e() / auth_escape() / t1_search_excerpt() (all escape HTML).
 */
require_once __DIR__ . '/auth/session.php';
require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/search_engine.php';
require_once __DIR__ . '/database/jobs_helpers.php';
require_once __DIR__ . '/database/about_helpers.php';
require_once __DIR__ . '/includes/search_extras.php';

// Prevent stale bfcache/proxy pages when the user switches language or theme cookies.
if (!headers_sent()) {
    header('Vary: Cookie');
    header('Cache-Control: private, no-cache');
}

// Read theme cookie and set page metadata before header.inc starts HTML output.
$isDarkMode = (($_COOKIE['t1_theme'] ?? '') === 'dark');
$pageTitle = t1_text('T1 Health & Wellness - Search', 'T1 Health & Wellness - Tìm kiếm');
$pageDescription = t1_text(
    'Search open healthcare jobs and website pages at T1 Health & Wellness.',
    'Tìm kiếm vị trí tuyển dụng và các trang thông tin tại T1 Health & Wellness.'
);
$bodyClass = $isDarkMode ? 'search-page dark-mode' : 'search-page light-mode';
// Load search.css once it exists; skip safely if stylesheet is not created yet.
$pageStylesheet = is_file(__DIR__ . '/styles/search.css') ? 'search.css' : '';
$bodyId = 'top';
$currentPage = 'search.php';

// --- Validate GET parameters ---
$searchQuery = t1_search_clean_query($_GET['q'] ?? '');

$allowedScopes = ['all', 'jobs', 'pages', 'people'];
$rawScope = $_GET['scope'] ?? 'all';
$searchScope = is_string($rawScope) && in_array(trim($rawScope), $allowedScopes, true)
    ? trim($rawScope)
    : 'all';

$matchedJobs = [];
$matchedPages = [];
$matchedPeople = [];
$visibleJobs = [];
$visiblePages = [];
$visiblePeople = [];
$peopleFirst = false;
$totalResults = 0;
$suggestedTerm = null;

if ($searchQuery !== '') {
    // 1. Score all job listings from MySQL (with automatic PHP seed fallback).
    $allJobs = jobs_fetch_all();
    foreach ($allJobs as $jobRecord) {
        $fieldPairs = [
            [$jobRecord['reference'] ?? '', 12],
            [$jobRecord['title']['en'] ?? '', 10],
            [$jobRecord['title']['vi'] ?? '', 10],
            [$jobRecord['category_heading']['en'] ?? '', 6],
            [$jobRecord['category_heading']['vi'] ?? '', 6],
            [$jobRecord['company']['en'] ?? '', 5],
            [$jobRecord['company']['vi'] ?? '', 5],
            [$jobRecord['location_display']['en'] ?? '', 5],
            [$jobRecord['location_display']['vi'] ?? '', 5],
            [$jobRecord['description']['en'] ?? '', 2],
            [$jobRecord['description']['vi'] ?? '', 2],
        ];
        $relevanceScore = t1_fuzzy_score($searchQuery, $fieldPairs);
        if ($relevanceScore > 0) {
            $matchedJobs[] = [
                'score' => $relevanceScore,
                'job' => $jobRecord,
            ];
        }
    }

    // 2. Score all static site pages from includes/site_index.php.
    $sitePages = require __DIR__ . '/includes/site_index.php';
    foreach ($sitePages as $pageEntry) {
        $fieldPairs = [
            [$pageEntry['title']['en'] ?? '', 10],
            [$pageEntry['title']['vi'] ?? '', 10],
            [$pageEntry['keywords']['en'] ?? '', 6],
            [$pageEntry['keywords']['vi'] ?? '', 6],
            [$pageEntry['description']['en'] ?? '', 3],
            [$pageEntry['description']['vi'] ?? '', 3],
        ];
        $relevanceScore = t1_fuzzy_score($searchQuery, $fieldPairs);
        if ($relevanceScore > 0) {
            $matchedPages[] = [
                'score' => $relevanceScore,
                'page' => $pageEntry,
            ];
        }
    }

    // 3. Score the team members from the About tables (MySQL, or built-in rows if MySQL is down).
    $teamMembers = about_fetch_all(null, 'all');
    $matchedPeople = t1_search_people($searchQuery, $teamMembers);

    // Sort both groups from highest relevance score to lowest.
    usort($matchedJobs, static fn(array $first, array $second): int => $second['score'] <=> $first['score']);
    usort($matchedPages, static fn(array $first, array $second): int => $second['score'] <=> $first['score']);

    $visibleJobs = $searchScope === 'pages' ? [] : $matchedJobs;
    $visiblePages = $searchScope === 'jobs' ? [] : $matchedPages;
    // Jobs/pages tabs hide people; the people tab shows only people.
    $visiblePeople = in_array($searchScope, ['all', 'people'], true) ? $matchedPeople : [];
    if ($searchScope === 'people') {
        $visibleJobs = [];
        $visiblePages = [];
    }
    $totalResults = count($visibleJobs) + count($visiblePages) + count($visiblePeople);

    // Show the People group first when its best score beats the best job and page scores.
    $bestScore = static fn(array $group): int => $group === [] ? 0 : (int) $group[0]['score'];
    $peopleFirst = $bestScore($visiblePeople) > max($bestScore($visibleJobs), $bestScore($visiblePages));

    // Build a small vocabulary from job codes/titles and page titles for "Did you mean...?" when empty.
    if ($totalResults === 0) {
        $suggestionVocabulary = [];
        foreach ($allJobs as $jobRecord) {
            if (!empty($jobRecord['reference'])) {
                $suggestionVocabulary[] = (string) $jobRecord['reference'];
            }
            $suggestionVocabulary[] = t1_pick($jobRecord['title'] ?? []);
        }
        foreach ($sitePages as $pageEntry) {
            $suggestionVocabulary[] = t1_pick($pageEntry['title'] ?? []);
        }
        foreach ($teamMembers as $memberRow) {
            $suggestionVocabulary[] = (string) ($memberRow['full_name'] ?? '');
        }
        $suggestedTerm = t1_search_suggest($searchQuery, array_filter($suggestionVocabulary));
    }
}

// Tabs above the results: label in each language + number of matches.
$scopeTabs = [
    'all' => ['en' => 'All', 'vi' => 'Tất cả', 'count' => count($matchedJobs) + count($matchedPages) + count($matchedPeople)],
    'jobs' => ['en' => 'Jobs', 'vi' => 'Việc làm', 'count' => count($matchedJobs)],
    'pages' => ['en' => 'Pages', 'vi' => 'Trang web', 'count' => count($matchedPages)],
    'people' => ['en' => 'People', 'vi' => 'Thành viên', 'count' => count($matchedPeople)],
];

// Example searches shown when the box is empty.
$quickSuggestions = ['DHS02', 'Developer', 'Designer', 'About', 'Apply', 'Thai Bao'];

include __DIR__ . '/header.inc';
include __DIR__ . '/nav.inc';
?>
<!-- Top: title and search box. Below: tabs (All / Jobs / Pages / People) and the results. Styles in styles/search.css. -->
<main id="main-content" class="search-main">
  <section class="search-hero" aria-labelledby="search-page-heading">
    <div class="container search-container">
      <h1 id="search-page-heading"><?= t1_e('Search T1 Health & Wellness', 'Tìm kiếm tại T1 Health & Wellness') ?></h1>
      <p class="search-subtitle">
        <?= t1_e(
            'Find open roles, job reference codes, website sections or team members in English and Vietnamese.',
            'Tìm vị trí tuyển dụng, mã việc làm, các mục trên website hoặc thành viên nhóm bằng tiếng Anh và tiếng Việt.'
        ) ?>
      </p>

      <!-- On-page search form (submits GET search.php?q=...&scope=...). -->
      <search aria-label="<?= t1_e('Site-wide search form', 'Biểu mẫu tìm kiếm toàn trang') ?>">
        <form class="search-page-form" action="search.php" method="get" novalidate>
          <?php if ($searchScope !== 'all'): ?>
          <input type="hidden" name="scope" value="<?= auth_escape($searchScope) ?>" />
          <?php endif; ?>
          <label class="visually-hidden" for="page-search-input">
            <?= t1_e('Search jobs and pages', 'Tìm kiếm việc làm và trang web') ?>
          </label>
          <input
            type="search"
            id="page-search-input"
            name="q"
            value="<?= auth_escape($searchQuery) ?>"
            maxlength="100"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            enterkeyhint="search"
            placeholder="<?= t1_e('Search by role, code (e.g. DHS02), or page...', 'Tìm theo vị trí, mã (vd: DHS02) hoặc trang...') ?>"
          />
          <button type="submit" class="search-submit-button">
            <?= t1_e('Search', 'Tìm kiếm') ?>
          </button>
        </form>
      </search>

      <!-- Tabs only appear after a search. Each tab is a link that keeps q and changes scope. -->
      <?php if ($searchQuery !== ''): ?>
      <!-- Scope filter tabs preserve the active query while switching between All, Jobs, Pages and People. -->
      <nav class="search-scope-tabs" aria-label="<?= t1_e('Filter search results by category', 'Lọc kết quả theo danh mục') ?>">
        <?php foreach ($scopeTabs as $scopeKey => $tabMeta): ?>
          <?php
          $tabHref = 'search.php?q=' . rawurlencode($searchQuery) . ($scopeKey === 'all' ? '' : '&scope=' . rawurlencode($scopeKey));
          $isActiveTab = ($searchScope === $scopeKey);
          ?>
        <a
          href="<?= auth_escape($tabHref) ?>"
          class="search-scope-tab<?= $isActiveTab ? ' is-active' : '' ?>"
          <?= $isActiveTab ? 'aria-current="page"' : '' ?>
        >
          <?= t1_e($tabMeta['en'], $tabMeta['vi']) ?>
          <span class="search-tab-count">(<?= (int) $tabMeta['count'] ?>)</span>
        </a>
        <?php endforeach; ?>
      </nav>
      <?php endif; ?>
    </div>
  </section>

  <section class="search-results-section" aria-label="<?= t1_e('Search results', 'Kết quả tìm kiếm') ?>">
    <div class="container search-container">
      <!-- Three states: no search yet (examples) / no results (did you mean...) / results (jobs, pages, then people). -->
      <?php if ($searchQuery === ''): ?>
      <!-- Initial landing state when no query has been entered yet. -->
      <div class="search-guide-box">
        <h2><?= t1_e('Try a quick search', 'Thử tìm kiếm nhanh') ?></h2>
        <p>
          <?= t1_e(
              'Enter a job title, reference code, city, or page name above, or pick a popular keyword below:',
              'Nhập tên vị trí, mã việc làm, thành phố hoặc tên trang ở trên, hoặc chọn nhanh một từ khóa bên dưới:'
          ) ?>
        </p>
        <ul class="search-quick-links">
          <?php foreach ($quickSuggestions as $sampleKeyword): ?>
          <li>
            <a href="search.php?q=<?= auth_escape(rawurlencode($sampleKeyword)) ?>">
              <?= auth_escape($sampleKeyword) ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php else: ?>
      <!-- WCAG polite live region announcing result count for screen readers. -->
      <p class="search-status-bar" role="status" aria-live="polite">
        <?= t1_e(
            'Found ' . $totalResults . ' result(s) for "' . $searchQuery . '".',
            'Tìm thấy ' . $totalResults . ' kết quả cho "' . $searchQuery . '".'
        ) ?>
      </p>

        <?php if ($totalResults === 0): ?>
        <div class="search-empty-state">
          <h2><?= t1_e('No matching results found', 'Không tìm thấy kết quả phù hợp') ?></h2>
          <?php if ($suggestedTerm !== null): ?>
          <p class="search-suggestion">
            <?= t1_e('Did you mean:', 'Có phải bạn muốn tìm:') ?>
            <a href="search.php?q=<?= auth_escape(rawurlencode($suggestedTerm)) ?>">
              <?= auth_escape($suggestedTerm) ?>
            </a>?
          </p>
          <?php else: ?>
          <p>
            <?= t1_e(
                'Try another keyword, check your spelling, or browse all open jobs.',
                'Hãy thử từ khóa khác, kiểm tra lại chính tả hoặc xem toàn bộ vị trí đang tuyển.'
            ) ?>
          </p>
          <?php endif; ?>
          <p class="search-fallback-links">
            <a href="jobs.php"><?= t1_e('Browse all jobs', 'Xem tất cả việc làm') ?></a>
            <a href="search.php"><?= t1_e('Clear search', 'Xóa tìm kiếm') ?></a>
          </p>
        </div>
        <?php else: ?>
          <!-- Team members go first when a member is the best match (e.g. searching a name). -->
          <?php if ($peopleFirst) { include __DIR__ . '/includes/search_people_results.php'; } ?>

          <!-- Job results: title, code, location and a short excerpt, linking to the job and the apply form. -->
          <?php if (!empty($visibleJobs)): ?>
          <div class="search-group search-group-jobs">
            <h2><?= t1_e('Job Opportunities', 'Cơ hội việc làm') ?></h2>
            <ul class="search-result-list">
              <?php foreach ($visibleJobs as $jobMatch): ?>
                <?php
                $jobRecord = $jobMatch['job'];
                $jobReference = (string) ($jobRecord['reference'] ?? '');
                $jobTitle = t1_pick($jobRecord['title'] ?? []);
                $jobSalary = t1_pick($jobRecord['salary_display'] ?? []);
                $jobLocation = t1_pick($jobRecord['location_display'] ?? []);
                $jobDescription = t1_pick($jobRecord['description'] ?? []);
                // Highlighted pieces of the card (escaped by t1_search_highlight()).
                $jobRefHtml = t1_search_highlight($jobReference, $searchQuery);
                $jobTitleHtml = t1_search_highlight($jobTitle, $searchQuery);
                $jobLocationHtml = t1_search_highlight($jobLocation, $searchQuery);
                $jobExcerptHtml = t1_search_highlight($jobDescription, $searchQuery, 160);
                // Nothing marked on the card: show the hidden text that matched (other language, company...).
                $jobNote = str_contains($jobRefHtml . $jobTitleHtml . $jobLocationHtml . $jobExcerptHtml, 'search-hit')
                    ? null
                    : t1_search_match_note($searchQuery, [
                        $jobRecord['title']['en'] ?? '', $jobRecord['title']['vi'] ?? '',
                        $jobRecord['category_heading']['en'] ?? '', $jobRecord['category_heading']['vi'] ?? '',
                        $jobRecord['company']['en'] ?? '', $jobRecord['company']['vi'] ?? '',
                        $jobRecord['location_display']['en'] ?? '', $jobRecord['location_display']['vi'] ?? '',
                        $jobRecord['description']['en'] ?? '', $jobRecord['description']['vi'] ?? '',
                    ]);
                ?>
              <li class="search-result-card search-job-card">
                <span class="search-result-badge"><?= $jobRefHtml ?></span>
                <h3>
                  <a href="jobs.php#job-<?= auth_escape(rawurlencode($jobReference)) ?>">
                    <?= $jobTitleHtml ?>
                  </a>
                </h3>
                <p class="search-job-meta">
                  <?= auth_escape($jobSalary) ?> &middot; <?= $jobLocationHtml ?>
                </p>
                <!-- Excerpt starts near the first match; matched words are wrapped in <mark>. -->
                <p class="search-result-excerpt"><?= $jobExcerptHtml ?></p>
                <?php if ($jobNote !== null): ?>
                <p class="search-match-note"><span class="search-match-label"><?= t1_e('Matched:', 'Khớp với:') ?></span> <?= $jobNote ?></p>
                <?php endif; ?>
                <p class="search-result-actions">
                  <a href="jobs.php#job-<?= auth_escape(rawurlencode($jobReference)) ?>">
                    <?= t1_e('View job details', 'Xem chi tiết') ?>
                  </a>
                  <a href="apply.php?job=<?= auth_escape(rawurlencode($jobReference)) ?>#skip-to-application">
                    <?= t1_e('Apply for this job', 'Ứng tuyển ngay') ?>
                  </a>
                </p>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>

          <!-- Page results from includes/site_index.php (About, Apply, sections of the home page...). -->
          <?php if (!empty($visiblePages)): ?>
          <div class="search-group search-group-pages">
            <h2><?= t1_e('Website Pages', 'Trang thông tin') ?></h2>
            <ul class="search-result-list">
              <?php foreach ($visiblePages as $pageMatch): ?>
                <?php
                $pageEntry = $pageMatch['page'];
                $pageEntryUrl = (string) ($pageEntry['url'] ?? 'index.php');
                $pageEntryTitle = t1_pick($pageEntry['title'] ?? []);
                $pageEntryDescription = t1_pick($pageEntry['description'] ?? []);
                $pageTitleHtml = t1_search_highlight($pageEntryTitle, $searchQuery);
                $pageExcerptHtml = t1_search_highlight($pageEntryDescription, $searchQuery, 160);
                // Pages often match on their hidden keywords: show those when nothing on the card is marked.
                $pageNote = str_contains($pageTitleHtml . $pageExcerptHtml, 'search-hit')
                    ? null
                    : t1_search_match_note($searchQuery, [
                        $pageEntry['title']['en'] ?? '', $pageEntry['title']['vi'] ?? '',
                        t1_pick($pageEntry['keywords'] ?? []),
                        $pageEntry['keywords']['en'] ?? '', $pageEntry['keywords']['vi'] ?? '',
                        $pageEntry['description']['en'] ?? '', $pageEntry['description']['vi'] ?? '',
                    ]);
                ?>
              <li class="search-result-card search-page-card">
                <span class="search-result-badge"><?= t1_e('Page', 'Trang') ?></span>
                <h3>
                  <a href="<?= auth_escape($pageEntryUrl) ?>">
                    <?= $pageTitleHtml ?>
                  </a>
                </h3>
                <p class="search-result-excerpt"><?= $pageExcerptHtml ?></p>
                <?php if ($pageNote !== null): ?>
                <p class="search-match-note"><span class="search-match-label"><?= t1_e('Matched:', 'Khớp với:') ?></span> <?= $pageNote ?></p>
                <?php endif; ?>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>

          <?php if (!$peopleFirst) { include __DIR__ . '/includes/search_people_results.php'; } ?>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php include __DIR__ . '/footer.inc'; ?>
