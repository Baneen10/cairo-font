<?php
// Course descriptions - one tidy template (Modern Standard Arabic, brand colours from Custom CSS).
// Official APIs only: update_course(), set_config(). Core and theme files untouched.
//   php course_desc.php            -> save old values (first run only) + apply (safe to re-run)
//   php course_desc.php rollback   -> old descriptions back, CSS block + footer script removed
// Changes:
//   1. course 3 (Excel) and 4 (AI Tools) summary -> template (C:\Moodle\branding\course_description_template.html),
//      missing info written as "يُحدَّد لاحقاً" (the courses are examples for now)
//   2. Custom CSS block "MISHKAT COURSE DESC": template look; on category pages only the intro is shown
//   3. core additionalhtmlfooter block <!-- MISHKAT COURSE-MORE -->: on category pages each course gets a
//      "التفاصيل والاشتراك" button -> /course/info.php?id=N (public course info page, no course content)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');

const CSS_START = '/* ===== MISHKAT COURSE DESC - START ===== */';
const CSS_END = '/* ===== MISHKAT COURSE DESC - END ===== */';
const JS_START = '<!-- MISHKAT COURSE-MORE START -->';
const JS_END = '<!-- MISHKAT COURSE-MORE END -->';
$oldfile = __DIR__ . '/course_desc_old_values.json';
\core\session\manager::set_user(get_admin());

function strip_css(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
function strip_js(string $html): string {
    return preg_replace('/\n?' . preg_quote(JS_START, '/') . '.*?' . preg_quote(JS_END, '/') . '\n?/s', '', $html);
}
function desc(string $intro, array $learn): string {
    $later = 'يُحدَّد لاحقاً';
    $li = implode("\n", array_map(fn($x) => "<li>$x</li>", $learn));
    return <<<HTML
<div class="mishkat-course">
<p class="mc-intro">$intro</p>
<div class="mc-details">
<h4 class="mc-h">ماذا ستتعلّم؟</h4>
<ul class="mc-learn">
$li
</ul>
<ul class="mc-meta">
<li><strong>المدة:</strong> $later</li>
<li><strong>عدد الدروس:</strong> $later</li>
<li><strong>الشهادة:</strong> موثّقة من كلية الأسباط الجامعة</li>
</ul>
<p class="mc-price">سعر الاشتراك: <strong>25,000</strong> دينار عراقي</p>
<h4 class="mc-h">طريقة الاشتراك</h4>
<ol class="mc-steps">
<li>حوِّل مبلغ الاشتراك عبر إحدى الطريقتين: زين كاش <strong>($later)</strong> أو كي كارد <strong>($later)</strong>.</li>
<li>أرسل صورة وصل التحويل من خلال الزر أدناه.</li>
<li>يُفعَّل اشتراكك في المقرر بعد التحقق من الوصل.</li>
</ol>
<p class="mc-actions"><a class="mc-btn" href="https://forms.gle/9pVJnkLeEL6fHKMT8" target="_blank" rel="noopener">أرسل وصل الدفع</a></p>
<p class="mc-help">للاستفسار: 07779359404</p>
</div>
</div>
HTML;
}

$new = [
    3 => desc('يُعدّ برنامج Excel من أكثر المهارات طلباً في سوق العمل، ويهدف هذا المقرر إلى تمكين المتدرّب من تنظيم البيانات وتحليلها وإعداد التقارير بكفاءة.', [
        'إنشاء الجداول وتنسيقها وتنظيم البيانات',
        'استخدام الدوال والمعادلات الأكثر شيوعاً',
        'فرز البيانات وتصفيتها والجداول المحورية',
        'إنشاء المخططات البيانية وإعداد التقارير',
    ]),
    4 => desc('يعرّف هذا المقرر المتدرّب بأدوات الذكاء الاصطناعي وتطبيقاتها في التعليم والبحث العلمي والعمل المهني، مع التركيز على الاستخدام العملي والأخلاقي.', [
        'كتابة أوامر احترافية لأدوات المحادثة الذكية مثل ChatGPT وClaude',
        'إعداد البحوث والتقارير والعروض التقديمية بمساعدة الذكاء الاصطناعي',
        'توليد الصور والتصاميم بالأدوات الذكية',
        'تحليل البيانات ودعم اتخاذ القرار',
        'الاستخدام الأخلاقي والآمن للذكاء الاصطناعي',
    ]),
];

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    foreach ($old['summaries'] as $id => $s) {
        update_course((object)['id' => (int)$id, 'summary' => $s['summary'], 'summaryformat' => $s['summaryformat']]);
    }
    set_config('customcss', strip_css((string)get_config('theme_academi', 'customcss')), 'theme_academi');
    set_config('additionalhtmlfooter', strip_js((string)$CFG->additionalhtmlfooter));
    theme_reset_all_caches();
    exit("Course descriptions rolled back.\n");
}

if (!file_exists($oldfile)) {
    $save = ['saved_at' => date('c'), 'summaries' => []];
    foreach (array_keys($new) as $id) {
        $c = $DB->get_record('course', ['id' => $id], 'id, summary, summaryformat', MUST_EXIST);
        $save['summaries'][$id] = ['summary' => $c->summary, 'summaryformat' => $c->summaryformat];
    }
    file_put_contents($oldfile, json_encode($save, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Descriptions.
foreach ($new as $id => $html) {
    update_course((object)['id' => $id, 'summary' => $html, 'summaryformat' => FORMAT_HTML]);
    echo "course $id description updated\n";
}

// 2. CSS.
$css = <<<'CSS'
/* Course description template (class mishkat-course) - all pages */
.mishkat-course { line-height: 1.9; color: #333; }
.mishkat-course .mc-intro { font-size: 16px; margin: 0 0 12px; }
.mishkat-course .mc-h { color: #0f5132; font-size: 18px; font-weight: 800; margin: 20px 0 8px; }
.mishkat-course .mc-learn, .mishkat-course .mc-steps { padding-inline-start: 22px; margin: 0; }
.mishkat-course .mc-learn li::marker, .mishkat-course .mc-steps li::marker { color: #c39237; font-weight: 700; }
.mishkat-course .mc-meta { list-style: none; padding: 0; margin: 16px 0 6px; display: flex; flex-wrap: wrap; gap: 8px; }
.mishkat-course .mc-meta li { background: #f8f5ee; border: 1px solid #ece4d2; border-radius: 999px; padding: 3px 14px; font-size: 14px; }
.mishkat-course .mc-meta strong { color: #0f5132; }
.mishkat-course .mc-price { font-size: 18px; font-weight: 700; color: #0f5132; margin: 14px 0 0; }
.mishkat-course .mc-price strong { color: #c39237; font-size: 24px; }
.mishkat-course .mc-actions { margin: 14px 0 6px; }
.mc-btn, .mishkat-more a {
    display: inline-block; background: #0f5132; color: #fff !important; padding: 7px 24px; border-radius: 999px;
    font-weight: 700; font-size: 15px; text-decoration: none !important; transition: background-color .15s ease;
}
.mc-btn:hover, .mc-btn:focus, .mishkat-more a:hover, .mishkat-more a:focus { background: #c39237; }
.mishkat-course .mc-help { color: #666; font-size: 14px; margin: 0; }
/* category pages: intro only + "التفاصيل والاشتراك" button (full text on the course info page) */
body.path-course-index .coursebox .mishkat-course .mc-details { display: none; }
body.path-course-index .coursebox .mishkat-course .mc-intro { margin: 0; }
.mishkat-more { margin: 12px 0 0; }
/* course info page (/course/info.php): no "معلومات المساق" heading, course name big */
body#page-course-info #page-header .page-context-header { display: none !important; }
body#page-course-info .coursebox .coursename { font-size: 30px !important; font-weight: 800; line-height: 1.4; margin: 0 0 14px; }
body#page-course-info .coursebox .coursename a { color: #0f5132 !important; text-decoration: none; }
@media (max-width: 575.98px) { body#page-course-info .coursebox .coursename { font-size: 24px !important; } }
CSS;
$block = CSS_START . "\n" . $css . "\n" . CSS_END;
$cur = strip_css((string)get_config('theme_academi', 'customcss'));
set_config('customcss', rtrim($cur) . "\n\n" . $block . "\n", 'theme_academi');

// 3. Footer script: "التفاصيل والاشتراك" button under each course on category pages.
$js = JS_START . <<<'JS'

<script>
(function () {
    if (!document.body || !document.body.classList.contains("path-course-index")) { return; }
    function addButtons() {
        document.querySelectorAll(".course_category_tree .coursebox[data-courseid]").forEach(function (box) {
            var place = box.querySelector(".summary") || box.querySelector(".content") || box;
            if (place.querySelector(".mishkat-more")) { return; }
            var p = document.createElement("p");
            p.className = "mishkat-more";
            var a = document.createElement("a");
            a.href = "/course/info.php?id=" + encodeURIComponent(box.getAttribute("data-courseid"));
            a.textContent = "التفاصيل والاشتراك";
            p.appendChild(a);
            place.appendChild(p);
        });
    }
    addButtons();
    /* courses loaded later when a category is expanded on /course/ */
    var tree = document.querySelector(".course_category_tree");
    if (tree && window.MutationObserver) { new MutationObserver(addButtons).observe(tree, {childList: true, subtree: true}); }
})();
</script>

JS . JS_END;
$foot = strip_js((string)$CFG->additionalhtmlfooter);
set_config('additionalhtmlfooter', rtrim($foot) . "\n" . $js . "\n");

theme_reset_all_caches();
echo "Course descriptions applied.\n";
