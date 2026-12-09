<?php
// «الوقوعات» (Moodle's Arabic word for "logs") -> «سجل النشاط» in every Arabic string that uses it.
// Done through Moodle's Language customisation tool (tool_customlang: checkout -> local value -> checkin),
// exactly what Site admin > Language > Language customisation does. Core lang pack and code untouched.
//   php activity_log_name.php preview    -> show old -> new for every string (changes nothing)
//   php activity_log_name.php            -> save old values (first run only) + apply (safe to re-run)
//   php activity_log_name.php rollback   -> previous values back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/admin/tool/customlang/locallib.php');

const LANG = 'ar';
const WORD = 'الوقوعات';
const WORD2 = 'وقوعات';
// Ordered: longer phrases first.
const RULES = [
    'سجلات الوقوعات المباشرة' => 'سجل النشاط المباشر',
    'سجلات الوقوعات الآنية' => 'سجل النشاط المباشر',
    'الوقوعات الآنية' => 'سجل النشاط المباشر',
    'كل الوقوعات' => 'كل سجل النشاط',
    'سجلات الوقوعات' => 'سجل النشاط',
    'سجل الوقوعات' => 'سجل النشاط',
    'تسجيل للوقوعات' => 'تسجيل للنشاط',
    'تسجيل الوقوعات' => 'تسجيل النشاط',
    'توثيق الوقوعات' => 'توثيق النشاط',
    'وقوعات المهام' => 'نشاط المهام',
    'ملف الوقوعات' => 'ملف سجل النشاط',
    'مخزن الوقوعات' => 'مخزن سجل النشاط',
    'للوقوعات' => 'لسجل النشاط',
    'الوقوعات' => 'سجل النشاط',
    // Without «ال»: «سجل وقوعات الموقع» -> «سجل نشاط الموقع».
    'وقوعات آنية' => 'سجل النشاط المباشر',
    'سجلات وقوعات النشاطات' => 'سجل النشاطات',
    'سجل وقوعات النشاطات' => 'سجل النشاطات',
    'سجلات وقوعات' => 'سجل نشاط',
    'سجل وقوعات' => 'سجل نشاط',
    'وقوعات' => 'نشاط',
];
// Grammar fixes after the swap (plural feminine words that now follow a singular noun).
const FIXES = [
    'سجل النشاط التي تريد رؤيتها' => 'سجل النشاط الذي تريد رؤيته',
    'سجل النشاط المخصصة المحذوفة' => 'سجل النشاط المخصص المحذوف',
    'سجل النشاط المخصصة' => 'سجل النشاط المخصص',
    'سجل النشاط المتعلقة' => 'سجل النشاط المتعلق',
    'سجل النشاط غير متاحة' => 'سجل النشاط غير متاح',
    'ليست هناك سجل' => 'ليس هناك سجل',
];
$oldfile = __DIR__ . '/activity_log_name_old_values.json';
$mode = $argv[1] ?? '';

// Every Arabic string (as Moodle shows it now) that contains the word.
$sm = get_string_manager();
$components = ['moodle'];
foreach (core_component::get_plugin_types() as $type => $dir) {
    foreach (array_keys(core_component::get_plugin_list($type)) as $name) {
        $components[] = $type . '_' . $name;
    }
}
foreach (array_keys(core_component::get_core_subsystems()) as $sub) {
    $components[] = 'core_' . $sub;
}
$targets = [];
foreach (array_unique($components) as $c) {
    try { $strs = $sm->load_component_strings($c, LANG); } catch (Throwable $e) { continue; }
    foreach ($strs as $id => $s) {
        if (mb_strpos($s, WORD2) !== false) {
            $new = strtr(strtr($s, RULES), FIXES);
            $targets[] = [$c, $id, $s, $new];
        }
    }
}

if ($mode === 'preview') {
    foreach ($targets as [$c, $id, $s, $new]) {
        echo "$c / $id\n   قبل: $s\n   بعد: $new\n";
    }
    exit('TOTAL: ' . count($targets) . "\n");
}

\core\session\manager::set_user(get_admin());
tool_customlang_utils::checkout(LANG);

$row = function (string $component, string $stringid) {
    global $DB;
    // tool_customlang stores core strings under the component name "core".
    $name = $component === 'moodle' ? 'core' : $component;
    return $DB->get_record_sql("SELECT s.* FROM {tool_customlang} s
        JOIN {tool_customlang_components} c ON c.id = s.componentid
        WHERE s.lang = ? AND c.name = ? AND s.stringid = ?", [LANG, $name, $stringid]);
};

if ($mode === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    foreach ($old['strings'] as $key => $local) {
        [$component, $stringid] = explode('|', $key, 2);
        if ($r = $row($component, $stringid)) {
            $DB->update_record('tool_customlang', (object)['id' => $r->id, 'local' => $local, 'modified' => 1,
                'timecustomized' => time()]);
        }
    }
    tool_customlang_utils::checkin(LANG);
    $sm->reset_caches();
    exit("Activity log name rolled back.\n");
}

if (!file_exists($oldfile)) {
    $old = ['saved_at' => date('c'), 'strings' => []];
    foreach ($targets as [$c, $id]) {
        $r = $row($c, $id);
        $old['strings']["$c|$id"] = $r ? $r->local : null;     // null = not customised before
    }
    file_put_contents($oldfile, json_encode($old, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "old values saved\n";
}

$n = 0;
foreach ($targets as [$c, $id, $s, $new]) {
    $r = $row($c, $id);
    if (!$r) { echo "$c / $id: not found in customisation table, skipped\n"; continue; }
    $DB->update_record('tool_customlang', (object)['id' => $r->id, 'local' => $new, 'modified' => 1,
        'timecustomized' => time()]);
    $n++;
}
tool_customlang_utils::checkin(LANG);
$sm->reset_caches();
echo "Activity log name applied to $n strings.\n";
