<?php
// New top-level course category «البرمجة», placed first (above «الهندسة»), with Moodle's category API
// (same as Site admin > Courses > Manage courses and categories > Create new category / move up).
// Found again by its ID number 'mishkat-programming'.
//   php programming_category.php            -> save old order (first run only) + create / show + move first (safe to re-run)
//   php programming_category.php rollback   -> category hidden (not deleted) and moved back to the end
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const IDNUMBER = 'mishkat-programming';
const NAME = 'البرمجة';
$oldfile = __DIR__ . '/programming_category_old_value.json';

\core\session\manager::set_user(get_admin());
$id = $DB->get_field('course_categories', 'id', ['idnumber' => IDNUMBER]);

if (($argv[1] ?? '') === 'rollback') {
    if ($id) {
        $cat = core_course_category::get($id, MUST_EXIST, true);
        $cat->hide();
        while ($cat->change_sortorder_by_one(false)) {
            $cat = core_course_category::get($id, MUST_EXIST, true);
        }
    }
    purge_all_caches();
    cache_helper::purge_by_event('changesincoursecat');
    exit("Programming category hidden and moved to the end.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'),
        'top_level_order' => array_values($DB->get_records_menu('course_categories', ['parent' => 0], 'sortorder', 'id,name'))],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "old order saved\n";
}

if (!$id) {
    $cat = core_course_category::create(['name' => NAME, 'idnumber' => IDNUMBER, 'parent' => 0,
        'description' => '', 'descriptionformat' => FORMAT_HTML]);
    $id = $cat->id;
    echo "created category $id\n";
} else {
    $cat = core_course_category::get($id, MUST_EXIST, true);
    if (!$cat->visible) { $cat->show(); echo "category shown again\n"; }
}
// Move up until it is first.
while (core_course_category::get($id, MUST_EXIST, true)->change_sortorder_by_one(true)) {
}
purge_all_caches();
// After purge_all_caches(): tell open sessions (their own category cache) that categories changed.
cache_helper::purge_by_event('changesincoursecat');
echo "Order now: " . implode(' | ', $DB->get_records_menu('course_categories', ['parent' => 0], 'sortorder', 'id,name')) . "\n";
