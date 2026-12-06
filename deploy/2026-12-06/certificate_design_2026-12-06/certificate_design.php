<?php
// Certificate redesign (mod_customcert API only; core and plugin code untouched).
//   php certificate_design.php build             -> Excel certificate (template 2): A4 landscape, new background, new elements
//   php certificate_design.php preview ID OUT    -> write a preview PDF of template ID (as admin) to OUT
//   php certificate_design.php sitetemplate      -> site template "قالب شهادة مِشكاة الأسباط" + certificate in AI Tools (course 4)
//   php certificate_design.php rollback          -> Excel certificate back to the old page/elements/background;
//                                                   AI Tools certificate hidden (site template kept, not used by anything)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/modlib.php');

use mod_customcert\template;
use mod_customcert\element_factory;

const TEMPLATEID = 2;                       // Excel certificate template
const AICOURSE = 4;                         // Artificial Intelligence Tools
const BG = 'C:/Moodle/branding/certificate_bg_a4_landscape.jpg';
const SITENAME = 'قالب شهادة مِشكاة الأسباط';
const CERTNAME = 'شهادة اتمام المقرر الدراسي';
$dir = __DIR__;
$json = "$dir/certificate_old_values.json";
$state = "$dir/certificate_new_ids.json";

\core\session\manager::set_user(get_admin());
$sys = context_system::instance();
$fs = get_file_storage();
$mode = $argv[1] ?? '';

function tpl(int $id): template { global $DB; return new template($DB->get_record('customcert_templates', ['id' => $id], '*', MUST_EXIST)); }
function save_state(array $s) { global $state; file_put_contents($state, json_encode($s + (file_exists($state) ? json_decode(file_get_contents($state), true) : []), JSON_PRETTY_PRINT)); }

if ($mode === 'preview') {
    $pdf = tpl((int)$argv[2])->generate_pdf(true, get_admin()->id, true);
    file_put_contents($argv[3], $pdf);
    exit("preview: " . strlen($pdf) . " bytes\n");
}

if ($mode === 'build') {
    if (!file_exists($json)) { exit("Old values not exported yet (certificate_old_values.json).\n"); }
    // 1. Background in the customcert shared image library (system context), like Site admin > Custom certificate > Upload image.
    $bgname = basename(BG);
    // Re-run: replace our own file(s) with the newest drawing (the .png was a first try, too heavy for the PDF).
    foreach (['certificate_bg_a4_landscape.png', $bgname] as $own) {
        if ($f = $fs->get_file($sys->id, 'mod_customcert', 'image', 0, '/', $own)) { $f->delete(); }
    }
    $bg = $fs->create_file_from_pathname(['contextid' => $sys->id, 'component' => 'mod_customcert', 'filearea' => 'image',
        'itemid' => 0, 'filepath' => '/', 'filename' => $bgname], BG);
    echo "background: $bgname (file id {$bg->get_id()})\n";

    // 2. Page: A4 landscape, no margins.
    $t = tpl(TEMPLATEID);
    $page = $DB->get_record('customcert_pages', ['templateid' => TEMPLATEID], '*', MUST_EXIST);
    $DB->update_record('customcert_pages', (object)['id' => $page->id, 'width' => 297, 'height' => 210,
        'leftmargin' => 0, 'rightmargin' => 0, 'timemodified' => time()]);

    // 3. Old elements out (saved in certificate_old_values.json), new ones in.
    foreach ($DB->get_records('customcert_elements', ['pageid' => $page->id]) as $e) { $t->delete_element($e->id); }

    $green = '#006039'; $gold = '#A37E2C'; $dark = '#333333'; $grey = '#555555';
    // Same steps as element::save_form_elements() (element data from the element's own save_unique_data()),
    // without the form-only parts: the image element's draft-area upload (it would empty the shared image area)
    // and the "show X/Y" setting gate (positions are normally set by dragging on the reposition page).
    $add = function (string $type, string $name, array $d) use ($page, $DB) {
        $data = (object)($d + ['font' => 'freeserif', 'fontsize' => 12, 'colour' => '#000000', 'posx' => 0, 'posy' => 0,
            'width' => 0, 'refpoint' => 0, 'alignment' => 'C']);
        $rec = (object)['element' => $type, 'pageid' => $page->id, 'name' => $name, 'data' => null,
            'font' => $data->font, 'fontsize' => $data->fontsize, 'colour' => $data->colour, 'posx' => $data->posx,
            'posy' => $data->posy, 'width' => $data->width, 'refpoint' => $data->refpoint, 'alignment' => $data->alignment];
        $el = element_factory::get_element_instance($rec);
        $rec->data = $el->save_unique_data($data);
        $rec->sequence = \mod_customcert\element_helper::get_element_sequence($page->id);
        $rec->timecreated = $rec->timemodified = time();
        $rec->id = $DB->insert_record('customcert_elements', $rec);
        \mod_customcert\event\element_created::create_from_element(element_factory::get_element_instance($rec))->trigger();
        echo "  + $type: $name\n";
    };
    $center = ['posx' => 48, 'width' => 201];       // a 200 mm wide box centred on the 297 mm page
    $add('bgimage', 'الخلفية', ['fileid' => $bg->get_id(), 'width' => 0, 'height' => 0]);
    $add('text', 'العنوان', $center + ['posy' => 44, 'font' => 'freeserifb', 'fontsize' => 34, 'colour' => $green, 'text' => 'شهادة إتمام مقرر']);
    $add('text', 'تمهيد', $center + ['posy' => 71, 'fontsize' => 15, 'colour' => $dark, 'text' => 'تُمنح هذه الشهادة إلى']);
    $add('studentname', 'اسم الطالب', $center + ['posy' => 82, 'font' => 'freeserifb', 'fontsize' => 28, 'colour' => $green]);
    $add('text', 'سبب المنح', $center + ['posy' => 106, 'fontsize' => 15, 'colour' => $dark, 'text' => 'تقديراً لإتمام متطلبات المقرر بنجاح:']);
    $add('coursename', 'اسم المقرر', $center + ['posy' => 116, 'font' => 'freeserifb', 'fontsize' => 24, 'colour' => $gold, 'coursenamedisplay' => 2]);
    $add('text', 'تمنيات', $center + ['posy' => 134, 'fontsize' => 13, 'colour' => $grey, 'text' => 'مع أطيب التمنيات بدوام التوفيق والنجاح']);
    $add('date', 'التاريخ', ['posx' => 35, 'width' => 50, 'posy' => 169, 'fontsize' => 13, 'colour' => $green,
        'dateitem' => -1, 'dateformat' => 3]);
    $add('text', 'عنوان التاريخ', ['posx' => 35, 'width' => 50, 'posy' => 180, 'fontsize' => 11, 'colour' => $grey, 'text' => 'التاريخ']);
    $add('text', 'عنوان التوقيع', ['posx' => 212, 'width' => 50, 'posy' => 180, 'fontsize' => 11, 'colour' => $grey, 'text' => 'توقيع المسؤول']);
    $add('qrcode', 'رمز QR', ['posx' => 24, 'posy' => 23, 'width' => 22, 'height' => 22, 'alignment' => 'L']);
    $add('text', 'عنوان رمز التحقق', ['posx' => 20, 'width' => 30, 'posy' => 46, 'fontsize' => 7, 'colour' => $grey, 'text' => 'رمز التحقق']);
    $add('code', 'رمز التحقق', ['posx' => 20, 'width' => 30, 'posy' => 50, 'fontsize' => 8, 'colour' => $dark]);
    exit("Excel certificate rebuilt.\n");
}

if ($mode === 'sitetemplate') {
    // Site template (Site admin > Custom certificate > Manage templates), copied from the Excel certificate.
    $site = $DB->get_record('customcert_templates', ['contextid' => $sys->id, 'name' => SITENAME]);
    $site = $site ? new template($site) : template::create(SITENAME, $sys->id);
    foreach ($DB->get_records('customcert_pages', ['templateid' => $site->get_id()]) as $p) { $site->delete_page($p->id, false); }
    tpl(TEMPLATEID)->copy_to_template($site);
    echo "site template: " . SITENAME . " (id {$site->get_id()})\n";
    save_state(['sitetemplateid' => $site->get_id()]);

    // Certificate in AI Tools, same settings as the Excel one, loaded from the site template.
    $course = get_course(AICOURSE);
    $existing = $DB->get_record('customcert', ['course' => AICOURSE, 'name' => CERTNAME]);
    if (!$existing) {
        $excel = $DB->get_record('customcert', ['templateid' => TEMPLATEID], '*', MUST_EXIST);
        $excelcm = get_coursemodule_from_instance('customcert', $excel->id);
        $mi = (object)['modulename' => 'customcert', 'module' => $DB->get_field('modules', 'id', ['name' => 'customcert']),
            'course' => AICOURSE, 'section' => 0, 'visible' => 1,
            'name' => CERTNAME, 'intro' => '', 'introformat' => FORMAT_HTML,
            'requiredtime' => $excel->requiredtime, 'emailstudents' => 0, 'emailteachers' => 0, 'emailothers' => '',
            'verifyany' => $excel->verifyany, 'deliveryoption' => $excel->deliveryoption, 'language' => $excel->language ?? '',
            'protection_print' => 0, 'protection_modify' => 0, 'protection_copy' => 0,
            'groupmode' => 0, 'cmidnumber' => '', 'completion' => $excelcm->completion ?? 0];
        $mi = add_moduleinfo($mi, $course);
        $existing = $DB->get_record('customcert', ['id' => $mi->instance], '*', MUST_EXIST);
        echo "AI Tools certificate created (cm {$mi->coursemodule}) in section 0\n";
    }
    $target = tpl($existing->templateid);
    foreach ($DB->get_records('customcert_pages', ['templateid' => $target->get_id()]) as $p) { $target->delete_page($p->id, false); }
    $site->copy_to_template($target);
    save_state(['aitemplateid' => $target->get_id(), 'aicertid' => $existing->id]);
    exit("AI Tools certificate loaded from the site template.\n");
}

if ($mode === 'rollback') {
    $old = json_decode(file_get_contents($json));
    $t = tpl(TEMPLATEID);
    $page = $DB->get_record('customcert_pages', ['templateid' => TEMPLATEID], '*', MUST_EXIST);
    $op = $old->pages[0];
    $DB->update_record('customcert_pages', (object)['id' => $page->id, 'width' => $op->width, 'height' => $op->height,
        'leftmargin' => $op->leftmargin, 'rightmargin' => $op->rightmargin, 'timemodified' => time()]);
    foreach ($DB->get_records('customcert_elements', ['pageid' => $page->id]) as $e) { $t->delete_element($e->id); }
    foreach ($old->elements as $e) {   // same way the plugin copies elements between templates
        $n = clone $e; unset($n->id); $n->pageid = $page->id; $n->timemodified = time();
        $DB->insert_record('customcert_elements', $n);
    }
    // The old background file was never removed (course context 52); nothing to restore there.
    if (file_exists($state) && ($s = json_decode(file_get_contents($state), true)) && !empty($s['aicertid'])) {
        $cm = get_coursemodule_from_instance('customcert', $s['aicertid']);
        if ($cm) { set_coursemodule_visible($cm->id, 0); echo "AI Tools certificate hidden (cm {$cm->id})\n"; }
    }
    exit("Excel certificate rolled back.\n");
}

exit("Usage: build | preview ID OUT | sitetemplate | rollback\n");
