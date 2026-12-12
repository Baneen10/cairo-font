<?php
// 2026-12-12: public profile page of a lecturer (مدرّب/ة), as in her approved preview
// (previews/lecturer_profile_preview.html). Only for users holding the «مُحاضِر» role (shortname lecturer) in a course.
// The site admin fills in the information (?edit=1); lecturers have no permissions on the platform.
//   Title, degree, expertise: user preferences mishkat_lec_title / _degree / _expertise.
//   Position and department: the standard «القسم» field (also shown on «نخبة المحاضرين»).
//   Bio: the standard «الوصف» field, saved as plain text (also shown on «نخبة المحاضرين»).
// Rating comments are private in local_mishkatrating, so «آخر التعليقات» shows only to the admin and the lecturer.

require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/local/mishkatrating/lib.php');

$id = required_param('id', PARAM_INT);
$edit = optional_param('edit', 0, PARAM_BOOL);
$p = 'local_mishkatsettings';

$user = $DB->get_record('user', ['id' => $id, 'deleted' => 0, 'suspended' => 0]);
$courses = $user ? local_mishkatsettings_lecturer_courses($id) : null;
if (!$user || $courses === null) {
    redirect(new moodle_url('/teachers.php'));
}

$url = new moodle_url('/local/mishkatsettings/lecturer.php', ['id' => $id]);
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$fullname = fullname($user);
$PAGE->set_title($fullname);
$PAGE->set_heading(get_string('lec_pageheading', $p));
$PAGE->navbar->add(get_string('lec_teachers', $p), new moodle_url('/teachers.php'));
$PAGE->navbar->add($fullname);

$isadmin = is_siteadmin();
$prefs = ['title', 'degree', 'expertise'];

// Admin: save the information.
if ($isadmin && $edit && data_submitted() && confirm_sesskey()) {
    foreach ($prefs as $k) {
        $v = trim(optional_param($k, '', PARAM_TEXT));
        if ($v === '') {
            unset_user_preference('mishkat_lec_' . $k, $id);
        } else {
            set_user_preference('mishkat_lec_' . $k, core_text::substr($v, 0, 255), $id);
        }
    }
    $update = (object)[
        'id' => $id,
        'department' => core_text::substr(trim(optional_param('position', '', PARAM_TEXT)), 0, 255),
        'description' => trim(optional_param('bio', '', PARAM_TEXT)),
        'descriptionformat' => FORMAT_PLAIN,
    ];
    user_update_user($update, false, true);
    redirect($url, get_string('lec_saved', $p), null, \core\output\notification::NOTIFY_SUCCESS);
}

$info = [];
foreach ($prefs as $k) {
    $info[$k] = (string)get_user_preferences('mishkat_lec_' . $k, '', $id);
}
$usercontext = context_user::instance($id);
$bio = trim((string)$user->description) === '' ? ''
    : format_text($user->description, $user->descriptionformat, ['context' => $usercontext]);

echo $OUTPUT->header();
echo '<style>' . local_mishkatsettings_lecturer_css() . '</style>';
echo '<div class="mlp">';

if ($isadmin && $edit) {
    // Admin edit form.
    $field = function (string $name, string $label, string $value, string $hint = '') {
        return html_writer::div(
            html_writer::tag('label', $label, ['for' => 'mlp-' . $name])
            . html_writer::empty_tag('input', ['type' => 'text', 'name' => $name, 'id' => 'mlp-' . $name,
                'value' => $value, 'maxlength' => 255, 'class' => 'form-control'])
            . ($hint ? html_writer::tag('small', $hint) : ''), 'mlp-field');
    };
    $form = html_writer::tag('h2', get_string('lec_edit', $p) . ': ' . s($fullname));
    $form .= $field('title', get_string('lec_f_title', $p), $info['title'], get_string('lec_f_title_hint', $p));
    $form .= $field('position', get_string('lec_f_position', $p), (string)$user->department,
        get_string('lec_f_position_hint', $p));
    $form .= $field('degree', get_string('lec_f_degree', $p), $info['degree'], get_string('lec_f_degree_hint', $p));
    $form .= $field('expertise', get_string('lec_f_expertise', $p), $info['expertise'],
        get_string('lec_f_expertise_hint', $p));
    $form .= html_writer::div(
        html_writer::tag('label', get_string('lec_f_bio', $p), ['for' => 'mlp-bio'])
        . html_writer::tag('textarea', s(trim(html_to_text($user->description ?? '', 0, false))),
            ['name' => 'bio', 'id' => 'mlp-bio', 'rows' => 6, 'class' => 'form-control']), 'mlp-field');
    $form .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    $form .= html_writer::div(
        html_writer::tag('button', get_string('savechanges'), ['type' => 'submit', 'class' => 'mlp-btn fill'])
        . html_writer::link($url, get_string('cancel'), ['class' => 'mlp-btn']), 'mlp-btns');
    echo html_writer::tag('form', $form, ['method' => 'post', 'action' => new moodle_url($url, ['edit' => 1]),
        'class' => 'mlp-card mlp-form']);
    echo '</div>';
    echo $OUTPUT->footer();
    exit;
}

// Ratings.
$ratingson = local_mishkatrating_enabled();
$stat = $ratingson ? (local_mishkatrating_stats([$id])[$id] ?? null) : null;
$canrate = $ratingson && isloggedin() && !isguestuser() && local_mishkatrating_rateable_courses($id, (int)$USER->id);
$cancomments = $ratingson && isloggedin() && !isguestuser() && ($USER->id == $id
    || has_capability('local/mishkatrating:viewall', context_system::instance()));

// Hero card.
$picture = $OUTPUT->user_picture($user, ['size' => 110, 'link' => false, 'class' => 'mlp-avatar']);
$name = trim($info['title'] . ' ' . $fullname);
$hero = html_writer::tag('h1', s($name));
if (trim((string)$user->department) !== '') {
    $hero .= html_writer::div(s($user->department), 'mlp-title');
}
$meta = [];
if (!empty($user->country)) {
    $meta[] = '📍 ' . get_string($user->country, 'countries');
}
if ($info['degree'] !== '') {
    $meta[] = '🎓 ' . s($info['degree']);
}
$meta[] = '📚 ' . local_mishkatsettings_course_count(count($courses));
$hero .= html_writer::div(implode('', array_map(fn($m) => html_writer::span($m), $meta)), 'mlp-meta');
if ($ratingson) {
    $hero .= html_writer::div(local_mishkatsettings_stars($stat) . html_writer::span($stat
        ? get_string('lec_ratingof', $p, number_format($stat->avg, 1)) . ' · ' . local_mishkatrating_count_label($stat->count)
        : get_string('lec_noratings', $p)), 'mlp-meta mlp-rating');
}
$btns = '';
if ($canrate) {
    $btns .= html_writer::link(new moodle_url('/local/mishkatrating/rate.php', ['teacherid' => $id]),
        get_string('lec_rate', $p), ['class' => 'mlp-btn gold']);
}
if ($cancomments) {
    $btns .= html_writer::link(new moodle_url('/local/mishkatrating/comments.php', ['teacherid' => $id]),
        get_string('lec_comments', $p), ['class' => 'mlp-btn']);
}
if ($isadmin) {
    $btns .= html_writer::link(new moodle_url($url, ['edit' => 1]), get_string('lec_edit', $p), ['class' => 'mlp-btn fill']);
}
if ($btns !== '') {
    $hero .= html_writer::div($btns, 'mlp-btns');
}
echo html_writer::div($picture . html_writer::div($hero), 'mlp-card mlp-hero');

echo '<div class="mlp-grid">';

// Bio.
if ($bio !== '') {
    echo html_writer::div(html_writer::tag('h2', get_string('lec_bio', $p)) . html_writer::div($bio, 'mlp-bio'),
        'mlp-card mlp-full');
}

// Courses.
$list = '';
foreach ($courses as $c) {
    $ctx = context_course::instance($c->id);
    $img = '';
    foreach ((new core_course_list_element($c))->get_course_overviewfiles() as $file) {
        if ($file->is_valid_image()) {
            $img = moodle_url::make_pluginfile_url($file->get_contextid(), $file->get_component(), $file->get_filearea(),
                null, $file->get_filepath(), $file->get_filename())->out(false);
            break;
        }
    }
    $list .= html_writer::link(new moodle_url('/course/view.php', ['id' => $c->id]),
        html_writer::div('', 'mlp-img', $img ? ['style' => 'background-image:url("' . s($img) . '")'] : [])
        . html_writer::div(html_writer::tag('b', format_string($c->fullname, true, ['context' => $ctx]))
            . html_writer::tag('small', get_string('lec_viewcourse', $p) . ' ←')), ['class' => 'mlp-course']);
}
$tags = '';
foreach (preg_split('/\s*[,،]\s*/u', $info['expertise'], -1, PREG_SPLIT_NO_EMPTY) as $t) {
    $tags .= html_writer::span(s($t), 'mlp-tag');
}
// Two columns when both exist, otherwise the one card takes the full row.
$half = ($list !== '' && $tags !== '') ? '' : ' mlp-full';
if ($list !== '') {
    echo html_writer::div(html_writer::tag('h2', get_string('lec_courses', $p)) . $list, 'mlp-card' . $half);
}
if ($tags !== '') {
    echo html_writer::div(html_writer::tag('h2', get_string('lec_expertise', $p)) . html_writer::div($tags, 'mlp-tags'),
        'mlp-card' . $half);
}

// Rating distribution + latest comments (comments only for the admin and the lecturer: they are private).
$comments = '';
if ($cancomments) {
    $rows = $DB->get_records_select('local_mishkatrating', "teacherid = :t AND commenttext IS NOT NULL AND commenttext <> ''",
        ['t' => $id], 'timecreated DESC', 'id, commenttext, timecreated', 0, 2);
    foreach ($rows as $r) {
        $comments .= html_writer::div(s($r->commenttext)
            . html_writer::tag('small', get_string('lec_member', $p) . ' · ' . userdate($r->timecreated,
                get_string('strftimedatefullshort', 'langconfig'))), 'mlp-comment');
    }
}
if ($ratingson) {
    $counts = array_fill(1, 5, 0);
    foreach ($DB->get_records_sql("SELECT rating, COUNT(1) AS cnt FROM {local_mishkatrating}
                                    WHERE teacherid = :t AND rating BETWEEN 1 AND 5 GROUP BY rating", ['t' => $id]) as $r) {
        $counts[(int)$r->rating] = (int)$r->cnt;
    }
    $total = array_sum($counts);
    $bars = '';
    for ($i = 5; $i >= 1; $i--) {
        $pct = $total ? round($counts[$i] / $total * 100) : 0;
        $bars .= html_writer::div($i . html_writer::div(html_writer::tag('i', '', ['style' => 'width:' . $pct . '%']), 'mlp-bar')
            . $counts[$i], 'mlp-rate-row');
    }
    $summary = html_writer::div(html_writer::div($stat ? number_format($stat->avg, 1) : '—', 'mlp-big')
        . local_mishkatsettings_stars($stat)
        . html_writer::tag('small', $stat ? local_mishkatrating_count_label($stat->count) : get_string('lec_noratings', $p)));
    echo html_writer::div(html_writer::tag('h2', get_string('lec_ratings', $p))
        . html_writer::div($summary . html_writer::div($bars, 'mlp-bars'), 'mlp-dist'),
        'mlp-card' . ($comments !== '' ? '' : ' mlp-full'));
}
if ($comments !== '') {
    echo html_writer::div(html_writer::tag('h2', get_string('lec_latest', $p)) . $comments, 'mlp-card');
}

echo '</div></div>';
echo $OUTPUT->footer();

/**
 * Visible courses where the user holds the «مُحاضِر» role, or null when the user is not a lecturer at all.
 * @return stdClass[]|null
 */
function local_mishkatsettings_lecturer_courses(int $userid): ?array {
    global $DB;
    $rows = $DB->get_records_sql("SELECT DISTINCT c.id, c.fullname, c.visible
                                    FROM {role_assignments} ra
                                    JOIN {role} r ON r.id = ra.roleid AND r.shortname = 'lecturer'
                                    JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = :lvl
                                    JOIN {course} c ON c.id = ctx.instanceid
                                   WHERE ra.userid = :u AND c.id <> :site
                                ORDER BY c.fullname", ['lvl' => CONTEXT_COURSE, 'u' => $userid, 'site' => SITEID]);
    if (!$rows) {
        return null;
    }
    return array_filter($rows, fn($c) => $c->visible);
}

/** «مقرر واحد», «مقرران», «3 مقررات», «12 مقرراً». */
function local_mishkatsettings_course_count(int $n): string {
    if ($n == 1) {
        return 'مقرر واحد';
    } else if ($n == 2) {
        return 'مقرران';
    } else if ($n >= 3 && $n <= 10) {
        return $n . ' مقررات';
    }
    return $n . ' مقرراً';
}

/** Gold stars with a partial fill (from local_mishkatrating). */
function local_mishkatsettings_stars(?object $stat): string {
    $pct = $stat && $stat->count ? max(0, min(100, $stat->avg / 5 * 100)) : 0;
    return '<span class="mlp-stars" aria-hidden="true">★★★★★<span style="width:' . $pct . '%">★★★★★</span></span>';
}

/** Page CSS, the same as the preview. */
function local_mishkatsettings_lecturer_css(): string {
    return '
.mlp { max-width: 1000px; margin: 0 auto; color: #26361d; }
.mlp-card { background: #fff; border: 1px solid #e3e9dd; border-radius: 16px; padding: 18px 20px; box-shadow: 0 2px 10px rgba(15,81,50,.07); }
.mlp-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 16px; margin-top: 16px; }
.mlp-full { grid-column: 1 / -1; }
.mlp-hero { display: flex; gap: 20px; align-items: center; flex-wrap: wrap; border-top: 4px solid #c39237; background: #eaf3de; }
.mlp-hero .mlp-avatar, .mlp-hero .userinitials { width: 110px; height: 110px; border-radius: 50%; margin: 0; border: 3px solid #fff; box-shadow: 0 0 0 2px #c39237; object-fit: cover; }
.mlp-hero .userinitials { display: grid; place-items: center; background: #dfe8d6; color: #0f5132; font-size: 2.2rem; font-weight: 700; }
.mlp-hero h1 { margin: 0; font-size: 1.6rem; color: #0f5132; font-weight: 700; }
.mlp-title { color: #8a6420; font-weight: 700; margin: 4px 0; }
.mlp-meta { color: #5c6b55; font-size: .9rem; display: flex; gap: 14px; flex-wrap: wrap; align-items: center; }
.mlp-rating { margin-top: 6px; }
.mlp-stars { position: relative; display: inline-block; color: #e0d9c8; font-size: 1.1rem; letter-spacing: 2px; line-height: 1; }
.mlp-stars span { position: absolute; inset-inline-start: 0; top: 0; overflow: hidden; white-space: nowrap; color: #c39237; }
.mlp-btns { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
.mlp a.mlp-btn, .mlp button.mlp-btn { border-radius: 999px; padding: 7px 16px; font-size: .88rem; font-weight: 700; border: 1px solid #b5d99c; color: #0f5132; background: #fff; text-decoration: none; }
.mlp a.mlp-btn.fill, .mlp button.mlp-btn.fill { background: #0f5132; color: #fff; border-color: #0f5132; }
.mlp a.mlp-btn.gold { background: #c39237; color: #fff; border-color: #c39237; }
.mlp h2 { margin: 0 0 10px; font-size: 1.1rem; color: #0f5132; font-weight: 700; }
.mlp-bio { line-height: 1.9; color: #3b4a33; }
.mlp-tags { display: flex; gap: 8px; flex-wrap: wrap; }
.mlp-tag { background: #f1f6ec; border: 1px solid #dbe7d0; border-radius: 999px; padding: 4px 12px; font-size: .85rem; }
.mlp a.mlp-course { display: flex; gap: 12px; align-items: center; padding: 10px 0; border-bottom: 1px solid #eef2ea; color: inherit; text-decoration: none; }
.mlp a.mlp-course:last-child { border-bottom: 0; }
.mlp-img { width: 64px; height: 44px; border-radius: 8px; background: linear-gradient(135deg, #0f5132, #3d7a4f) center / cover; flex: none; }
.mlp-course b { display: block; }
.mlp-course small { color: #6c7a63; }
.mlp-dist { display: flex; gap: 18px; align-items: center; }
.mlp-bars { flex: 1; }
.mlp-rate-row { display: flex; align-items: center; gap: 10px; margin: 4px 0; font-size: .88rem; }
.mlp-bar { flex: 1; height: 8px; background: #eef2ea; border-radius: 99px; overflow: hidden; }
.mlp-bar i { display: block; height: 100%; background: #c39237; }
.mlp-big { font-size: 2.2rem; font-weight: 800; color: #0f5132; }
.mlp-comment { background: #fbfcfa; border: 1px solid #e3e9dd; border-radius: 12px; padding: 10px 12px; margin-top: 8px; font-size: .9rem; }
.mlp-comment small { color: #8a9681; display: block; margin-top: 4px; }
.mlp-form h2 { margin-bottom: 14px; }
.mlp-field { margin-bottom: 14px; }
.mlp-field label { display: block; font-weight: 700; color: #0f5132; margin-bottom: 4px; }
.mlp-field small { color: #6c7a63; }
@media (max-width: 760px) { .mlp-grid { grid-template-columns: 1fr; } .mlp-hero { justify-content: center; text-align: center; } .mlp-hero .mlp-meta, .mlp-hero .mlp-btns { justify-content: center; } }
html[data-mtheme="dark"] .mlp { color: #d9e2d3; }
html[data-mtheme="dark"] .mlp-card { background: #16201a; border-color: #2a3a2f; }
html[data-mtheme="dark"] .mlp-hero { background: #1a241d; border-top-color: #c39237; }
html[data-mtheme="dark"] .mlp h2, html[data-mtheme="dark"] .mlp-hero h1, html[data-mtheme="dark"] .mlp-big { color: #e6c76a; }
html[data-mtheme="dark"] .mlp-bio, html[data-mtheme="dark"] .mlp-meta { color: #c3cdbd; }
html[data-mtheme="dark"] .mlp-tag, html[data-mtheme="dark"] .mlp-comment { background: #1e2a22; border-color: #2f4034; }
html[data-mtheme="dark"] .mlp a.mlp-btn:not(.fill):not(.gold) { background: #1e2a22; color: #d9e2d3; border-color: #3a5040; }
';
}
