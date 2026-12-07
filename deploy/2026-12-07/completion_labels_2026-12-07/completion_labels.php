<?php
// Clearer Arabic labels for activity completion conditions (shown on every activity), e.g. on a quiz:
//   «للقيام به: تلقي علامة»          -> «المطلوب: الحصول على درجة»
//   «للقيام به: يحرز درجة النجاح»    -> «المطلوب: الحصول على درجة النجاح»
// Done through Moodle's Language customisation tool (tool_customlang: checkout -> local value -> checkin),
// exactly what Site admin > Language > Language customisation does. Core lang pack and code untouched.
//   php completion_labels.php            -> save old values (first run only) + apply (safe to re-run)
//   php completion_labels.php rollback   -> previous values back (none were customised before)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/admin/tool/customlang/locallib.php');

const LANG = 'ar';
const STRINGS = [
    ['core_course', 'completion_automatic:todo', 'المطلوب:'],
    ['core_course', 'completion_automatic:done', 'تم:'],
    ['core_course', 'completion_automatic:failed', 'لم يتحقق:'],
    ['core_completion', 'detail_desc:receivegrade', 'الحصول على درجة'],
    ['core_completion', 'detail_desc:receivepassgrade', 'الحصول على درجة النجاح'],
];
$oldfile = __DIR__ . '/completion_labels_old_values.json';

\core\session\manager::set_user(get_admin());
tool_customlang_utils::checkout(LANG);

$row = function (string $component, string $stringid) {
    global $DB;
    return $DB->get_record_sql("SELECT s.* FROM {tool_customlang} s
        JOIN {tool_customlang_components} c ON c.id = s.componentid
        WHERE s.lang = ? AND c.name = ? AND s.stringid = ?", [LANG, $component, $stringid], MUST_EXIST);
};

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    foreach (STRINGS as [$component, $stringid]) {
        $r = $row($component, $stringid);
        $DB->update_record('tool_customlang', (object)['id' => $r->id,
            'local' => $old["$component/$stringid"] ?? null, 'modified' => 1, 'timecustomized' => time()]);
    }
    tool_customlang_utils::checkin(LANG);
    get_string_manager()->reset_caches();
    exit("Completion labels rolled back.\n");
}

if (!file_exists($oldfile)) {
    $old = ['saved_at' => date('c')];
    foreach (STRINGS as [$component, $stringid]) {
        $r = $row($component, $stringid);
        $old["$component/$stringid"] = $r->local;     // null = not customised
        $old["$component/$stringid (pack)"] = $r->master;
    }
    file_put_contents($oldfile, json_encode($old, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "old values saved\n";
}

foreach (STRINGS as [$component, $stringid, $value]) {
    $r = $row($component, $stringid);
    $DB->update_record('tool_customlang', (object)['id' => $r->id, 'local' => $value, 'modified' => 1,
        'timecustomized' => time()]);
    echo "$component / $stringid -> $value\n";
}
tool_customlang_utils::checkin(LANG);
get_string_manager()->reset_caches();
echo "Completion labels applied.\n";
