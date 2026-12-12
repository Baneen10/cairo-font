<?php
// Hide «خطط التعلم» (Learning plans) links everywhere; competencies (الكفاءات) stay on and work as before.
// A marked block appended to the Academi theme Custom CSS (theme_academi/customcss); core and theme files untouched.
//   php hide_lp.php            -> save old value (first run only) + apply (safe to re-run)
//   php hide_lp.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const S = '/* MISHKAT HIDE-LEARNING-PLANS START */';
const E = '/* MISHKAT HIDE-LEARNING-PLANS END */';
$oldfile = __DIR__ . '/hide_lp_old_value.json';

$css = (string)get_config('theme_academi', 'customcss');
$css = preg_replace('/\n?' . preg_quote(S, '/') . '.*?' . preg_quote(E, '/') . '\n?/s', '', $css);

if (($argv[1] ?? '') === 'rollback') {
    set_config('customcss', $css, 'theme_academi');
    theme_reset_all_caches();
    exit("Learning plans links shown again.\n");
}
if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'),
        'customcss' => (string)get_config('theme_academi', 'customcss')],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}
$block = S . "\n"
    . '/* «خطط التعلم» hidden (2026-12-12); الكفاءات stay. Script: hide_learningplans_2026-12-12/hide_lp.php */' . "\n"
    . 'li:has(> span > a[href*="/admin/tool/lp/plans.php"]), li:has(> a[href*="/admin/tool/lp/plans.php"]),' . "\n"
    . 'a[href*="/admin/tool/lp/plans.php"],' . "\n"
    . '#page-admin-tool-lp-coursecompetencies [data-region="learningplans"] { display: none !important; }' . "\n"
    . E;
set_config('customcss', rtrim($css) . "\n" . $block . "\n", 'theme_academi');
theme_reset_all_caches();
echo "Learning plans links hidden.\n";
