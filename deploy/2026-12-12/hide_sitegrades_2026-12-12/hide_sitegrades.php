<?php
// Profile page, «التقارير» card: hide the «التقديرات» link that points at the front page (course id=1, always empty).
// «نظرة عامة على التقديرات» and «جلسات المستعرض» stay. Grades inside real courses are not touched.
// A marked block appended to the Academi theme Custom CSS (theme_academi/customcss); core and theme files untouched.
//   php hide_sitegrades.php            -> save old value (first run only) + apply (safe to re-run)
//   php hide_sitegrades.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const S = '/* MISHKAT HIDE-SITE-GRADES START */';
const E = '/* MISHKAT HIDE-SITE-GRADES END */';
$oldfile = __DIR__ . '/hide_sitegrades_old_value.json';

$css = (string)get_config('theme_academi', 'customcss');
$css = preg_replace('/\n?' . preg_quote(S, '/') . '.*?' . preg_quote(E, '/') . '\n?/s', '', $css);

if (($argv[1] ?? '') === 'rollback') {
    set_config('customcss', $css, 'theme_academi');
    theme_reset_all_caches();
    exit("Front-page grades link shown again.\n");
}
if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'),
        'customcss' => (string)get_config('theme_academi', 'customcss')],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}
$a = 'a[href*="/course/user.php"][href*="mode=grade"][href*="id=1&"]:not([href*="userid=1&"])';
$block = S . "\n"
    . '/* Profile «التقديرات» link to the front page (id=1) hidden (2026-12-12). Script: hide_sitegrades_2026-12-12 */' . "\n"
    . '#page-user-profile li:has(> span > ' . $a . '), #page-user-profile li:has(> ' . $a . '),' . "\n"
    . '#page-user-profile ' . $a . ' { display: none !important; }' . "\n"
    . E;
set_config('customcss', rtrim($css) . "\n" . $block . "\n", 'theme_academi');
theme_reset_all_caches();
echo "Front-page grades link hidden.\n";
