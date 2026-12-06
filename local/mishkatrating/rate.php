<?php
// Rate a teacher (students of the teacher's courses only): 1-5 stars + optional private comment.
require(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$teacherid = required_param('teacherid', PARAM_INT);
require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/login/index.php'));
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/local/mishkatrating/rate.php', ['teacherid' => $teacherid]));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('تقييم الأستاذ');

$back = new moodle_url('/teachers.php');
if (!local_mishkatrating_enabled()) {
    redirect($back, 'تقييم التدريسيين غير متاح حالياً.', null, \core\output\notification::NOTIFY_INFO);
}
$teacher = core_user::get_user($teacherid, '*', MUST_EXIST);
if ($teacher->deleted || $teacher->suspended) {
    redirect($back);
}
$teachername = fullname($teacher);
$PAGE->set_heading('تقييم الأستاذ: ' . $teachername);

$courses = local_mishkatrating_rateable_courses($teacherid, (int)$USER->id);
if (!$courses) {
    redirect($back, 'يمكن تقييم الأستاذ فقط من قِبل الطلبة المسجّلين في مقرراته.', null,
        \core\output\notification::NOTIFY_WARNING);
}
$courseid = optional_param('courseid', 0, PARAM_INT);
if (!isset($courses[$courseid])) {
    $courseid = (int)array_key_first($courses);
}
$key = ['teacherid' => $teacherid, 'courseid' => $courseid, 'userid' => $USER->id];
$existing = $DB->get_record('local_mishkatrating', $key);

$error = '';
if (data_submitted() && confirm_sesskey()) {
    $rating = optional_param('rating', 0, PARAM_INT);
    $text = trim(optional_param('commenttext', '', PARAM_TEXT));
    $text = core_text::substr($text, 0, 1000);
    if ($rating < 1 || $rating > 5) {
        $error = 'يرجى اختيار عدد النجوم (من 1 إلى 5).';
    } else {
        $now = time();
        if ($existing) {
            $existing->rating = $rating;
            $existing->commenttext = $text;
            $existing->timemodified = $now;
            $DB->update_record('local_mishkatrating', $existing);
        } else {
            $DB->insert_record('local_mishkatrating', (object)($key + [
                'rating' => $rating, 'commenttext' => $text, 'timecreated' => $now, 'timemodified' => $now]));
        }
        redirect($back, 'شكراً لك، تم حفظ تقييمك.', null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

$current = $existing ? (int)$existing->rating : 0;
$currenttext = $existing ? (string)$existing->commenttext : '';

echo $OUTPUT->header();
echo local_mishkatrating_css();
?>
<style>
    .mr-form { max-width: 620px; margin: 10px auto 30px; background: #fff; border: 1px solid #e6e0d3; border-top: 4px solid #0f5132;
               border-radius: 14px; padding: 26px 24px; box-shadow: 0 4px 14px rgba(0,0,0,.06); }
    .mr-form h3 { color: #0f5132; font-size: 18px; font-weight: 800; margin: 0 0 6px; }
    .mr-form .mr-hint { color: #6b7280; font-size: 14px; margin: 0 0 18px; }
    .mr-form label.mr-l { display: block; font-weight: 700; color: #0f5132; margin: 16px 0 6px; }
    .mr-form select, .mr-form textarea { width: 100%; border: 1px solid #ddd5c4; border-radius: 10px; padding: 8px 12px; }
    .mr-pick { display: inline-flex; flex-direction: row-reverse; gap: 4px; }
    .mr-pick input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .mr-pick label { font-size: 38px; line-height: 1; color: #e0d9c8; cursor: pointer; transition: color .1s ease; }
    .mr-pick input:checked ~ label, .mr-pick label:hover, .mr-pick label:hover ~ label { color: #c39237; }
    .mr-pick input:focus-visible + label { outline: 2px solid #0f5132; outline-offset: 2px; border-radius: 4px; }
    .mr-actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
    .mr-error { color: #b42318; font-weight: 700; margin-top: 8px; }
</style>
<div class="mr-form">
    <h3>كيف تقيّم تجربتك مع الأستاذ <?php echo s($teachername); ?>؟</h3>
    <p class="mr-hint">يظهر عدد النجوم للجميع ضمن معدّل الأستاذ دون اسمك. أمّا التعليق فيطّلع عليه الأستاذ (دون اسمك) وإدارة المنصة فقط.</p>

    <?php if (count($courses) > 1): ?>
    <form method="get" action="<?php echo $PAGE->url->out_omit_querystring(); ?>">
        <input type="hidden" name="teacherid" value="<?php echo (int)$teacherid; ?>">
        <label class="mr-l" for="mr-course">المقرر</label>
        <select id="mr-course" name="courseid" onchange="this.form.submit()">
            <?php foreach ($courses as $cid => $cname): ?>
                <option value="<?php echo (int)$cid; ?>" <?php echo $cid == $courseid ? 'selected' : ''; ?>><?php echo s($cname); ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php else: ?>
        <p class="mr-hint" style="margin:0">المقرر: <strong><?php echo s(reset($courses)); ?></strong></p>
    <?php endif; ?>

    <form method="post" action="<?php echo $PAGE->url->out(false); ?>">
        <input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
        <input type="hidden" name="courseid" value="<?php echo (int)$courseid; ?>">
        <span class="mr-l" style="display:block;font-weight:700;color:#0f5132;margin:16px 0 6px">التقييم</span>
        <div class="mr-pick" role="radiogroup" aria-label="التقييم من 1 إلى 5 نجوم">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="mr-r<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo $current == $i ? 'checked' : ''; ?>>
                <label for="mr-r<?php echo $i; ?>" title="<?php echo $i; ?> من 5">★</label>
            <?php endfor; ?>
        </div>
        <?php if ($error): ?><div class="mr-error"><?php echo s($error); ?></div><?php endif; ?>

        <label class="mr-l" for="mr-text">تعليقك (اختياري)</label>
        <textarea id="mr-text" name="commenttext" rows="4" maxlength="1000"
                  placeholder="اكتب ملاحظتك عن أسلوب الشرح والتعامل والمادة العلمية..."><?php echo s($currenttext); ?></textarea>

        <div class="mr-actions">
            <button type="submit" class="mr-btn"><?php echo $existing ? 'تحديث التقييم' : 'إرسال التقييم'; ?></button>
            <a class="mr-btn mr-btn-light" href="<?php echo $back->out(false); ?>">رجوع</a>
        </div>
    </form>
</div>
<?php
echo $OUTPUT->footer();
