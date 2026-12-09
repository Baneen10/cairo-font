<?php
// Add «الإعدادات» to the user menu (after «الملفات الخاصة»). "php menu.php rollback" puts the old menu back.
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
$old = file_get_contents(__DIR__ . '/old_customusermenuitems.txt');
if (($argv[1] ?? '') === 'rollback') {
    set_config('customusermenuitems', $old);
    purge_all_caches();
    exit("menu rolled back\n");
}
$line = 'mishkatsettings,local_mishkatsettings|/local/mishkatsettings/index.php';
if (strpos($CFG->customusermenuitems, $line) !== false) {
    exit("already there\n");
}
$lines = preg_split('/\R/', trim($CFG->customusermenuitems));
$pos = 0;
foreach ($lines as $i => $l) {
    if (strpos($l, 'privatefiles') === 0) { $pos = $i + 1; }
}
array_splice($lines, $pos ?: count($lines), 0, [$line]);
set_config('customusermenuitems', implode("\n", $lines));
purge_all_caches();
echo "menu now:\n", get_config('core', 'customusermenuitems'), "\n";
