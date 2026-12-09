<?php
require_once(__DIR__ . '/config.php');

// (2026-12-09) صفحة «عن المنصّة» - رابطها في عمود «المنصّة» بالتذييل.
// متاحة للجميع حتى الزائر غير المسجّل، مثل teachers.php و faq.php. إذا فُعّل "إجبار تسجيل الدخول" تبقى للمسجّلين فقط.
// النص ثابت هنا (تعريف، معنى الاسم، من يقف وراء المنصة، أزرار تصفّح المقررات والأسئلة الشائعة).
$PAGE->set_url(new moodle_url('/about.php'));
if (!empty($CFG->forcelogin)) {
    require_login(null, true);
}
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('عن المنصّة');
$PAGE->set_heading('عن المنصّة');

echo $OUTPUT->header();
?>

<style>
    .mabout { max-width: 960px; margin: 0 auto; padding: 4px 0 30px; color: #26361d; }
    .mabout .intro { background: #fff; border: 1px solid #dfe6d8; border-radius: 14px; padding: 22px 24px; font-size: 1.05rem; line-height: 2.1; border-right: 5px solid #c39237; }
    .mabout h2 { color: #0f5132 !important; font-size: 1.25rem !important; font-weight: 700; margin: 34px 0 14px; padding-right: 12px; border-right: 4px solid #c39237; }
    .mabout .name { display: flex; gap: 18px; align-items: center; background: #0f5132; color: #eef4e8; border-radius: 14px; padding: 20px 24px; line-height: 2; }
    .mabout .name .lamp { flex: none; width: 64px; height: 64px; border-radius: 50%; background: rgba(230,199,106,.15); display: flex; align-items: center; justify-content: center; }
    .mabout .name b { color: #e6c76a; }
    .mabout .who { background: #fff; border: 1px solid #dfe6d8; border-radius: 12px; padding: 18px 22px; font-size: 1rem; line-height: 2; }
    .mabout .cta { margin-top: 34px; text-align: center; background: #fff; border: 1px solid #dfe6d8; border-radius: 14px; padding: 24px; }
    .mabout .cta p { margin: 0 0 14px; font-size: 1.1rem; color: #0f5132; font-weight: 700; }
    .mabout .btn { display: inline-block; margin: 4px 6px; padding: 9px 22px; border-radius: 999px; text-decoration: none; font-weight: 700; font-size: .95rem; }
    .mabout .btn.main { background: #0f5132; color: #fff; border: 2px solid #0f5132; }
    .mabout .btn.sec { border: 2px solid #0f5132; color: #0f5132; background: #fff; }
    .mabout .btn:hover { background: #c39237; border-color: #c39237; color: #fff; }
    @media (max-width: 575px) { .mabout .name { flex-direction: column; text-align: center; } }
</style>

<div class="mabout" dir="rtl">
<div class="intro">مِشكاة الأسباط منصة تعليمية إلكترونية تسعى إلى نشر المعرفة وتنمية المهارات، عبر مقررات علمية متخصصة باللغة العربية، يقدّمها نخبة من الأكاديميين والخبراء، بمحتوى مصوَّر باحتراف وأنشطة تفاعلية.</div>

<h2>معنى الاسم</h2>
<div class="name">
  <div class="lamp"><svg width="34" height="34" viewBox="0 0 24 24" fill="#e6c76a"><path d="M12 2c2.6 3.2 4.5 5.9 4.5 8.6A4.5 4.5 0 0 1 7.5 10.6C7.5 7.9 9.4 5.2 12 2z"/><path d="M12 7.5c1.1 1.5 1.8 2.7 1.8 3.7a1.8 1.8 0 0 1-3.6 0c0-1 .7-2.2 1.8-3.7z" fill="#0f5132"/><rect x="7" y="17" width="10" height="2.2" rx="1.1"/><rect x="9" y="20.3" width="6" height="1.7" rx=".85"/></svg></div>
  <div><b>المِشكاة</b> هي الكوّة التي يوضع فيها المصباح ليضيء ما حوله. ومن هذا المعنى جاء اسم المنصة: أن تكون مصدراً للنور والمعرفة، يُضيء طريق كل متعلّم نحو التميّز.</div>
</div>


<h2>من يقف وراء المنصة</h2>
<div class="who">تُدار المنصة وتُطوَّر من قبل شعبة تكنولوجيا المعلومات في كلية الأسباط الجامعة، بهدف إتاحة تعليم إلكتروني رصين ومتاح للجميع.</div>

<div class="cta">
  <p>ابدأ رحلتك معنا اليوم</p>
  <a class="btn main" href="<?php echo new moodle_url('/course/index.php'); ?>">تصفّح المقررات</a>
  <a class="btn sec" href="<?php echo new moodle_url('/faq.php'); ?>">الأسئلة الشائعة</a>
</div>
</div>

<?php
echo $OUTPUT->footer();
