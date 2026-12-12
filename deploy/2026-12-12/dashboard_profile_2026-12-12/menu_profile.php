<?php
// Picture menu: «الملف الشخصي» opens the Dashboard (where the profile now lives) instead of /user/profile.php.
// The label stays «الملف الشخصي». /user/profile.php still works (lecturers and members open each other's profiles there).
//   php menu_profile.php            -> save old value (first run only) + apply
//   php menu_profile.php rollback   -> old menu back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
$oldfile = __DIR__ . '/old_customusermenuitems_2026-12-12.txt';
if (($argv[1] ?? '') === 'rollback') {
    set_config('customusermenuitems', file_get_contents($oldfile));
    purge_all_caches();
    exit("menu rolled back\n");
}
if (!file_exists($oldfile)) {
    file_put_contents($oldfile, $CFG->customusermenuitems);
    echo "old value saved\n";
}
$new = preg_replace('~^profile,moodle\|/user/profile\.php$~m', 'profile,moodle|/my/', $CFG->customusermenuitems);
set_config('customusermenuitems', $new);
purge_all_caches();
echo "menu now:\n", get_config('core', 'customusermenuitems'), "\n";
