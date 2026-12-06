<?php
// Rename the custom menu item "المقررات الدراسية" -> "تصفّح المقررات" (link /course/ unchanged).
//   php menu_label.php            -> save old value (first run only) + rename
//   php menu_label.php rollback   -> restore old custommenuitems
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$oldfile = __DIR__ . '/menu_label_old_value.json';
if (($argv[1] ?? '') === 'rollback') {
    set_config('custommenuitems', json_decode(file_get_contents($oldfile), true)['custommenuitems']);
    theme_reset_all_caches();
    exit("Menu label restored.\n");
}
if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'custommenuitems' => $CFG->custommenuitems],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
// line-by-line on real line breaks only (no \R: it breaks Arabic UTF-8)
$lines = preg_split('/\r?\n/', (string)$CFG->custommenuitems);
foreach ($lines as &$l) {
    if (preg_match('#^\s*المقررات الدراسية\s*\|\s*/course/#u', $l)) {
        $l = preg_replace('#^\s*المقررات الدراسية#u', 'تصفّح المقررات', $l);
    }
}
unset($l);
set_config('custommenuitems', implode("\n", $lines));
theme_reset_all_caches();
echo "custommenuitems now:\n" . get_config('core', 'custommenuitems') . "\n";
