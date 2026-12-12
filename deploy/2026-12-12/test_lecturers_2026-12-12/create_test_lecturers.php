<?php
// Create two TEST lecturer accounts (fake example.com emails) and enrol each in one course with the
// «مُحاضِر» role (shortname lecturer: no capabilities, name shown on the course / teachers page / ratings).
// Passwords are appended to ..\test_accounts_2026-12-09\test_accounts.txt (never printed, never in git).
//   php create_test_lecturers.php            -> create (skips existing)
//   php create_test_lecturers.php rollback   -> unenrol + suspend them (nothing is deleted)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->libdir . '/enrollib.php');

$people = [
    ['lecturer1', 'أحمد', 'حسن', 3],   // Microsoft Excel2026
    ['lecturer2', 'زينب', 'كريم', 4],  // Artificial Intelligence Tools
];
$role = $DB->get_field('role', 'id', ['shortname' => 'lecturer'], MUST_EXIST);
$manual = enrol_get_plugin('manual');

if (($argv[1] ?? '') === 'rollback') {
    foreach ($people as [$username, , , $cid]) {
        if ($u = $DB->get_record('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id])) {
            $instance = $DB->get_record('enrol', ['courseid' => $cid, 'enrol' => 'manual'], '*', MUST_EXIST);
            $manual->unenrol_user($instance, $u->id);
            $DB->set_field('user', 'suspended', 1, ['id' => $u->id]);
            echo "$username unenrolled and suspended\n";
        }
    }
    exit;
}

$out = "\nTest lecturer accounts (2026-12-12) - local test site only - role «مُحاضِر» (no permissions)\n\n";
foreach ($people as [$username, $first, $last, $cid]) {
    if ($DB->record_exists('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id])) {
        echo "$username already exists - skipped\n";
        continue;
    }
    $password = generate_password(12);
    $user = (object) [
        'username' => $username, 'password' => $password, 'auth' => 'manual', 'confirmed' => 1,
        'mnethostid' => $CFG->mnet_localhost_id, 'firstname' => $first, 'lastname' => $last,
        'email' => $username . '@example.com', 'lang' => $CFG->lang, 'country' => 'IQ',
    ];
    $user->id = user_create_user($user, true, true);
    $instance = $DB->get_record('enrol', ['courseid' => $cid, 'enrol' => 'manual'], '*', MUST_EXIST);
    $manual->enrol_user($instance, $user->id, $role);
    $course = $DB->get_field('course', 'fullname', ['id' => $cid]);
    $out .= "$username  ($first $last)  email: $username@example.com  course: $course  password: $password\n";
    echo "created $username id=$user->id, lecturer in course $cid\n";
}
file_put_contents('C:/Moodle/backups/test_accounts_2026-12-09/test_accounts.txt', $out, FILE_APPEND);
echo "passwords appended to test_accounts.txt\n";
