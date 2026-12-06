<?php
// Thin page scrollbar in platform colours (cream track like the hero video, green thumb like the buttons).
// Adds a marked block to theme_academi/customcss only.
//   php scrollbar.php            -> add/replace the CSS block
//   php scrollbar.php rollback   -> remove the CSS block
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT SCROLLBAR - START ===== */';
const CSS_END = '/* ===== MISHKAT SCROLLBAR - END ===== */';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
$css = strip_block((string)get_config('theme_academi', 'customcss'));

if (($argv[1] ?? '') !== 'rollback') {
    $block = CSS_START . '
/* Standard (Chrome 121+, Edge, Firefox) */
html { scrollbar-width: thin; scrollbar-color: #556b2f #f8f5ee; }
/* Older Chrome / Safari */
html::-webkit-scrollbar { width: 8px; height: 8px; }
html::-webkit-scrollbar-track { background: #f8f5ee; }
html::-webkit-scrollbar-thumb { background: #556b2f; border-radius: 8px; border: 2px solid #f8f5ee; }
html::-webkit-scrollbar-thumb:hover { background: #3f5022; }
' . CSS_END;
    $css = rtrim($css) . "\n\n" . $block . "\n";
}
set_config('customcss', $css, 'theme_academi');
theme_reset_all_caches();
echo (($argv[1] ?? '') === 'rollback') ? "Scrollbar CSS removed.\n" : "Scrollbar CSS added.\n";
