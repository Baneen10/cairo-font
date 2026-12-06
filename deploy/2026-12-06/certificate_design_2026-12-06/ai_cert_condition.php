<?php
// AI Tools certificate (cm 29): move to the last section + open only with >= 80% in "اختبار المستوى الاول" (quiz cm 25).
//   php ai_cert_condition.php            -> save old place/condition (first run only) + apply
//   php ai_cert_condition.php rollback   -> back to the old section and old condition (none)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/gradelib.php');

const CERTCM = 29;
const QUIZCM = 25;
const MINPERCENT = 80;
$json = __DIR__ . '/ai_cert_condition_old.json';

$cm = get_coursemodule_from_id('customcert', CERTCM, 0, true, MUST_EXIST);
$course = get_course($cm->course);

function set_availability($cm, $value) {
    global $DB;
    $DB->set_field('course_modules', 'availability', $value, ['id' => $cm->id]);
    \course_modinfo::purge_course_module_cache($cm->course, $cm->id);
    rebuild_course_cache($cm->course, true);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($json));
    $section = $DB->get_record('course_sections', ['course' => $course->id, 'section' => $old->sectionnum], '*', MUST_EXIST);
    moveto_module($cm, $section);
    set_availability($cm, $old->availability);
    exit("AI Tools certificate back to section {$old->sectionnum}, old condition restored.\n");
}

if (!file_exists($json)) {
    file_put_contents($json, json_encode(['saved_at' => date('c'), 'sectionnum' => $cm->sectionnum,
        'availability' => $cm->availability], JSON_PRETTY_PRINT));
}

// 1. Move to the end of the last section.
$last = $DB->get_record_sql('SELECT * FROM {course_sections} WHERE course = ? ORDER BY section DESC', [$course->id], IGNORE_MULTIPLE);
moveto_module($cm, $last);
echo "moved to section {$last->section}\n";

// 2. Condition: grade of the quiz >= 80 % (a grade exists only after the attempt is submitted).
$quiz = get_coursemodule_from_id('quiz', QUIZCM, $course->id, false, MUST_EXIST);
$gi = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'quiz', 'iteminstance' => $quiz->instance, 'courseid' => $course->id]);
$tree = \core_availability\tree::get_root_json([\availability_grade\condition::get_json($gi->id, MINPERCENT, null)], '&', true);
new \core_availability\tree($tree);   // validates the structure (throws if wrong)
set_availability($cm, json_encode($tree));
echo "condition: grade item {$gi->id} ({$quiz->name}) >= " . MINPERCENT . "%\n";
