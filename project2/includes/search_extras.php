<?php
/**
 * search_extras.php — Extra features for search.php, added on top of includes/search_engine.php.
 *
 *   1. t1_search_highlight()  Wraps every word that made a result match in <mark class="search-hit">:
 *                             exact words (ignoring case and Vietnamese accents, so "dieu duong"
 *                             marks "Điều dưỡng") and words that only matched through a small typo,
 *                             using the same rules as t1_fuzzy_score() ("nurze" marks "Nurse").
 *                             Excerpts are cut around the first match instead of the start of the text.
 *      t1_search_match_note() shows the matched text when it is not on the card (other language,
 *                             company, page keywords), so every result shows why it was found.
 *   2. t1_search_people()     Searches the team members stored in the about_members and
 *                             about_member_tasks tables (read with about_fetch_all()), so typing
 *                             a name, student ID, role or task finds the person.
 *
 * Security: the highlighter escapes every character with htmlspecialchars() itself and only
 * adds its own <mark> tags, so its output is safe to print without escaping it again.
 */
require_once __DIR__ . '/search_engine.php';

/**
 * Fold one character to the ASCII letter used for matching (lowercase, accents removed).
 * Returns ' ' for anything that is not a letter or digit, so every character maps to exactly
 * one character and positions in the folded text line up with the original text.
 */
function t1_search_fold_char(string $char): string
{
    $folded = t1_search_normalize($char);
    return (strlen($folded) === 1) ? $folded : ' ';
}

/**
 * Return the query words used for highlighting: normalized, at least 2 letters, longest first
 * (so "developer" is marked before "dev" and the longer match wins).
 */
function t1_search_hit_terms(string $query): array
{
    $terms = array_filter(
        explode(' ', t1_search_normalize($query)),
        static fn(string $term): bool => strlen($term) >= 2
    );
    $terms = array_values(array_unique($terms));
    usort($terms, static fn(string $a, string $b): int => strlen($b) <=> strlen($a));
    return $terms;
}

/**
 * Escape $text and wrap every match of the query words in <mark class="search-hit">.
 *
 * $maxLength = 0 keeps the whole text (used for titles). A positive $maxLength returns an
 * excerpt of about that many characters, starting a little before the first match and
 * adding "…" where text was cut.
 *
 * Both exact matches and typo matches are marked, so every result shows why it was found.
 * $insideWords = true also marks short words (2-3 letters) inside longer words, like the
 * search itself does; it is only used as a last resort by t1_search_match_note().
 */
function t1_search_highlight(string $text, string $query, int $maxLength = 0, bool $insideWords = false): string
{
    $collapsed = trim((string) preg_replace('/\s+/u', ' ', $text));
    if ($collapsed === '') {
        return '';
    }

    // Split into characters (not bytes) so Vietnamese letters stay whole.
    $chars = preg_split('//u', $collapsed, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $count = count($chars);

    // Folded copy: one ASCII byte per original character, so byte offset == character index.
    $folded = implode('', array_map('t1_search_fold_char', $chars));

    // Mark every character that belongs to a match.
    $isHit = array_fill(0, $count, false);
    $firstHit = null;
    foreach (t1_search_hit_terms($query) as $term) {
        $offset = 0;
        while (($pos = strpos($folded, $term, $offset)) !== false) {
            // Short words (2-3 letters) only count at the start of a word, so "ho" marks
            // "Hồ" but not the middle of "phố"; longer words may match inside a word.
            $atWordStart = ($pos === 0 || $folded[$pos - 1] === ' ');
            if (!$atWordStart && strlen($term) < 4 && !$insideWords) {
                $offset = $pos + 1;
                continue;
            }
            for ($i = $pos, $end = $pos + strlen($term); $i < $end; $i++) {
                $isHit[$i] = true;
            }
            $firstHit = ($firstHit === null) ? $pos : min($firstHit, $pos);
            $offset = $pos + 1;
        }
    }

    // Typo matches: mark whole words that are close to a query word, with the same limits as
    // t1_fuzzy_score() (query word of 3+ letters; 1 letter different, or 2 for words of 6+ letters).
    $terms = t1_search_hit_terms($query);
    if ($terms !== [] && preg_match_all('/[a-z0-9]{2,}/', $folded, $words, PREG_OFFSET_CAPTURE)) {
        foreach ($words[0] as [$word, $pos]) {
            if ($isHit[$pos] || strlen($word) > 255) {
                continue; // already marked as an exact match
            }
            foreach ($terms as $term) {
                $termLength = strlen($term);
                if ($termLength < 3 || $termLength > 255) {
                    continue;
                }
                $distance = levenshtein($term, $word);
                if ($distance > 0 && $distance <= ($termLength >= 6 ? 2 : 1)) {
                    for ($i = $pos, $end = $pos + strlen($word); $i < $end; $i++) {
                        $isHit[$i] = true;
                    }
                    $firstHit = ($firstHit === null) ? $pos : min($firstHit, $pos);
                    break;
                }
            }
        }
    }

    // Choose the window to show.
    $start = 0;
    $stop = $count;
    if ($maxLength > 0 && $count > $maxLength) {
        if ($firstHit !== null && $firstHit > 40) {
            // Start about 40 characters before the match, moved forward to the next word.
            $start = $firstHit - 40;
            while ($start < $firstHit && $chars[$start - 1] !== ' ') {
                $start++;
            }
        }
        $stop = min($count, $start + $maxLength);
        // Do not cut a word in half at the end.
        while ($stop < $count && $stop > $start + 20 && $chars[$stop] !== ' ') {
            $stop--;
        }
    }

    // Build the HTML: escape each character, open/close <mark> where a match starts/ends.
    $html = ($start > 0) ? '…' : '';
    $open = false;
    for ($i = $start; $i < $stop; $i++) {
        if ($isHit[$i] && !$open) {
            $html .= '<mark class="search-hit">';
            $open = true;
        } elseif (!$isHit[$i] && $open) {
            $html .= '</mark>';
            $open = false;
        }
        $html .= htmlspecialchars($chars[$i], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    if ($open) {
        $html .= '</mark>';
    }
    if ($stop < $count) {
        $html = rtrim($html) . '…';
    }
    return $html;
}

/**
 * Find why a result matched when nothing on its card is highlighted.
 *
 * The search also looks at text the card does not show (the other language, the company,
 * a page's keywords...). Pass those texts in order of importance; the first one that contains
 * a match is returned as a short highlighted excerpt, or null when none of them does.
 */
function t1_search_match_note(string $query, array $texts): ?string
{
    // First pass: normal highlighting. Second pass: also short words inside longer words.
    foreach ([false, true] as $insideWords) {
        foreach ($texts as $text) {
            $html = t1_search_highlight((string) $text, $query, 110, $insideWords);
            if (str_contains($html, 'search-hit')) {
                return $html;
            }
        }
    }
    return null;
}

/**
 * Score every team member against the query and return the matches, best first.
 *
 * Each result: ['score' => int, 'member' => array, 'task' => string|null]
 * - Name, student ID, role and assigned page use the shared t1_fuzzy_score() (typos allowed).
 * - Task text only counts when it contains the query words exactly, so long task lists do
 *   not match by accident; the best matching task is returned to show as the excerpt.
 *
 * $members comes from about_fetch_all() (MySQL, or the built-in rows if MySQL is down).
 */
function t1_search_people(string $query, array $members): array
{
    $terms = t1_search_hit_terms($query);
    $results = [];

    foreach ($members as $member) {
        $score = t1_fuzzy_score($query, [
            [(string) ($member['full_name'] ?? ''), 12],
            [(string) ($member['student_id'] ?? ''), 12],
            [(string) ($member['role_en'] ?? ''), 5],
            [(string) ($member['role_vi'] ?? ''), 5],
            [(string) ($member['assigned_page_en'] ?? ''), 4],
            [(string) ($member['assigned_page_vi'] ?? ''), 4],
        ]);

        // Look through the member's tasks (both projects) in the active language.
        $bestTask = null;
        $bestTaskHits = 0;
        if ($terms !== []) {
            $tasks = array_merge($member['p2_tasks'] ?? [], $member['p1_tasks'] ?? []);
            foreach ($tasks as $task) {
                $taskText = t1_text((string) ($task['en'] ?? ''), (string) ($task['vi'] ?? ''));
                $foldedTask = t1_search_normalize($taskText);
                $hits = 0;
                foreach ($terms as $term) {
                    if (strpos($foldedTask, $term) !== false) {
                        $hits++;
                    }
                }
                if ($hits > $bestTaskHits) {
                    $bestTaskHits = $hits;
                    $bestTask = $taskText;
                }
            }
        }
        $score += $bestTaskHits * 2;

        if ($score > 0) {
            $results[] = ['score' => $score, 'member' => $member, 'task' => $bestTask];
        }
    }

    usort($results, static fn(array $a, array $b): int => $b['score'] <=> $a['score']);
    return $results;
}

/* Two-letter initials for the avatar circle, e.g. "Thai Bao Nguyen" -> "TB". */
function t1_search_initials(string $fullName): string
{
    $words = preg_split('/\s+/u', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = '';
    foreach (array_slice($words, 0, 2) as $word) {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return $initials;
}
