<?php
// Arabic notes inside Additional HTML ("Before BODY is closed" = core additionalhtmlfooter).
// Under every <!-- MISHKAT ... START --> line it adds one comment: what the block does, when, which script owns it.
// Only the script FOLDER name is written (no server paths) because visitors can see page source.
// If a block's own script is re-run, its note disappears with the old block: just run this script again.
//   php html_comments.php            -> save old value (first run only) + add / refresh notes (safe to re-run)
//   php html_comments.php rollback   -> notes removed (blocks untouched)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const NOTE = '<!-- MISHKAT-NOTE ';
$oldfile = __DIR__ . '/html_comments_old_value.json';

const NOTES = [
    'ALL-CATEGORIES' => ['صفحة المقررات: يضيف خيار «الكل» أعلى قائمة التصنيفات', '2026-12-05', 'courses_page_2026-12-05 / all_option.php'],
    'COURSE-MORE' => ['صفحات التصنيفات: زر «التفاصيل والاشتراك» لكل مقرر يفتح صفحة وصف المقرر', '2026-12-05', 'courses_page_2026-12-05 / course_desc.php'],
    'SIGNUP' => ['صفحة حساب مشترك جديد: ترتيب الحقول، قائمة الدول، شروط كلمة المرور، تأكيدها، والبريد مرة واحدة', '2026-12-06', 'signup_form_2026-12-06 / signup_form.php'],
    'GUEST-BROWSE' => ['صفحة الدخول: زر «تصفّح الدورات مجاناً» يفتح قائمة الدورات مباشرة', '2026-12-06', 'login_guest_2026-12-06 / guest_button.php'],
    'HEADER-ONEBAR' => ['الشريط العلوي بسطر واحد: إخفاء الشريط الأخضر ونقل أيقونات المستخدم جنب البحث، ويبقى ثابتاً عند التمرير', '2026-12-06', 'header_onebar_2026-12-06 / header_onebar.php'],
    'COURSE-VIDEO-EVERYWHERE' => ['صفحة التسجيل بالمقرر: فيديو التعريف فوق الوصف (لا فيديو داخل المقرر)', '2026-12-07', 'course_video_everywhere_2026-12-07 / course_video_everywhere.php'],
    'SIGNUP-EYE' => ['صفحة التسجيل: علامة العين لإظهار/إخفاء كلمة المرور وتأكيدها', '2026-12-07', 'signup_eye_2026-12-07 / signup_eye.php'],
    'FEATURES-SAME-TAB' => ['الصفحة الرئيسية: مربعات «ما تقدّمه مِشكاة الأسباط» تفتح بنفس التبويب', '2026-12-07', 'features_same_tab_2026-12-07 / features_same_tab.php'],
    'HIDE-GRADE-BADGE' => ['شروط إكمال النشاط: إخفاء «الحصول على درجة» إذا ظهر «الحصول على درجة النجاح»', '2026-12-07', 'completion_labels_2026-12-07 / hide_grade_badge.php'],
    'PREFS-ADMIN-ONLY' => ['صفحة التفضيلات: إخفاء «المدونات» و«تفضيلات بنك المحتوى» و«تفضيلات المحرر» و«إعدادات حقيبة الظهر» عن غير الأدمن (والمدونات مقفولة بالصلاحيات أيضاً)', '2026-12-07', 'prefs_admin_only_2026-12-07 / prefs_admin_only.php'],
    'BACK-BUTTON' => ['زر «رجوع» أعلى الصفحات: داخل المقرر يرجع للمقرر، ومن المقرر إلى «مقرراتي»، وغيرها للصفحة السابقة', '2026-12-06 (تعديل 2026-12-07)', 'back_button_2026-12-06 / back_button.php'],
];

function strip_notes(string $html): string {
    return preg_replace('/\n?' . preg_quote(NOTE, '/') . '.*?-->/s', '', $html);
}

$footer = (string)$CFG->additionalhtmlfooter;

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_notes($footer));
    exit("Notes removed.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $footer],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$html = strip_notes($footer);
foreach (NOTES as $key => [$what, $date, $script]) {
    $start = "<!-- MISHKAT $key START -->";
    if (strpos($html, $start) === false) {
        echo "$key: block not found, skipped\n";
        continue;
    }
    $note = NOTE . "| الفائدة: $what | التاريخ: $date | السكربت: $script -->";
    $html = str_replace($start, $start . "\n" . $note, $html);
    echo "$key: note added\n";
}
// Any block without a note (added later) is reported so a note can be written for it.
preg_match_all('/<!-- MISHKAT ([A-Z-]+) START -->/', $html, $m);
foreach (array_diff($m[1], array_keys(NOTES)) as $k) {
    echo "$k: no note written for this block yet\n";
}
set_config('additionalhtmlfooter', $html);
echo "Done.\n";
