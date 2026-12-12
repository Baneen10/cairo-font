<?php
// Picture-menu pages + Dashboard (2026-12-12: «الملف الشخصي» now opens /my/) (الملف الشخصي، التقديرات، الملفات الخاصة، الإعدادات، التفضيلات), opened from the menu (no ?query):
// «رجوع» goes straight to the front page, like the footer pages. Needs back_home.php applied first.
// A profile or grades page WITH a query (e.g. a lecturer's profile ?id=5 from a list) keeps the old behaviour.
//   php usermenu_back.php            -> apply (safe to re-run)
//   php usermenu_back.php rollback   -> line removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$anchor = '        if (footerPages.indexOf(location.pathname) !== -1) { goParent(home + "/"); return; }';
$line = "\n" . '        // Picture-menu pages opened from the menu (2026-12-12): straight to the front page too.' . "\n"
    . '        var menuPages = ["/user/profile.php", "/grade/report/overview/index.php", "/user/files.php",' . "\n"
    . '            "/local/mishkatsettings/index.php", "/user/preferences.php", "/my/", "/my/index.php"];' . "\n"
    . '        if (!location.search && menuPages.indexOf(location.pathname) !== -1) { goParent(home + "/"); return; }';

$html = (string)$CFG->additionalhtmlfooter;
if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', str_replace($anchor . $line, $anchor, $html));
    purge_all_caches();
    exit("Picture-menu back-to-home rolled back.\n");
}
if (strpos($html, $anchor . $line) !== false) {
    exit("Already applied.\n");
}
if (substr_count($html, $anchor) !== 1) {
    exit("back_home.php is not applied - nothing changed.\n");
}
set_config('additionalhtmlfooter', str_replace($anchor, $anchor . $line, $html));
purge_all_caches();
echo "Picture-menu back-to-home applied.\n";
