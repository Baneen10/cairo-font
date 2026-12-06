<?php
// Remove the "editingteacher" role of user 4 (Noor Amer) on the site front page (course 1) - official API role_unassign.
// That role gave her site-wide logs/reports of every user. Her student roles in courses are not touched.
//   php frontpage_role.php            -> unassign (details saved first)
//   php frontpage_role.php rollback   -> assign the role again (role_assign)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$userid = 4;
$roleid = (int)$DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
$ctx = context_course::instance(SITEID);
$file = __DIR__ . '/frontpage_role_old.json';

if (($argv[1] ?? '') === 'rollback') {
    role_assign($roleid, $userid, $ctx->id);
    exit("Front page editingteacher role given back to user $userid.\n");
}

$ra = $DB->get_record('role_assignments', ['roleid' => $roleid, 'userid' => $userid, 'contextid' => $ctx->id]);
if (!$ra) {
    exit("Nothing to do: user $userid has no editingteacher role on the front page.\n");
}
if (!file_exists($file)) {
    file_put_contents($file, json_encode(['saved_at' => date('c'), 'role_assignment' => $ra], JSON_PRETTY_PRINT));
}
role_unassign($roleid, $userid, $ctx->id);
echo "Removed: editingteacher on front page for user $userid.\n";
echo "site report/log:view now: " . (has_capability('report/log:view', $ctx, $userid) ? 'YES' : 'no') . "\n";
echo "site report/log:viewtoday now: " . (has_capability('report/log:viewtoday', $ctx, $userid) ? 'YES' : 'no') . "\n";
echo "front page edit (moodle/course:update) now: " . (has_capability('moodle/course:update', $ctx, $userid) ? 'YES' : 'no') . "\n";
$left = $DB->get_records_sql("SELECT ra.id, r.shortname, ctx.instanceid FROM {role_assignments} ra JOIN {role} r ON r.id = ra.roleid
    JOIN {context} ctx ON ctx.id = ra.contextid WHERE ra.userid = ? AND ctx.contextlevel = 50", [$userid]);
foreach ($left as $l) { echo "kept: {$l->shortname} in course {$l->instanceid}\n"; }
