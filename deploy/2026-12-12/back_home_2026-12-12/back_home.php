<?php
// Footer pages (featured_courses, teachers, certificates_catalog, join_teacher, about, faq, privacy, terms):
// the «رجوع» button goes straight to the front page instead of walking back through every footer page opened.
// Patches the existing MISHKAT BACK-BUTTON block in additionalhtmlfooter in place (the note line and the rest stay).
//   php back_home.php            -> save old value (first run only) + apply (safe to re-run)
//   php back_home.php rollback   -> exact reverse of the two replacements
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$oldfile = __DIR__ . '/back_home_old_value.json';

// 1. goParent(): the front page may sit in history as "/" or "/index.php" - treat both as the same page.
$a_old = 'if (u.origin === t.origin && u.pathname === t.pathname && u.searchParams.get("id") === t.searchParams.get("id")) {';
$a_new = 'if (u.origin === t.origin && u.pathname.replace(/\/index\.php$/, "/") === t.pathname.replace(/\/index\.php$/, "/") && u.searchParams.get("id") === t.searchParams.get("id")) {';
// 2. click handler: footer pages -> front page (jump back to it if it is earlier in this tab, otherwise replace).
$b_old = '        var ref = document.referrer || "";';
$b_new = '        // Footer pages (2026-12-12): straight to the front page, not back through each footer page opened.' . "\n"
    . '        var footerPages = ["/featured_courses.php", "/teachers.php", "/certificates_catalog.php", "/join_teacher.php",' . "\n"
    . '            "/about.php", "/faq.php", "/privacy.php", "/terms.php"];' . "\n"
    . '        if (footerPages.indexOf(location.pathname) !== -1) { goParent(home + "/"); return; }' . "\n"
    . $b_old;

$html = (string)$CFG->additionalhtmlfooter;

if (($argv[1] ?? '') === 'rollback') {
    $html = str_replace([$a_new, $b_new], [$a_old, $b_old], $html);
    set_config('additionalhtmlfooter', $html);
    purge_all_caches();
    exit("Footer back-to-home rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $html],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}
if (strpos($html, $b_new) !== false) {
    exit("Already applied.\n");
}
if (substr_count($html, $a_old) !== 1 || substr_count($html, $b_old) !== 1) {
    exit("Back-button block not found as expected - nothing changed.\n");
}
$html = str_replace([$a_old, $b_old], [$a_new, $b_new], $html);
set_config('additionalhtmlfooter', $html);
purge_all_caches();
echo "Footer back-to-home applied.\n";
