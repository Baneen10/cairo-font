<?php
require_once(__DIR__ . '/config.php');
require_once($CFG->libdir . '/filelib.php');

$PAGE->set_url(new moodle_url('/featured_courses.php'));

// (2026-12-09) الصفحة متاحة للجميع حتى الزائر غير المسجّل (رابط «مجالات متجددة» في التذييل وبطاقة الصفحة الرئيسية)،
// مثل teachers.php. إذا فُعّل "إجبار تسجيل الدخول" في إعدادات الموقع تبقى الصفحة للمسجّلين فقط.
// الزائر يرى صفحة التفاصيل والاشتراك لكل مقرر، لا محتوى المقرر.
// النسخة الأصلية: C:\Moodle\backups\featured_open_2026-12-09\featured_courses.php.original
if (!empty($CFG->forcelogin)) {
    require_login(null, true);
}
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('مجالات متجددة تواكب العصر');
$PAGE->set_heading('برامج ومناهج أكاديمية تحدث دورياً');

// كل المقررات الظاهرة، بترتيبها في إدارة المقررات (المقرر الجديد يظهر تلقائياً).
$courses = $DB->get_records_select('course', 'id <> :siteid AND visible = 1', ['siteid' => SITEID], 'sortorder ASC');

/**
 * النبذة فقط من وصف المقرر: فقرة mc-intro من القالب الموحّد، وإلا أول نص في الوصف.
 */
function mishkat_course_intro(stdClass $course): string {
    $context = context_course::instance($course->id);
    $summary = file_rewrite_pluginfile_urls($course->summary, 'pluginfile.php', $context->id, 'course', 'summary', null);
    if (preg_match('~<p[^>]*class="[^"]*mc-intro[^"]*"[^>]*>(.*?)</p>~su', $summary, $m)) {
        $summary = $m[1];
    }
    $text = trim(preg_replace('~\s+~u', ' ', html_to_text(format_text($summary, $course->summaryformat,
        ['context' => $context]), 0, false)));
    return $text !== '' ? $text : 'منهج أكاديمي متجدد يغطي أحدث المهارات والمعارف المطلوبة في سوق العمل.';
}

echo $OUTPUT->header();
?>

<style>
    .mfc { padding: 8px 0 24px; }
    .mfc-sub { color: #5b6470; font-size: 1rem; margin: -6px 0 22px; }
    .mfc-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 24px;
    }
    .mfc-card {
        display: flex; flex-direction: column;
        background: #fff; border: 1px solid #ece7dc; border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 10px rgba(15, 81, 50, .06);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .mfc-card:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(15, 81, 50, .12); }
    .mfc-img { aspect-ratio: 16 / 9; background: #f3f1ec; overflow: hidden; }
    .mfc-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .mfc-body { display: flex; flex-direction: column; gap: 10px; padding: 18px 20px 20px; flex: 1; }
    .mfc-cat {
        align-self: flex-start; background: #f6efe0; color: #8a6a22; font-size: .8rem; font-weight: 700;
        padding: 3px 12px; border-radius: 999px;
    }
    .mfc-title { margin: 0; font-size: 1.15rem; font-weight: 700; line-height: 1.5; color: #1f2937; }
    .mfc-title a { color: inherit; text-decoration: none; }
    .mfc-title a:hover { color: #0f5132; }
    .mfc-intro {
        margin: 0; color: #4b5563; font-size: .92rem; line-height: 1.8;
        display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
    }
    .mfc-teacher { color: #6b7280; font-size: .85rem; margin-top: auto; padding-top: 6px; border-top: 1px solid #f0ece3; }
    .mfc-teacher strong { color: #0f5132; font-weight: 600; }
    .mfc-btn {
        display: block; text-align: center; background: #0f5132; color: #fff !important; border-radius: 10px;
        padding: 10px 16px; font-weight: 700; text-decoration: none !important; transition: background-color .2s ease;
    }
    .mfc-btn:hover { background: #c39237; }
    .mfc-btn.is-enrolled { background: #fff; color: #0f5132 !important; border: 2px solid #0f5132; }
    .mfc-btn.is-enrolled:hover { background: #0f5132; color: #fff !important; }
    @media (max-width: 576px) { .mfc-grid { grid-template-columns: 1fr; } .mfc-body { padding: 16px; } }
</style>

<div class="mfc">
    <p class="mfc-sub">مقررات مختارة بعناية، تُحدَّث محتوياتها باستمرار لتواكب سوق العمل.</p>
    <?php if (empty($courses)): ?>
        <div class="alert alert-info">سيتم الإعلان عن المقررات قريباً.</div>
    <?php else: ?>
        <div class="mfc-grid">
            <?php foreach ($courses as $course):
                $context = context_course::instance($course->id);
                $name = format_string($course->fullname, true, ['context' => $context]);

                // صورة المقرر بالدالة الرسمية، وإلا صورة Moodle التلقائية المزخرفة.
                $image = \core_course\external\course_summary_exporter::get_course_image($course)
                    ?: $OUTPUT->get_generated_image_for_id($course->id);

                $category = core_course_category::get($course->category, IGNORE_MISSING, true);
                $catname = $category ? $category->get_formatted_name() : '';

                // اسم المحاضر (جهات اتصال المقرر في إعدادات الموقع).
                $teachers = [];
                foreach ((new core_course_list_element($course))->get_course_contacts() as $contact) {
                    $teachers[] = $contact['username'];
                }

                // المشترك (أو من يدير المقرر) يدخل مباشرة، والباقي يرى التفاصيل والاشتراك.
                $enrolled = isloggedin() && !isguestuser()
                    && (is_enrolled($context, null, '', true) || has_capability('moodle/course:update', $context));
                $url = $enrolled ? new moodle_url('/course/view.php', ['id' => $course->id])
                    : new moodle_url('/course/info.php', ['id' => $course->id]);
            ?>
                <article class="mfc-card">
                    <a class="mfc-img" href="<?php echo $url; ?>" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo s($image); ?>" alt="" loading="lazy">
                    </a>
                    <div class="mfc-body">
                        <?php if ($catname !== ''): ?><span class="mfc-cat"><?php echo $catname; ?></span><?php endif; ?>
                        <h3 class="mfc-title"><a href="<?php echo $url; ?>"><?php echo $name; ?></a></h3>
                        <p class="mfc-intro"><?php echo s(mishkat_course_intro($course)); ?></p>
                        <?php if ($teachers): ?>
                            <div class="mfc-teacher">المحاضر: <strong><?php echo implode('، ', $teachers); ?></strong></div>
                        <?php endif; ?>
                        <a class="mfc-btn<?php echo $enrolled ? ' is-enrolled' : ''; ?>" href="<?php echo $url; ?>">
                            <?php echo $enrolled ? 'دخول المقرّر' : 'التفاصيل والاشتراك'; ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
echo $OUTPUT->footer();
