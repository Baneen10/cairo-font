<?php
require_once(__DIR__ . '/config.php');

// (2026-12-09) صفحة «سياسة الخصوصيّة» - رابطها في عمود «سياساتنا» بالتذييل.
// متاحة للجميع حتى الزائر غير المسجّل، مثل about.php و faq.php. إذا فُعّل "إجبار تسجيل الدخول" تبقى للمسجّلين فقط.
// مكتوبة حسب إعدادات المنصة (حقول التسجيل، الصلاحيات، سجل النشاط، الكوكيز). عند تغيير شيء منها حدّث النص و«آخر تحديث».
// عند تفعيل HTTPS: أضف «الاتصال بالمنصة مشفّر» إلى قسم «حماية بياناتك».
$PAGE->set_url(new moodle_url('/privacy.php'));
if (!empty($CFG->forcelogin)) {
    require_login(null, true);
}
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('سياسة الخصوصيّة');
$PAGE->set_heading('سياسة الخصوصيّة');

echo $OUTPUT->header();
?>

<style>
    .mpriv { max-width: 900px; margin: 0 auto; padding: 4px 0 30px; color: #26361d; }
    .mpriv .upd { color: #6b7566; font-size: .9rem; margin: 0 0 16px; }
    .mpriv .intro { background: #fff; border: 1px solid #dfe6d8; border-radius: 14px; padding: 18px 22px; font-size: 1rem; line-height: 2; border-right: 5px solid #c39237; }
    .mpriv .sec { background: #fff; border: 1px solid #dfe6d8; border-radius: 12px; padding: 16px 22px; margin-top: 14px; }
    .mpriv .sec h2 { color: #0f5132 !important; font-size: 1.1rem !important; font-weight: 700; margin: 0 0 8px; display: flex; align-items: center; gap: 10px; }
    .mpriv .sec h2 .n { flex: none; width: 28px; height: 28px; border-radius: 50%; background: #0f5132; color: #e6c76a; font-size: .9rem; display: flex; align-items: center; justify-content: center; }
    .mpriv .sec p, .mpriv .sec li { font-size: .97rem; line-height: 1.95; color: #3b4636; }
    .mpriv .sec p { margin: 0 0 6px; }
    .mpriv .sec ul { margin: 4px 0; padding-right: 22px; }
    .mpriv .contact { background: #0f5132; color: #fff; border-radius: 12px; padding: 18px 22px; margin-top: 22px; line-height: 1.9; }
    .mpriv .contact b { color: #e6c76a; }
</style>

<div class="mpriv" dir="rtl">
<p class="upd">آخر تحديث: كانون الأول 2026</p>

<div class="intro">نحرص في منصة مِشكاة الأسباط على حماية خصوصيتك. توضّح هذه الصفحة ما نجمعه من بيانات عند استخدامك للمنصة، وكيف نستخدمها ونحميها. باستخدامك للمنصة فإنك توافق على ما ورد في هذه السياسة.</div>

<div class="sec"><h2><span class="n">1</span>البيانات التي نجمعها</h2>
<p>عند إنشاء الحساب:</p>
<ul><li>الاسم الأول واسم العائلة</li><li>اسم المستخدم والبريد الإلكتروني</li><li>المدينة والدولة</li><li>كلمة المرور (تُحفظ مشفّرة ولا يمكن لأحد الاطّلاع عليها، حتى إدارة المنصة)</li></ul>
<p>وأثناء استخدام المنصة:</p>
<ul><li>نشاطك التعليمي: المقررات التي تشترك فيها، وتقدّمك، ودرجات الاختبارات، والواجبات، ومشاركاتك في المنتديات</li><li>الشهادات التي تحصل عليها</li><li>سجل النشاط: أوقات الدخول والصفحات التي تزورها وعنوان الجهاز (IP)</li></ul>
</div>

<div class="sec"><h2><span class="n">2</span>كيف نستخدم بياناتك</h2>
<ul><li>إنشاء حسابك وتسجيلك في المقررات</li><li>متابعة تقدّمك وتقييم أدائك</li><li>إصدار الشهادات والتحقّق من صحتها</li><li>التواصل معك بشأن حسابك ومقرراتك</li><li>تحسين المنصة والمحتوى التعليمي</li></ul>
</div>

<div class="sec"><h2><span class="n">3</span>من يمكنه رؤية بياناتك</h2>
<ul><li><b>إدارة المنصة:</b> لأغراض الإدارة والدعم الفني.</li><li><b>محاضرو المقررات التي تشترك فيها:</b> اسمك وبريدك الإلكتروني ونشاطك ودرجاتك في مقرراتهم.</li><li><b>زملاؤك في المقرر نفسه:</b> اسمك وصورتك الشخصية ومشاركاتك في المنتديات فقط.</li></ul>
<p>لا نبيع بياناتك ولا نشاركها مع أي جهة خارجية، إلا إذا طُلب ذلك بموجب القانون.</p>
</div>

<div class="sec"><h2><span class="n">4</span>الاحتفاظ بالبيانات</h2>
<p>نحتفظ ببيانات حسابك وسجلات تعلّمك وشهاداتك حتى بعد توقفك عن استخدام المنصة؛ وذلك لتوثيق الشهادات الصادرة والتمكّن من التحقّق من صحتها في أي وقت.</p>
</div>

<div class="sec"><h2><span class="n">5</span>حماية بياناتك</h2>
<ul><li>كلمات المرور محفوظة بصيغة مشفّرة.</li><li>الوصول إلى البيانات مقتصر على المخوّلين حسب صلاحياتهم.</li><li>نحتفظ بنسخ احتياطية منتظمة لحماية البيانات من الفقدان.</li></ul>
</div>

<div class="sec"><h2><span class="n">6</span>ملفات تعريف الارتباط (الكوكيز)</h2>
<p>تستخدم المنصة ملفات تعريف ارتباط ضرورية فقط لتسجيل دخولك وإبقائك متصلاً أثناء التصفّح. لا نستخدم ملفات تعريف ارتباط إعلانية.</p>
</div>

<div class="sec"><h2><span class="n">7</span>حقوقك</h2>
<ul><li>الاطّلاع على بياناتك الشخصية وتعديلها من صفحة «الملف الشخصي».</li><li>تغيير كلمة المرور في أي وقت.</li><li>التواصل معنا لأي استفسار يخص بياناتك.</li></ul>
</div>

<div class="sec"><h2><span class="n">8</span>التعديلات على هذه السياسة</h2>
<p>قد نُحدّث هذه السياسة من وقت لآخر، ويظهر تاريخ آخر تحديث أعلى الصفحة.</p>
</div>

<div class="contact"><b>للاستفسار عن خصوصيتك:</b><br>it@alasbat.edu.iq — 0777 935 9404</div>
</div>

<?php
echo $OUTPUT->footer();
