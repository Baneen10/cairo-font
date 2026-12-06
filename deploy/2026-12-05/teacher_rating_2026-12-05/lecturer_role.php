<?php
// Role "مُحاضِر" (lecturer): name shown on the course, NO permissions (admin uploads all content).
// Official APIs only: create_role, set_role_contextlevels, set_config.
//   php lecturer_role.php            -> create role (if missing) + course contacts = lecturer
//   php lecturer_role.php rollback   -> course contacts back to the old value (role kept, unused - nothing deleted)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$file = __DIR__ . '/lecturer_role_old.json';

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($file), true);
    set_config('coursecontact', $old['coursecontact']);
    exit("coursecontact restored to {$old['coursecontact']} (role 'lecturer' kept, not deleted).\n");
}

if (!file_exists($file)) {
    file_put_contents($file, json_encode(['saved_at' => date('c'), 'coursecontact' => $CFG->coursecontact], JSON_PRETTY_PRINT));
    echo "old values saved\n";
}

$roleid = (int)$DB->get_field('role', 'id', ['shortname' => 'lecturer']);
if (!$roleid) {
    // No archetype = no capabilities at all. Enrolled users can still open the course and view its content
    // (viewing pages/files comes from the "authenticated user" role).
    $roleid = create_role('مُحاضِر', 'lecturer',
        'المحاضر الذي يظهر اسمه على المقرر. بدون أي صلاحية: لا يعدّل ولا يرفع المحتوى، ولا يرى التقارير أو الدرجات.', '');
    echo "role created: lecturer (id $roleid)\n";
}
set_role_contextlevels($roleid, [CONTEXT_COURSE]);

// Managers may also assign it (site admins can assign any role anyway).
$managerid = (int)$DB->get_field('role', 'id', ['shortname' => 'manager']);
if ($managerid && !$DB->record_exists('role_allow_assign', ['roleid' => $managerid, 'allowassign' => $roleid])) {
    core_role_set_assign_allowed($managerid, $roleid);
}

// Show the lecturer name on course listings / course info ("مُحاضِر: ...").
set_config('coursecontact', (string)$roleid);
cache_helper::purge_by_event('changesincoursecat');

$caps = $DB->count_records_select('role_capabilities', 'roleid = ? AND permission > 0', [$roleid]);
echo "lecturer allowed capabilities: $caps\n";
echo "coursecontact = " . get_config('core', 'coursecontact') . "\n";
