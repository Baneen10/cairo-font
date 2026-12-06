<?php
// Front page course package (Academi "promoted courses"): course images were not clickable because the theme's
// overlay layer (.thumb::before, made invisible by older Custom CSS) sits on top of the link.
// Adds a marked block to theme_academi/customcss so the overlay lets clicks through.
//   php promoted_click.php            -> add/replace the CSS block
//   php promoted_click.php rollback   -> remove the CSS block
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT PROMOTED CLICK - START ===== */';
const CSS_END = '/* ===== MISHKAT PROMOTED CLICK - END ===== */';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
$css = strip_block((string)get_config('theme_academi', 'customcss'));

if (($argv[1] ?? '') !== 'rollback') {
    $block = CSS_START . '
.promoted-courses .course-box .thumb::before,
.promoted-courses .course-box .thumb::after,
/* the course title box is invisible (opacity 0 in older Custom CSS) but sits over the top of the image */
.promoted-courses .course-box .info { pointer-events: none; }
.promoted-courses .course-box .thumb a { cursor: pointer; }
' . CSS_END;
    $css = rtrim($css) . "\n\n" . $block . "\n";
}
set_config('customcss', $css, 'theme_academi');
theme_reset_all_caches();
echo (($argv[1] ?? '') === 'rollback') ? "Promoted click CSS removed.\n" : "Promoted click CSS added.\n";
