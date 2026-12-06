<?php
// Course descriptions: enquiry phone 07779359402 -> 07779359404 (update_course).
//   php course_phone.php            -> save old summaries (first run only) + replace
//   php course_phone.php rollback   -> old summaries back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');

const OLDNO = '07779359402';
const NEWNO = '07779359404';
$json = __DIR__ . '/course_phone_old_values.json';

if (($argv[1] ?? '') === 'rollback') {
    foreach (json_decode(file_get_contents($json), true)['courses'] as $id => $summary) {
        update_course((object)['id' => (int)$id, 'summary' => $summary]);
        echo "restored course $id\n";
    }
    exit;
}

$courses = $DB->get_records_select('course', $DB->sql_like('summary', ':p'), ['p' => '%' . OLDNO . '%'], 'id', 'id, summary');
if (!file_exists($json)) {
    $old = [];
    foreach ($courses as $c) { $old[$c->id] = $c->summary; }
    file_put_contents($json, json_encode(['saved_at' => date('c'), 'courses' => $old],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
foreach ($courses as $c) {
    update_course((object)['id' => $c->id, 'summary' => str_replace(OLDNO, NEWNO, $c->summary)]);
    echo "updated course {$c->id}\n";
}
