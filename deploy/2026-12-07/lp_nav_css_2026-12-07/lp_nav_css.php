<?php
// Course competencies pages (/admin/tool/lp/... inside a course): the course menu (المقرر / المشاركون / التقديرات /
// الكفاءات) jumped to the centre. Moodle core limits that menu to 830px centred on tool_lp pages, and its rule beats
// the Academi rule that keeps it full width on other course pages. One marked line in Academi Custom CSS fixes it.
// Course pages only (:not(.format-site)); the admin competency pages keep Moodle's layout.
//   php lp_nav_css.php            -> save old value (first run only) + apply (safe to re-run)
//   php lp_nav_css.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '/* MISHKAT LP-NAV START */';
const B_END = '/* MISHKAT LP-NAV END */';
$oldfile = __DIR__ . '/lp_nav_css_old_value.json';

function strip_block(string $css): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $css);
}

$css = (string)get_config('theme_academi', 'customcss');

if (($argv[1] ?? '') === 'rollback') {
    set_config('customcss', strip_block($css), 'theme_academi');
    theme_reset_all_caches();
    exit("LP nav CSS rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'theme_academi/customcss' => $css],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$block = B_START . "\n"
    . "/* صفحات الكفاءات داخل المقرر: القائمة بنفس مكان باقي صفحات المقرر (Moodle يحدد عرضها 830px بالوسط) - 2026-12-07 */\n"
    . "body.path-admin.path-admin-tool-lp:not(.format-site) .secondary-navigation .navigation .nav-tabs { max-width: none; }\n"
    . B_END;
set_config('customcss', rtrim(strip_block($css)) . "\n\n" . $block . "\n", 'theme_academi');
theme_reset_all_caches();
echo "LP nav CSS applied.\n";
