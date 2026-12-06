<?php
// Front page texts (set_config only):
//   - "رسالتنا": "تجمع بين المعرفة الأكاديمية والتطبيق العملي" -> "قائمة على المعرفة الأكاديمية"  (theme_academi/mspotcontent)
//   - features section title: "مميزات موقعنا" -> "ما تقدّمه مِشكاة الأسباط"  (theme_academi/sitefeaturetitle)
//   php texts.php            -> save old values (first run only) + apply
//   php texts.php rollback   -> restore old values
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$oldfile = __DIR__ . '/texts_old_values.json';
if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('mspotcontent', $old['mspotcontent'], 'theme_academi');
    set_config('sitefeaturetitle', $old['sitefeaturetitle'], 'theme_academi');
    theme_reset_all_caches();
    exit("Texts restored.\n");
}
if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode([
        'saved_at' => date('c'),
        'mspotcontent' => get_config('theme_academi', 'mspotcontent'),
        'sitefeaturetitle' => get_config('theme_academi', 'sitefeaturetitle'),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}
$content = (string)get_config('theme_academi', 'mspotcontent');
$from = 'تجمع بين المعرفة الأكاديمية والتطبيق العملي';
$to = 'قائمة على المعرفة الأكاديمية';
if (substr_count($content, $from) === 1) {
    set_config('mspotcontent', str_replace($from, $to, $content), 'theme_academi');
    echo "mission text updated\n";
} else {
    echo "mission phrase not found (already changed?) - left as is\n";
}
set_config('sitefeaturetitle', 'ما تقدّمه مِشكاة الأسباط', 'theme_academi');
theme_reset_all_caches();
echo "sitefeaturetitle = " . get_config('theme_academi', 'sitefeaturetitle') . "\n";
