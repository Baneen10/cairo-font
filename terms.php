<?php
require_once(__DIR__ . '/config.php');

// (2026-12-09) صفحة «الشروط والأحكام» - رابطها في عمود «سياساتنا» بالتذييل.
// متاحة للجميع حتى الزائر غير المسجّل، مثل privacy.php. إذا فُعّل "إجبار تسجيل الدخول" تبقى للمسجّلين فقط.
// عند تغيير أي شرط حدّث النص و«آخر تحديث» أعلى الصفحة.
$PAGE->set_url(new moodle_url('/terms.php'));
if (!empty($CFG->forcelogin)) {
    require_login(null, true);
}
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('الشروط والأحكام');
$PAGE->set_heading('الشروط والأحكام');

echo $OUTPUT->header();
?>

<style>
    .mterms { max-width: 900px; margin: 0 auto; padding: 4px 0 30px; color: #26361d; }
    .mterms .upd { color: #6b7566; font-size: .9rem; margin: 0 0 16px; }
    .mterms .intro { background: #fff; border: 1px solid #dfe6d8; border-radius: 14px; padding: 18px 22px; font-size: 1rem; line-height: 2; border-right: 5px solid #c39237; }
    .mterms .sec { background: #fff; border: 1px solid #dfe6d8; border-radius: 12px; padding: 16px 22px; margin-top: 14px; }
    .mterms .sec h2 { color: #0f5132 !important; font-size: 1.1rem !important; font-weight: 700; margin: 0 0 8px; display: flex; align-items: center; gap: 10px; }
    .mterms .sec h2 .n { flex: none; width: 28px; height: 28px; border-radius: 50%; background: #0f5132; color: #e6c76a; font-size: .9rem; display: flex; align-items: center; justify-content: center; }
    .mterms .sec p, .mterms .sec li { font-size: .97rem; line-height: 1.95; color: #3b4636; }
    .mterms .sec p { margin: 0 0 6px; }
    .mterms .sec ul { margin: 4px 0; padding-right: 22px; }
    .mterms .contact { background: #0f5132; color: #fff; border-radius: 12px; padding: 18px 22px; margin-top: 22px; line-height: 1.9; }
    .mterms .contact b { color: #e6c76a; }
</style>

<div class="mterms" dir="rtl">
<p class="upd">آخر تحديث: كانون الأول 2026</p>

<div class="intro">مرحباً بك في منصة مِشكاة الأسباط. باستخدامك للمنصة أو إنشائك حساباً فيها، فإنك توافق على الالتزام بهذه الشروط والأحكام. يُرجى قراءتها بعناية.</div>

<div class="sec"><h2><span class="n">1</span>الحساب</h2>
<ul><li>يجب أن تكون البيانات التي تُدخلها عند التسجيل صحيحة وكاملة، وأن يكون الاسم هو اسمك الحقيقي لأنه يُكتب على الشهادة.</li><li>الحساب شخصي، ولا يجوز مشاركته أو السماح لغيرك باستخدامه.</li><li>أنت مسؤول عن الحفاظ على سرية كلمة المرور، وعن كل نشاط يتم من خلال حسابك.</li></ul>
</div>

<div class="sec"><h2><span class="n">2</span>الاشتراك في المقررات</h2>
<ul><li>يتم الاشتراك في المقررات عن طريق إدارة المنصة.</li><li>يحق لإدارة المنصة تعديل محتوى المقررات أو مواعيدها أو إيقاف أي مقرر عند الحاجة.</li></ul>
</div>

<div class="sec"><h2><span class="n">3</span>حقوق المحتوى</h2>
<ul><li>جميع المحتوى المنشور في المنصة، من محاضرات مصوَّرة وملفات واختبارات، محفوظ الحقوق لمنصة مِشكاة الأسباط ومحاضريها.</li><li>المحتوى مخصّص لاستخدامك الشخصي في التعلّم فقط.</li><li>لا يجوز تسجيل المحاضرات أو تنزيلها أو نسخها أو نشرها أو بيعها أو مشاركتها خارج المنصة بأي شكل.</li></ul>
</div>

<div class="sec"><h2><span class="n">4</span>السلوك داخل المنصة</h2>
<p>يلتزم المستخدم في المنتديات والرسائل وكل أشكال التواصل بما يلي:</p>
<ul><li>الاحترام وحسن التعامل مع الزملاء والمحاضرين.</li><li>عدم نشر أي محتوى مسيء أو مخالف للآداب العامة أو للقوانين.</li><li>عدم نشر إعلانات أو روابط ترويجية.</li><li>عدم انتحال شخصية الآخرين.</li></ul>
</div>

<div class="sec"><h2><span class="n">5</span>الاختبارات والنزاهة الأكاديمية</h2>
<ul><li>يجب أن تؤدي الاختبارات والواجبات بنفسك ودون مساعدة غير مسموح بها.</li><li>يُمنع الغش أو مشاركة أسئلة الاختبارات وإجاباتها مع الآخرين.</li><li>يحق لإدارة المنصة إلغاء نتيجة أي اختبار أو شهادة يثبت فيها الغش.</li></ul>
</div>

<div class="sec"><h2><span class="n">6</span>الشهادات</h2>
<ul><li>تُمنح الشهادة بعد إكمال جميع متطلبات المقرر المحدّدة في صفحته.</li><li>تحمل كل شهادة رمز تحقّق يمكن من خلاله التأكّد من صحتها.</li><li>يُمنع تعديل الشهادة أو تزويرها، ويحق للمنصة إلغاء أي شهادة صدرت بناءً على مخالفة لهذه الشروط.</li></ul>
</div>

<div class="sec"><h2><span class="n">7</span>إيقاف الحساب</h2>
<p>يحق لإدارة المنصة إيقاف أي حساب مؤقتاً أو بشكل دائم في حال مخالفة هذه الشروط، بعد إشعار صاحب الحساب مسبقاً.</p>
</div>

<div class="sec"><h2><span class="n">8</span>توفّر المنصة</h2>
<p>نسعى لأن تكون المنصة متاحة دائماً، لكن قد تتوقف مؤقتاً لأغراض الصيانة أو التحديث أو لأسباب تقنية خارجة عن إرادتنا.</p>
</div>

<div class="sec"><h2><span class="n">9</span>الخصوصية</h2>
<p>نتعامل مع بياناتك الشخصية وفق <a href="<?php echo new moodle_url('/privacy.php'); ?>">«سياسة الخصوصيّة»</a> المنشورة في المنصة.</p>
</div>

<div class="sec"><h2><span class="n">10</span>التعديلات على الشروط</h2>
<p>قد نُحدّث هذه الشروط من وقت لآخر، ويظهر تاريخ آخر تحديث أعلى الصفحة. استمرارك في استخدام المنصة بعد التحديث يعني موافقتك على الشروط المحدّثة.</p>
</div>

<div class="sec"><h2><span class="n">11</span>القانون المعمول به</h2>
<p>تخضع هذه الشروط للقوانين النافذة في جمهورية العراق.</p>
</div>

<div class="contact"><b>للاستفسار عن هذه الشروط:</b><br>it@alasbat.edu.iq — 0777 935 9404</div>
</div>

<?php
echo $OUTPUT->footer();
