<?php
// Fix: passing a linked quiz rated the competency «غير متقن بعد», because the framework «مستوى كفاءة Excel» had
// «Not yet competent» as the DEFAULT scale value (the "complete the competency" outcome gives the default value).
//  1. Framework scale configuration: default value -> «Competent» (proficient). Competency API.
//  2. Students who had already completed a linked activity get the same evidence Moodle adds on completion
//     (api::add_evidence, ACTION_COMPLETE, 'evidence_coursemodulecompleted'), so their rating is redone.
//   php fix_scale.php            -> save old value (first run only) + apply (safe to re-run)
//   php fix_scale.php rollback   -> old scale configuration back (ratings already given stay; evidence is a log)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->libdir . '/completionlib.php');

use core_competency\api;
use core_competency\competency_framework;
use core_competency\course_module_competency;
use core_competency\evidence;

const COURSEID = 3;
$oldfile = __DIR__ . '/fix_scale_old_value.json';
\core\session\manager::set_user(get_admin());

$fwid = (int)$DB->get_field_sql("SELECT c.competencyframeworkid FROM {competency_coursecomp} cc
    JOIN {competency} c ON c.id = cc.competencyid WHERE cc.courseid = ?", [COURSEID], IGNORE_MULTIPLE);
$fw = new competency_framework($fwid);

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    $fw->set('scaleconfiguration', $old['scaleconfiguration']);
    api::update_framework($fw->to_record());
    exit("Framework scale configuration rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'frameworkid' => $fwid,
        'scaleconfiguration' => $fw->get('scaleconfiguration')], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "old value saved\n";
}

// 1. Default = the proficient value(s).
$config = json_decode($fw->get('scaleconfiguration'), true);
$changed = false;
foreach ($config as $i => $item) {
    if (!isset($item['id'])) {
        continue;   // first entry holds the scale id
    }
    $want = !empty($item['proficient']) ? 1 : 0;
    if ((int)$item['scaledefault'] !== $want) {
        $config[$i]['scaledefault'] = $want;
        $changed = true;
    }
}
if ($changed) {
    $fw->set('scaleconfiguration', json_encode($config));
    api::update_framework($fw->to_record());
    echo "framework default value -> proficient («Competent»)\n";
}

// 2. Redo the rating for students who already completed (or passed) a linked activity.
$modinfo = get_fast_modinfo(COURSEID);
$count = 0;
foreach ($modinfo->get_cms() as $cm) {
    foreach (course_module_competency::list_course_module_competencies($cm->id) as $cmc) {
        if ((int)$cmc->get('ruleoutcome') !== course_module_competency::OUTCOME_COMPLETE) {
            continue;
        }
        [$insql, $params] = $DB->get_in_or_equal([COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS], SQL_PARAMS_NAMED);
        $params['cmid'] = $cm->id;
        $users = $DB->get_fieldset_select('course_modules_completion', 'userid',
            "coursemoduleid = :cmid AND completionstate $insql", $params);
        foreach ($users as $userid) {
            api::add_evidence($userid, $cmc->get('competencyid'), $cm->context->id, evidence::ACTION_COMPLETE,
                'evidence_coursemodulecompleted', 'core_competency', $cm->name, false, $cm->url, null, null, null, true);
            $count++;
        }
    }
}
echo "ratings redone from completed activities: $count\n";
echo "Fix applied.\n";
