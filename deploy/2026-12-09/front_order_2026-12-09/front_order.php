<?php
// Front page: «ما تقدّمه مِشكاة الأسباط» hidden, «هويتنا الأكاديمية» moved above «ابدأ رحلة التعلّم».
// Order after the change: banner, هويتنا الأكاديمية, ابدأ رحلة التعلّم, footer.
//  1. HIDE: Academi setting «Site features» status (theme_academi/sitefblockstatus) 1 -> 0. Its titles, texts and
//     links stay saved; the feature pages still open (they are linked from the footer).
//  2. ORDER: a marked block in Academi Custom CSS (display only, theme files untouched): the front page main column
//     becomes a flex column and the marketing spot («هويتنا الأكاديمية») gets a smaller order than the promoted courses.
//   php front_order.php            -> save old values (first run only) + apply (safe to re-run)
//   php front_order.php rollback   -> old values back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '/* MISHKAT FRONT-ORDER START */';
const B_END = '/* MISHKAT FRONT-ORDER END */';
$oldfile = __DIR__ . '/front_order_old_values.json';

function strip_block(string $css): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $css);
}

$css = (string)get_config('theme_academi', 'customcss');

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('sitefblockstatus', $old['theme_academi/sitefblockstatus'], 'theme_academi');
    set_config('customcss', strip_block($css), 'theme_academi');
    theme_reset_all_caches();
    exit("Front page order rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'),
        'theme_academi/sitefblockstatus' => get_config('theme_academi', 'sitefblockstatus'),
        'theme_academi/customcss' => $css], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Hide «ما تقدّمه مِشكاة الأسباط».
set_config('sitefblockstatus', 0, 'theme_academi');
echo "site features hidden\n";

// 2. «هويتنا الأكاديمية» above «ابدأ رحلة التعلّم» (same selector prefix everywhere so the orders apply).
$p = '#page-site-index #region-main > div:has(> #marketingspot)';
$block = B_START . "\n"
    . "/* الصفحة الرئيسية: «هويتنا الأكاديمية» فوق «ابدأ رحلة التعلّم» (ترتيب العرض فقط) - 2026-12-09 */\n"
    . "$p { display: flex; flex-direction: column; }\n"
    . "$p > * { order: 3; }\n"
    . "$p > #maincontent, $p > .course-content { order: 0; }\n"
    . "$p > #marketingspot { order: 1; }\n"
    . "$p > #promoted-courses { order: 2; }\n"
    . B_END;
set_config('customcss', rtrim(strip_block($css)) . "\n\n" . $block . "\n", 'theme_academi');
theme_reset_all_caches();
echo "Front page order applied.\n";
