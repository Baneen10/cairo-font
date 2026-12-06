<?php
// Rating comments: admins/managers see all (with student names); a teacher sees only their own, anonymously.
require(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$teacherid = optional_param('teacherid', 0, PARAM_INT);
require_login(null, false);
$sysctx = context_system::instance();
$viewall = has_capability('local/mishkatrating:viewall', $sysctx);
if (!$viewall) {
    $teacherid = (int)$USER->id; // A teacher can only see their own ratings.
}

$PAGE->set_context($sysctx);
$PAGE->set_url(new moodle_url('/local/mishkatrating/comments.php', $teacherid ? ['teacherid' => $teacherid] : []));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('تقييمات التدريسيين');
$PAGE->set_heading($viewall ? 'تقييمات التدريسيين وتعليقات الطلبة' : 'تقييماتي وتعليقات الطلبة');

$params = [];
$where = 'r.rating BETWEEN 1 AND 5';
if ($teacherid) {
    $where .= ' AND r.teacherid = :teacherid';
    $params['teacherid'] = $teacherid;
}
$rows = $DB->get_records_sql("SELECT r.*, c.fullname AS coursename
                                FROM {local_mishkatrating} r
                                JOIN {course} c ON c.id = r.courseid
                               WHERE $where
                            ORDER BY r.timemodified DESC", $params, 0, 500);
$teacherids = array_unique(array_map(fn($r) => (int)$r->teacherid, $rows));
$stats = local_mishkatrating_stats($teacherid ? [$teacherid] : $teacherids);

echo $OUTPUT->header();
echo local_mishkatrating_css();
?>
<style>
    .mr-list { max-width: 900px; margin: 0 auto 30px; }
    .mr-item { background: #fff; border: 1px solid #e6e0d3; border-inline-start: 4px solid #0f5132; border-radius: 12px;
               padding: 14px 18px; margin: 0 0 12px; box-shadow: 0 2px 8px rgba(0,0,0,.04); }
    .mr-item .mr-top { display: flex; flex-wrap: wrap; gap: 6px 14px; align-items: center; color: #6b7280; font-size: 13px; }
    .mr-item .mr-top strong { color: #0f5132; font-size: 15px; }
    .mr-item .mr-gold { color: #c39237; font-size: 18px; letter-spacing: 1px; }
    .mr-item p { margin: 8px 0 0; white-space: pre-line; color: #333; }
    .mr-item .mr-nocomment { color: #9ca3af; font-style: italic; }
    .mr-summary { text-align: center; margin: 0 0 18px; }
</style>
<div class="mr-list">
<?php if ($teacherid && isset($stats[$teacherid])): ?>
    <div class="mr-summary"><?php echo local_mishkatrating_stars_html($stats[$teacherid]); ?></div>
<?php endif; ?>
<?php if (!$rows): ?>
    <div class="alert alert-info">لا توجد تقييمات بعد.</div>
<?php else: foreach ($rows as $r):
    $stars = str_repeat('★', (int)$r->rating) . str_repeat('☆', 5 - (int)$r->rating);
    $who = '';
    if ($viewall) {
        $t = core_user::get_user($r->teacherid);
        $s = core_user::get_user($r->userid);
        $who = 'الأستاذ: <strong>' . s($t ? fullname($t) : '-') . '</strong> · الطالب: ' . s($s ? fullname($s) : '-');
    }
?>
    <div class="mr-item">
        <div class="mr-top">
            <span class="mr-gold" aria-label="<?php echo (int)$r->rating; ?> من 5"><?php echo $stars; ?></span>
            <?php if ($who): ?><span><?php echo $who; ?></span><?php endif; ?>
            <span>المقرر: <?php echo s(format_string($r->coursename)); ?></span>
            <span><?php echo userdate($r->timemodified, '%d/%m/%Y'); ?></span>
        </div>
        <?php if (trim((string)$r->commenttext) !== ''): ?>
            <p><?php echo s($r->commenttext); ?></p>
        <?php else: ?>
            <p class="mr-nocomment">بدون تعليق</p>
        <?php endif; ?>
    </div>
<?php endforeach; endif; ?>
    <p style="text-align:center;margin-top:18px"><a class="mr-btn mr-btn-light" href="<?php echo (new moodle_url('/teachers.php'))->out(false); ?>">رجوع إلى التدريسيين</a></p>
</div>
<?php
echo $OUTPUT->footer();
