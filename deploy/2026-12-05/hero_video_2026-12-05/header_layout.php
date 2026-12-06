<?php
// Header layout (all pages): logo stays on the right, menu + search sit together on the left (RTL).
// Adds a marked block to theme_academi/customcss. Menu item order is not changed.
//   php header_layout.php            -> add/replace the CSS block
//   php header_layout.php rollback   -> remove the CSS block
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT HEADER LAYOUT - START ===== */';
const CSS_END = '/* ===== MISHKAT HEADER LAYOUT - END ===== */';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
$css = strip_block((string)get_config('theme_academi', 'customcss'));

if (($argv[1] ?? '') !== 'rollback') {
    $block = CSS_START . '
/* Logo + menu titles on the RIGHT (titles right after the logo; on the front page, where the logo is hidden,
   they start at the right edge), search on the LEFT.
   Moodle runs rtlcss on theme CSS (left/right get swapped), so LOGICAL margins are used:
   in RTL, margin-inline-start = right side. */
/* ".navbar-light" added so this beats the theme rule ".header-main .navbar.navbar-light .primary-navigation { margin-right:auto }" */
.header-main nav.navbar.navbar-light .primary-navigation { margin-inline-start: 0; margin-inline-end: 0; }
.header-main nav.navbar.navbar-light .yt-search-wrapper { margin-inline-start: auto; margin-inline-end: 0; }
.header-main nav.navbar.navbar-light .primary-navigation nav.moremenu,
.header-main nav.navbar.navbar-light .primary-navigation .moremenu .more-nav { justify-content: flex-start; }
@media (max-width: 991.98px) {
    /* phones/tablets: search keeps its own full-width row */
    .header-main nav.navbar .yt-search-wrapper { margin: 6px 0 8px; }
}
' . CSS_END;
    $css = rtrim($css) . "\n\n" . $block . "\n";
}
set_config('customcss', $css, 'theme_academi');
theme_reset_all_caches();
echo (($argv[1] ?? '') === 'rollback') ? "Header layout CSS removed.\n" : "Header layout CSS added.\n";
