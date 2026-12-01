<?php
/**
 * search_people_results.php — "Team Members" group on search.php.
 *
 * Included by search.php, either before the job results (when a member is the best match)
 * or after the page results. Uses $visiblePeople and $searchQuery from search.php.
 * Data comes from the about_members / about_member_tasks tables via t1_search_people();
 * all text is printed through t1_search_highlight() or auth_escape(), which escape HTML.
 */
?>
<?php if (!empty($visiblePeople)): ?>
<div class="search-group search-group-people">
  <h2><?= t1_e('Team Members', 'Thành viên nhóm') ?></h2>
  <ul class="search-result-list">
    <?php foreach ($visiblePeople as $personMatch): ?>
      <?php
      $person = $personMatch['member'];
      $personName = (string) ($person['full_name'] ?? '');
      $personRole = t1_text((string) ($person['role_en'] ?? ''), (string) ($person['role_vi'] ?? ''));
      $personPage = t1_text((string) ($person['assigned_page_en'] ?? ''), (string) ($person['assigned_page_vi'] ?? ''));
      // Show the task that matched; otherwise show the page the member was assigned.
      $personExcerpt = $personMatch['task'] !== null
          ? str_replace('`', '', $personMatch['task'])
          : t1_text('Assigned page: ', 'Trang phụ trách: ') . $personPage;
      $personNameHtml = t1_search_highlight($personName, $searchQuery);
      $personIdHtml = t1_search_highlight((string) ($person['student_id'] ?? ''), $searchQuery);
      $personRoleHtml = t1_search_highlight($personRole, $searchQuery);
      $personExcerptHtml = t1_search_highlight($personExcerpt, $searchQuery, 160);
      // Matched in the other language (role, page or a task): show that text instead.
      $personNote = null;
      if (!str_contains($personNameHtml . $personIdHtml . $personRoleHtml . $personExcerptHtml, 'search-hit')) {
          $personTexts = [
              $person['role_en'] ?? '', $person['role_vi'] ?? '',
              $person['assigned_page_en'] ?? '', $person['assigned_page_vi'] ?? '',
          ];
          foreach (array_merge($person['p2_tasks'] ?? [], $person['p1_tasks'] ?? []) as $taskRow) {
              $personTexts[] = str_replace('`', '', (string) ($taskRow['en'] ?? ''));
              $personTexts[] = str_replace('`', '', (string) ($taskRow['vi'] ?? ''));
          }
          $personNote = t1_search_match_note($searchQuery, $personTexts);
      }
      ?>
    <li class="search-result-card search-person-card">
      <span class="search-result-badge"><?= t1_e('Member', 'Thành viên') ?></span>
      <div class="search-person-head">
        <span class="search-person-avatar" aria-hidden="true"><?= auth_escape(t1_search_initials($personName)) ?></span>
        <div>
          <h3>
            <a href="about.php#contributions">
              <?= $personNameHtml ?>
            </a>
          </h3>
          <p class="search-person-meta">
            <?= $personIdHtml ?>
            &middot; <?= $personRoleHtml ?>
          </p>
        </div>
      </div>
      <p class="search-result-excerpt"><?= $personExcerptHtml ?></p>
      <?php if ($personNote !== null): ?>
      <p class="search-match-note"><span class="search-match-label"><?= t1_e('Matched:', 'Khớp với:') ?></span> <?= $personNote ?></p>
      <?php endif; ?>
    </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>
