<?php
// Mobile fix for the custom header search (defined in Additional HTML footer, class .yt-search-*).
// Adds a marked block to theme_academi/customcss only; Additional HTML is not touched.
//   php search_mobile.php            -> add/replace the CSS block
//   php search_mobile.php rollback   -> remove the CSS block
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT MOBILE SEARCH - START ===== */';
const CSS_END = '/* ===== MISHKAT MOBILE SEARCH - END ===== */';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
$css = strip_block((string)get_config('theme_academi', 'customcss'));

if (($argv[1] ?? '') !== 'rollback') {
    $block = CSS_START . '
/* Below 992px the search drops to its own full-width row under the logo and menu (it was pushed off-screen). */
@media (max-width: 991.98px) {
    .header-main nav.navbar { flex-wrap: wrap; }
    .header-main nav.navbar .yt-search-wrapper {
        order: 10; flex: 1 1 100%; width: auto; min-width: 0; max-width: 100%;
        margin: 6px 0 8px;
    }
    .header-main nav.navbar .yt-search-form { width: 100%; max-width: 100%; }
    .header-main nav.navbar .yt-search-input { min-width: 0; }
    /* Logo and menu share the first row: the menu takes the remaining width
       (Moodle\'s "More" menu folds items into "المزيد" if it gets too narrow). */
    .header-main nav.navbar .navbar-brand { flex: 0 0 auto; }
    /* basis 120px (not 0) so the full-width search always wraps to its own row, even when the logo is hidden */
    .header-main nav.navbar .primary-navigation { flex: 1 1 120px; min-width: 0; }
}
' . CSS_END;
    $css = rtrim($css) . "\n\n" . $block . "\n";
}
set_config('customcss', $css, 'theme_academi');
theme_reset_all_caches();
echo (($argv[1] ?? '') === 'rollback') ? "Mobile search CSS removed.\n" : "Mobile search CSS added.\n";
