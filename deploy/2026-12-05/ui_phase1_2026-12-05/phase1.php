<?php
// UI phase 1 (front page fixes) - official APIs only (set_config), theme files untouched.
//   php phase1.php            -> save old values (first run only) + apply
//   php phase1.php rollback   -> restore old values + remove the CSS block
// Changes:
//   1. core/custommenuitems : remove the "تطبيق الهاتف -> https://example.org/app" placeholder item
//   2. theme_academi/socialmedia1_url : add https:// to the Telegram link
//   3. theme_academi/footerbtitle3 : footer title "اتصل بنا" (was lang string showing "إتصل بنا")
//   4. theme_academi/sitefblock4title : spelling "يمكنك أن تكون من ضمن الكادر التدريسي المتميز"
//   5. Custom CSS block "MISHKAT PHASE1": hide the orange block-drawer toggle and the "?" footer button
//      for visitors (not logged in) on the front page; elsewhere the drawer toggle uses the platform green.
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT PHASE1 - START ===== */';
const CSS_END = '/* ===== MISHKAT PHASE1 - END ===== */';
$oldfile = __DIR__ . '/phase1_old_values.json';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('custommenuitems', $old['custommenuitems']);
    foreach (['socialmedia1_url', 'footerbtitle3', 'sitefblock4title'] as $k) {
        set_config($k, $old[$k], 'theme_academi');
    }
    set_config('customcss', strip_block((string)get_config('theme_academi', 'customcss')), 'theme_academi');
    theme_reset_all_caches();
    exit("Phase 1 rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode([
        'saved_at' => date('c'),
        'custommenuitems' => $CFG->custommenuitems,
        'socialmedia1_url' => get_config('theme_academi', 'socialmedia1_url'),
        'footerbtitle3' => get_config('theme_academi', 'footerbtitle3'),
        'sitefblock4title' => get_config('theme_academi', 'sitefblock4title'),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Menu: drop the placeholder app line, keep everything else as is.
// split on real line breaks only ("\R" without /u also matches byte 0x85, which is inside Arabic letters like م)
$lines = preg_split('/\r?\n/', (string)$CFG->custommenuitems);
$lines = array_filter($lines, fn($l) => strpos($l, 'example.org/app') === false);
set_config('custommenuitems', implode("\n", $lines));

// 2. Telegram link.
$tg = (string)get_config('theme_academi', 'socialmedia1_url');
if ($tg !== '' && !preg_match('#^https?://#i', $tg)) {
    set_config('socialmedia1_url', 'https://' . $tg, 'theme_academi');
}

// 3 + 4. Texts.
set_config('footerbtitle3', 'اتصل بنا', 'theme_academi');
set_config('sitefblock4title', 'يمكنك أن تكون من ضمن الكادر التدريسي المتميز', 'theme_academi');

// 5. CSS.
$block = CSS_START . '
/* Visitors on the front page: no orange block-drawer tab and no "?" footer button (scroll-to-top stays). */
body#page-site-index.notloggedin .drawer-toggler.drawer-right-toggle,
body#page-site-index.notloggedin .btn-footer-popover,
body#page-site-index.notloggedin [data-action="footer-popover"] { display: none !important; }
/* Everywhere else the drawer tab uses the platform green instead of orange. */
.drawer-toggler.drawer-right-toggle .btn,
.drawer-toggler.drawer-right-toggle .btn:hover,
.drawer-toggler.drawer-right-toggle .btn:focus { background-color: #556b2f !important; border-color: #556b2f !important; color: #fff !important; }
' . CSS_END;
$css = strip_block((string)get_config('theme_academi', 'customcss'));
set_config('customcss', rtrim($css) . "\n\n" . $block . "\n", 'theme_academi');

theme_reset_all_caches();
echo "custommenuitems now:\n" . get_config('core', 'custommenuitems') . "\n";
echo "telegram: " . get_config('theme_academi', 'socialmedia1_url') . "\n";
echo "Phase 1 applied.\n";
