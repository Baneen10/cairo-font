<?php
// Courses page ("تصفّح المقررات", /course/) - official APIs only: core_course_category, File API, set_config.
//   php courses_page.php            -> save old values (first run only) + apply (safe to re-run)
//   php courses_page.php rollback   -> old category names back, new category "القانون" HIDDEN (not deleted),
//                                      old compact logo back, CSS block removed
// Changes:
//   1. Category names: 4 -> الهندسة, 3 -> الطب, 5 -> اللغات, 7 -> الفن (unchanged), new top category القانون
//      Order: الهندسة, الطب, القانون, اللغات, الفن
//   2. Custom CSS block "MISHKAT COURSES" (course index + category pages): brand colours
//   3. core_admin/logocompact (mobile menu drawer logo) -> 11-icon-white.png (old file kept in its file area)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT COURSES - START ===== */';
const CSS_END = '/* ===== MISHKAT COURSES - END ===== */';
const ICON = 'C:/Moodle/branding/11-icon-white.png';
$oldfile = __DIR__ . '/courses_page_old_values.json';
$syscontext = context_system::instance();
\core\session\manager::set_user(get_admin());

$names = [4 => 'الهندسة', 3 => 'الطب', 5 => 'اللغات', 7 => 'الفن'];
$newname = 'القانون';
$order = [4, 3, 'new', 5, 7];

function strip_css(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    foreach ($old['category_names'] as $id => $name) {
        core_course_category::get((int)$id, MUST_EXIST, true)->update(['name' => $name]);
    }
    if (!empty($old['new_category_id']) && ($cat = core_course_category::get((int)$old['new_category_id'], IGNORE_MISSING, true))) {
        $cat->hide();
        echo "category {$cat->id} hidden (not deleted)\n";
    }
    set_config('logocompact', $old['core_admin_logocompact'], 'core_admin');
    set_config('customcss', strip_css((string)get_config('theme_academi', 'customcss')), 'theme_academi');
    theme_reset_all_caches();
    exit("Courses page rolled back.\n");
}

$old = file_exists($oldfile) ? json_decode(file_get_contents($oldfile), true) : null;
if (!$old) {
    $old = ['saved_at' => date('c'), 'category_names' => [], 'new_category_id' => null,
            'core_admin_logocompact' => get_config('core_admin', 'logocompact')];
    foreach (array_keys($names) as $id) {
        $old['category_names'][$id] = core_course_category::get($id, MUST_EXIST, true)->name;
    }
}

// 1. Names.
foreach ($names as $id => $name) {
    $cat = core_course_category::get($id, MUST_EXIST, true);
    if ($cat->name !== $name) { $cat->update(['name' => $name]); echo "category $id -> $name\n"; }
}
$newcat = !empty($old['new_category_id']) ? core_course_category::get((int)$old['new_category_id'], IGNORE_MISSING, true) : null;
if (!$newcat) {
    $newcat = core_course_category::create(['name' => $newname, 'parent' => 0, 'visible' => 1]);
    $old['new_category_id'] = $newcat->id;
    echo "category {$newcat->id} created: $newname\n";
} else if (!$newcat->visible) {
    $newcat->show();
}
file_put_contents($oldfile, json_encode($old, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

// Order: move each category up/down one step at a time (official API) until it matches $order.
$want = array_map(fn($x) => $x === 'new' ? (int)$newcat->id : $x, $order);
for ($guard = 0; $guard < 50; $guard++) {
    $now = array_values(array_intersect(array_keys(core_course_category::top()->get_children()), $want));
    if ($now === $want) { break; }
    foreach ($want as $pos => $id) {
        $cur = array_search($id, $now);
        if ($cur > $pos) { core_course_category::get($id, MUST_EXIST, true)->change_sortorder_by_one(true); break; }
    }
}

// 3. Compact logo (mobile menu drawer).
$fs = get_file_storage();
$name = basename(ICON);
if (!$fs->get_file($syscontext->id, 'core_admin', 'logocompact', 0, '/', $name)) {
    $fs->create_file_from_pathname(['contextid' => $syscontext->id, 'component' => 'core_admin', 'filearea' => 'logocompact',
        'itemid' => 0, 'filepath' => '/', 'filename' => $name], ICON);
    echo "uploaded to core_admin/logocompact\n";
}
set_config('logocompact', '/' . $name, 'core_admin');

// 2. CSS.
$block = CSS_START . '
/* Courses page (/course/ and category pages): brand colours, white category cards */
body.path-course-index #page-header h1 { color: #0f5132 !important; font-weight: 800; }
body.path-course-index #page-header h1::after {
    content: ""; display: block; width: 64px; height: 3px; border-radius: 3px; background: #c39237; margin-top: 10px;
}
/* (22:10, on request) main all-courses page only (/course/ = system context-1): no site-name heading + gold line.
   Category pages (context of the category) still show their name. */
body.path-course-index.context-1 #page-header .page-context-header { display: none !important; }
/* category menu + search */
body.path-course-index #action_bar .custom-select {
    min-height: 42px; border: 1px solid #ddd5c4; border-radius: 10px; color: #0f5132; font-weight: 600;
}
body.path-course-index #action_bar .simplesearchform .form-control { min-height: 42px; border-color: #ddd5c4; }
body.path-course-index #action_bar .simplesearchform .btn-primary.search-icon {
    background: #0f5132 !important; border-color: #0f5132 !important; color: #fff;
}
body.path-course-index #action_bar .simplesearchform .btn-primary.search-icon:hover { background: #c39237 !important; border-color: #c39237 !important; }
body.path-course-index .course_category_tree .collapsible-actions a { color: #0f5132; font-weight: 600; }
/* category bars -> white cards with a green edge (gold on hover) */
body.path-course-index .course_category_tree .category > .info {
    background: #fff !important; border: 1px solid #e6e0d3 !important; border-inline-start: 5px solid #0f5132 !important;
    border-radius: 12px !important; box-shadow: 0 3px 10px rgba(0, 0, 0, .05) !important; margin: 0 0 12px !important;
    transition: border-color .15s ease, box-shadow .15s ease;
}
body.path-course-index .course_category_tree .category > .info:hover {
    border-inline-start-color: #c39237 !important; box-shadow: 0 6px 16px rgba(0, 0, 0, .08) !important;
}
/* empty / collapsed categories: theme 20px bottom margin made the gaps uneven */
body.path-course-index .course_category_tree .category.notloaded > .content,
body.path-course-index .course_category_tree .category.collapsed > .content { margin-bottom: 0 !important; }
body.path-course-index .course_category_tree .category > .info > .categoryname { margin: 0 !important; padding: 12px 18px !important; }
body.path-course-index .course_category_tree .category > .info > .categoryname.aabtn a {
    color: #0f5132 !important; font-size: 18px !important; font-weight: 700 !important; line-height: 26px !important;
}
body.path-course-index .course_category_tree .category > .info > .categoryname.aabtn::before {
    color: #c39237 !important; line-height: 26px !important; margin-inline-end: 10px;
}
/* courses inside a category -> cards */
body.path-course-index .course_category_tree .coursebox {
    background: #fff; border: 1px solid #e6e0d3; border-radius: 14px; box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
    padding: 16px 18px; margin: 0 0 16px;
}
body.path-course-index .course_category_tree .coursebox .coursename a { color: #0f5132 !important; font-size: 19px; font-weight: 800; }
body.path-course-index .course_category_tree .coursebox .content .courseimage { border: 0; padding: 0; border-radius: 10px; overflow: hidden; }
@media (max-width: 575.98px) {
    body.path-course-index .course_category_tree .coursebox .content .d-flex { flex-direction: column; }
    body.path-course-index .course_category_tree .coursebox .content .courseimage { height: auto; margin-bottom: 10px; }
    body.path-course-index .course_category_tree .coursebox .content .courseimage img { max-width: 100%; width: 100%; height: auto; }
    body.path-course-index .course_category_tree .category > .info > .categoryname.aabtn a { font-size: 16px !important; }
}
' . CSS_END;
$css = strip_css((string)get_config('theme_academi', 'customcss'));
set_config('customcss', rtrim($css) . "\n\n" . $block . "\n", 'theme_academi');

theme_reset_all_caches();
foreach (core_course_category::top()->get_children() as $c) { echo "{$c->id}\t{$c->name}\tvisible={$c->visible}\n"; }
echo "logocompact = " . get_config('core_admin', 'logocompact') . "\nCourses page applied.\n";
