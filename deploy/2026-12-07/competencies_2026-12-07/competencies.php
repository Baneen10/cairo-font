<?php
// Excel course (id 3): three competencies, each completed automatically by passing its quiz.
//   1. إدخال البيانات وتنسيق الجداول   <- «اختبار المستوى الأول» (existing quiz + existing competency, renamed only)
//   2. الدوال والمعادلات               <- new quiz «اختبار الدوال والمعادلات» (5 questions, section «المستوى الثاني»)
//   3. الفرز والتصفية والمخططات         <- new quiz «اختبار الفرز والتصفية والمخططات» (5 questions, same section)
// New quizzes: pass mark 60% (6 / 10), unlimited attempts, shuffled answers, completion = pass grade.
// Competency API, question bank API and the course module API only; core and theme files untouched.
//   php competencies.php            -> save old values (first run only) + apply (safe to re-run)
//   php competencies.php rollback   -> new quizzes, questions and competencies removed, old name back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');

use core_competency\api;
use core_competency\competency;
use core_competency\course_module_competency;

const COURSEID = 3;
const SECTION = 2;                    // «المستوى الثاني»
const EXISTING_COMPETENCY = 4;        // «ادخال البيانات في Excel»
const SKILL1 = 'إدخال البيانات وتنسيق الجداول';
const QCATNAME = 'اختبارات كفاءات Excel';

$QUIZZES = [
    [
        'skill' => 'الدوال والمعادلات', 'idnumber' => 'excel-functions',
        'name' => 'اختبار الدوال والمعادلات',
        'intro' => 'اختبار قصير من خمسة أسئلة. النجاح بنسبة 60% يُثبت مهارة «الدوال والمعادلات».',
        'questions' => [
            ['بأي رمز تبدأ كل معادلة في Excel؟', ['=', '#', '@', '&']],
            ['أي دالة تجمع القيم في النطاق A1:A10؟', ['SUM', 'AVERAGE', 'COUNT', 'MAX']],
            ['ماذا تُرجع الدالة AVERAGE؟', ['المتوسط الحسابي', 'أكبر قيمة', 'عدد الخلايا', 'المجموع']],
            ['أي دالة تختبر شرطاً وتعطي نتيجة حسب تحققه؟', ['IF', 'SUM', 'COUNT', 'MAX']],
            ['أي رمز يجعل مرجع الخلية ثابتاً عند النسخ؟', ['$', '%', '#', '!']],
        ],
    ],
    [
        'skill' => 'الفرز والتصفية والمخططات', 'idnumber' => 'excel-sort-filter-charts',
        'name' => 'اختبار الفرز والتصفية والمخططات',
        'intro' => 'اختبار قصير من خمسة أسئلة. النجاح بنسبة 60% يُثبت مهارة «الفرز والتصفية والمخططات».',
        'questions' => [
            ['أي أداة تعرض الصفوف التي تحقق شرطاً معيناً فقط؟', ['التصفية', 'الفرز', 'الدمج', 'تجميد الأجزاء']],
            ['لترتيب الأسماء أبجدياً من أ إلى ي نستخدم:', ['الفرز تصاعدياً', 'الفرز تنازلياً', 'التصفية', 'التنسيق الشرطي']],
            ['أي أداة تلخّص البيانات الكبيرة وتجمعها حسب الفئات؟', ['الجدول المحوري', 'المخطط الدائري', 'التصفية', 'الفرز']],
            ['أنسب مخطط لعرض نِسب أجزاء من الكل:', ['الدائري', 'الخطي', 'العمودي', 'المبعثر']],
            ['أنسب مخطط لعرض تغيّر المبيعات عبر الأشهر:', ['الخطي', 'الدائري', 'المبعثر', 'الحلقي']],
        ],
    ],
];

\core\session\manager::set_user(get_admin());
$oldfile = __DIR__ . '/competencies_old_values.json';
$state = file_exists($oldfile) ? json_decode(file_get_contents($oldfile), true) : null;
$coursectx = context_course::instance(COURSEID);

if (($argv[1] ?? '') === 'rollback') {
    if (!$state) {
        exit("Nothing to roll back.\n");
    }
    foreach ($state['created']['cmids'] ?? [] as $cmid) {
        if ($DB->record_exists('course_modules', ['id' => $cmid])) {
            course_delete_module($cmid);
            echo "quiz cm $cmid removed\n";
        }
    }
    foreach ($state['created']['questionids'] ?? [] as $qid) {
        if ($DB->record_exists('question', ['id' => $qid]) && !questions_in_use([$qid])) {
            question_delete_question($qid);
        }
    }
    foreach ($state['created']['competencyids'] ?? [] as $cid) {
        if (competency::record_exists($cid)) {
            api::remove_competency_from_course(COURSEID, $cid);
            api::delete_competency($cid);
            echo "competency $cid removed\n";
        }
    }
    $c = new competency(EXISTING_COMPETENCY);
    $c->set('shortname', $state['old_shortname']);
    api::update_competency($c->to_record());
    rebuild_course_cache(COURSEID, true);
    exit("Competencies rolled back (the empty question category «" . QCATNAME . "» is kept).\n");
}

if (!$state) {
    $state = ['saved_at' => date('c'), 'old_shortname' => (new competency(EXISTING_COMPETENCY))->get('shortname'),
        'created' => ['cmids' => [], 'questionids' => [], 'competencyids' => []]];
}
$save = function () use (&$state, $oldfile) {
    file_put_contents($oldfile, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
};
$save();

// 1. Existing competency: clearer name only.
$c1 = new competency(EXISTING_COMPETENCY);
if ($c1->get('shortname') !== SKILL1) {
    $c1->set('shortname', SKILL1);
    api::update_competency($c1->to_record());
    echo "competency renamed: " . SKILL1 . "\n";
}
$frameworkid = (int)$c1->get('competencyframeworkid');

// Question category in the course question bank.
$top = question_get_top_category($coursectx->id, true);
$qcat = $DB->get_record('question_categories', ['contextid' => $coursectx->id, 'name' => QCATNAME]);
if (!$qcat) {
    $manager = new \core_question\category_manager();
    $qcatid = $manager->add_category($top->id . ',' . $coursectx->id, QCATNAME, '');
    $qcat = $DB->get_record('question_categories', ['id' => $qcatid], '*', MUST_EXIST);
    echo "question category created\n";
}

$generator = new testing_data_generator();   // Moodle's module generator (also used by admin/tool/generator).

foreach ($QUIZZES as $q) {
    // 2. Competency.
    $comp = competency::get_record(['competencyframeworkid' => $frameworkid, 'idnumber' => $q['idnumber']]);
    if (!$comp) {
        $comp = api::create_competency((object)['shortname' => $q['skill'], 'idnumber' => $q['idnumber'],
            'competencyframeworkid' => $frameworkid, 'description' => '', 'descriptionformat' => FORMAT_HTML]);
        $state['created']['competencyids'][] = (int)$comp->get('id');
        $save();
        echo "competency created: {$q['skill']}\n";
    }
    api::add_competency_to_course(COURSEID, $comp->get('id'));

    // 3. Quiz (once).
    $cm = null;
    foreach (get_fast_modinfo(COURSEID)->get_instances_of('quiz') as $existing) {
        if ($existing->name === $q['name'] && !$existing->deletioninprogress) {
            $cm = $existing;
        }
    }
    if (!$cm) {
        $quiz = $generator->create_module('quiz', [
            'course' => COURSEID, 'section' => SECTION, 'name' => $q['name'],
            'intro' => '<p>' . $q['intro'] . '</p>', 'introformat' => FORMAT_HTML,
            'grade' => 10, 'gradepass' => 6, 'attempts' => 0, 'grademethod' => QUIZ_GRADEHIGHEST,
            'questionsperpage' => 1, 'shuffleanswers' => 1, 'preferredbehaviour' => 'deferredfeedback',
            'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionusegrade' => 1, 'completionpassgrade' => 1,
        ]);
        $state['created']['cmids'][] = (int)$quiz->cmid;
        $save();
        echo "quiz created: {$q['name']} (cm {$quiz->cmid})\n";

        // 4. Questions (single answer, first choice correct; answers shuffled in the quiz).
        foreach ($q['questions'] as $i => [$text, $choices]) {
            $question = (object)['qtype' => 'multichoice', 'category' => $qcat->id, 'createdby' => get_admin()->id,
                'idnumber' => null, 'status' => \core_question\local\bank\question_version_status::QUESTION_STATUS_READY];
            $form = (object)[
                'category' => $qcat->id,
                'name' => $q['name'] . ' - ' . ($i + 1),
                'questiontext' => ['text' => '<p>' . s($text) . '</p>', 'format' => FORMAT_HTML],
                'generalfeedback' => ['text' => '', 'format' => FORMAT_HTML],
                'defaultmark' => 1, 'penalty' => 0.3333333, 'noanswers' => 4, 'numhints' => 0,
                'status' => \core_question\local\bank\question_version_status::QUESTION_STATUS_READY,
                'single' => '1', 'shuffleanswers' => 1, 'answernumbering' => 'abc', 'showstandardinstruction' => 0,
                'correctfeedback' => ['text' => 'إجابة صحيحة.', 'format' => FORMAT_HTML],
                'partiallycorrectfeedback' => ['text' => '', 'format' => FORMAT_HTML],
                'incorrectfeedback' => ['text' => 'إجابة غير صحيحة.', 'format' => FORMAT_HTML],
                'shownumcorrect' => 0,
                'fraction' => ['1.0', '0.0', '0.0', '0.0'],
                'answer' => array_map(function ($t) { return ['text' => $t, 'format' => FORMAT_PLAIN]; }, $choices),
                'feedback' => array_fill(0, 4, ['text' => '', 'format' => FORMAT_HTML]),
            ];
            $saved = question_bank::get_qtype('multichoice')->save_question($question, $form);
            $state['created']['questionids'][] = (int)$saved->id;
            quiz_add_quiz_question($saved->id, $quiz, 0, 2);
        }
        $save();
        \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator()->recompute_quiz_sumgrades();
        echo "  5 questions added\n";
        $cmid = (int)$quiz->cmid;
    } else {
        $cmid = (int)$cm->id;
    }

    // 5. Link: passing the quiz (activity completion) completes the competency.
    api::add_competency_to_course_module($cmid, $comp->get('id'));
    $cmc = course_module_competency::get_record(['cmid' => $cmid, 'competencyid' => $comp->get('id')]);
    if ((int)$cmc->get('ruleoutcome') !== course_module_competency::OUTCOME_COMPLETE) {
        api::set_course_module_competency_ruleoutcome($cmc, course_module_competency::OUTCOME_COMPLETE);
    }
    echo "  linked: quiz cm $cmid -> «{$q['skill']}» (complete on activity completion)\n";
}
rebuild_course_cache(COURSEID, true);
echo "Excel competencies applied.\n";
