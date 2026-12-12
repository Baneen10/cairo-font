<?php
// Switch off the 15 notification types (local_mishkatsettings\notifications::OFF) in every existing account
// except site admins. New accounts get it from the user_created observer. Rows are hidden by the plugin's head hook.
//   php notifications_off.php            -> save old values (first run only) + apply (safe to re-run)
//   php notifications_off.php rollback   -> every changed preference back to its old value (or removed if it had none)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

use local_mishkatsettings\notifications;

$oldfile = __DIR__ . '/notifications_old_values.json';
$prefs = array_map([notifications::class, 'pref'], notifications::OFF);

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    foreach ($old['users'] as $uid => $values) {
        foreach ($prefs as $p) {
            if (array_key_exists($p, $values) && $values[$p] !== null) {
                set_user_preference($p, $values[$p], (int)$uid);
            } else {
                unset_user_preference($p, (int)$uid);
            }
        }
    }
    exit("Notification preferences rolled back for " . count($old['users']) . " users.\n");
}

$users = $DB->get_records_select('user', 'deleted = 0 AND id > 1', null, 'id', 'id, username, deleted, auth');
$targets = array_filter($users, fn($u) => notifications::applies_to($u));

if (!file_exists($oldfile)) {
    $save = [];
    foreach ($targets as $u) {
        foreach ($prefs as $p) {
            $save[$u->id][$p] = $DB->get_field('user_preferences', 'value', ['userid' => $u->id, 'name' => $p]) ?: null;
        }
    }
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'users' => $save], JSON_PRETTY_PRINT));
    echo "old values saved\n";
}

foreach ($targets as $u) {
    notifications::apply_user((int)$u->id);
}
$skipped = array_diff_key($users, $targets);
echo "switched off for " . count($targets) . " users; left alone: "
    . implode(', ', array_map(fn($u) => $u->id, $skipped)) . "\n";
