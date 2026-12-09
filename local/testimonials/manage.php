<?php
// Admin review of student testimonials: publish, reject, hide, pin. The student's text is never edited.
require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_testimonials\api;

admin_externalpage_setup('local_testimonials_manage');
$context = context_system::instance();
require_capability('local/testimonials:manage', $context);

$tab = optional_param('tab', 'pending', PARAM_ALPHA);
$tabs = ['pending' => api::STATUS_PENDING, 'published' => api::STATUS_PUBLISHED, 'rejected' => api::STATUS_REJECTED];
if (!isset($tabs[$tab])) {
    $tab = 'pending';
}
$baseurl = new moodle_url('/local/testimonials/manage.php', ['tab' => $tab]);
$PAGE->set_url($baseurl);

// Actions (sesskey protected).
$action = optional_param('action', '', PARAM_ALPHA);
if ($action !== '') {
    require_sesskey();
    $id = required_param('id', PARAM_INT);
    $rec = $DB->get_record('local_testimonials', ['id' => $id], '*', MUST_EXIST);
    $upd = (object) ['id' => $rec->id, 'reviewerid' => $USER->id];
    switch ($action) {
        case 'publish':
            $upd->status = api::STATUS_PUBLISHED;
            $upd->timemodified = time(); // Newest published shows first.
            break;
        case 'reject':
        case 'hide':
            $upd->status = api::STATUS_REJECTED;
            $upd->pinned = 0;
            break;
        case 'pin':
            if ($rec->status != api::STATUS_PUBLISHED) {
                throw new moodle_exception('invalidaction');
            }
            $upd->pinned = 1;
            break;
        case 'unpin':
            $upd->pinned = 0;
            break;
        default:
            throw new moodle_exception('invalidaction');
    }
    $DB->update_record('local_testimonials', $upd);
    redirect($baseurl, get_string('done', 'local_testimonials'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$p = 'local_testimonials';
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('managetitle', $p));

// Tabs with counts.
$counts = $DB->get_records_sql_menu("SELECT status, COUNT(1) FROM {local_testimonials} GROUP BY status");
$tabrow = [];
foreach ($tabs as $key => $status) {
    $tabrow[] = new tabobject($key, new moodle_url('/local/testimonials/manage.php', ['tab' => $key]),
        get_string('tab' . $key, $p, (int) ($counts[$status] ?? 0)));
}
echo $OUTPUT->tabtree($tabrow, $tab);

$ufields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
$rows = $DB->get_records_sql(
    "SELECT t.*, c.fullname AS coursename, $ufields
       FROM {local_testimonials} t
  LEFT JOIN {user} u ON u.id = t.userid
  LEFT JOIN {course} c ON c.id = t.courseid
      WHERE t.status = :status
   ORDER BY t.pinned DESC, t.timemodified DESC, t.id DESC",
    ['status' => $tabs[$tab]]
);

$statuslabel = [
    api::STATUS_PENDING => ['statuspending', 'mtst-st-p'],
    api::STATUS_PUBLISHED => ['statuspublished', 'mtst-st-a'],
    api::STATUS_REJECTED => ['statusrejected', 'mtst-st-r'],
];
$link = function (string $action, int $id, string $class) use ($baseurl, $OUTPUT, $p) {
    $url = new moodle_url($baseurl, ['action' => $action, 'id' => $id, 'sesskey' => sesskey()]);
    return html_writer::link($url, get_string('act' . $action, $p), ['class' => 'mtst-act ' . $class]);
};

echo html_writer::start_div('mtst-manage', ['dir' => 'rtl']);
if (!$rows) {
    echo $OUTPUT->notification(get_string('nothinghere', $p), 'info');
} else {
    $table = new html_table();
    $table->attributes['class'] = 'generaltable mtst-table';
    $table->head = [get_string('colstudent', $p), get_string('course', $p), get_string('rating', $p),
        get_string('message', $p), get_string('coldate', $p), get_string('colstatus', $p), get_string('colaction', $p)];
    foreach ($rows as $r) {
        [$skey, $sclass] = $statuslabel[$r->status];
        $status = html_writer::span(get_string($skey, $p), 'mtst-st ' . $sclass);
        if ($r->pinned) {
            $status .= ' ' . html_writer::span(get_string('pinnedbadge', $p), 'mtst-st mtst-st-pin');
        }
        $acts = '';
        if ($r->status == api::STATUS_PENDING) {
            $acts = $link('publish', $r->id, 'ok') . $link('reject', $r->id, 'no');
        } else if ($r->status == api::STATUS_PUBLISHED) {
            $acts = ($r->pinned ? $link('unpin', $r->id, 'pin') : $link('pin', $r->id, 'pin')) . $link('hide', $r->id, 'no');
        } else {
            $acts = $link('publish', $r->id, 'ok');
        }
        $student = isset($r->firstname) ? fullname($r) : '-';
        $student = html_writer::link(new moodle_url('/user/profile.php', ['id' => $r->userid]), $student);
        $table->data[] = [
            $student,
            $r->coursename !== null ? format_string($r->coursename) : '-',
            api::stars((int) $r->rating),
            nl2br(s($r->message)),
            userdate($r->timecreated, get_string('strftimedatefullshort', 'core_langconfig')),
            $status,
            $acts,
        ];
    }
    echo html_writer::table($table);
}
echo html_writer::tag('p', get_string('managenote', $p, api::frontcount()), ['class' => 'mtst-hint']);
echo html_writer::end_div();
echo $OUTPUT->footer();
