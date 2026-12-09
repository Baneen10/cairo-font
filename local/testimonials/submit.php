<?php
// «شاركنا رأيك» - a logged-in student writes one testimonial per enrolled course.
require_once(__DIR__ . '/../../config.php');

use local_testimonials\api;
use local_testimonials\form\submit_form;

require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/login/index.php'));
}
$context = context_system::instance();
require_capability('local/testimonials:submit', $context);

$url = new moodle_url('/local/testimonials/submit.php');
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('submittitle', 'local_testimonials'));
$PAGE->set_heading(get_string('submittitle', 'local_testimonials'));

$home = new moodle_url('/');
if (!api::enabled()) {
    redirect($home, get_string('disabled', 'local_testimonials'), null, \core\output\notification::NOTIFY_INFO);
}

$courses = api::available_courses($USER->id);
$form = new submit_form($url, ['courses' => $courses]);

if ($form->is_cancelled()) {
    redirect($home);
}
if ($courses && ($data = $form->get_data())) {
    $now = time();
    $rec = (object) [
        'userid' => $USER->id,
        'courseid' => (int) $data->courseid,
        'rating' => max(1, min(5, (int) $data->rating)),
        'message' => trim($data->message),
        'status' => api::STATUS_PENDING,
        'pinned' => 0,
        'timecreated' => $now,
        'timemodified' => $now,
    ];
    $rec->id = $DB->insert_record('local_testimonials', $rec);
    // Bell notification to the admins / reviewers.
    api::notify_reviewers($rec);
    redirect($home, get_string('thanks', 'local_testimonials'), null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo html_writer::start_div('mtst-form', ['dir' => 'rtl']);
if (!$courses) {
    echo $OUTPUT->notification(get_string('nocourses', 'local_testimonials'), 'info');
    echo $OUTPUT->continue_button($home);
} else {
    $form->display();
}
echo html_writer::end_div();
echo $OUTPUT->footer();
