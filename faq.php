<?php
require_once(__DIR__ . '/config.php');

// (2026-12-09) صفحة «الأسئلة الشائعة» - رابطها في عمود «المنصّة» بالتذييل.
// متاحة للجميع حتى الزائر غير المسجّل، مثل teachers.php. إذا فُعّل "إجبار تسجيل الدخول" تبقى للمسجّلين فقط.
// النص ثابت هنا: لإضافة سؤال انسخ كتلة <details> وعدّلها. الأسئلة بلا جواب تُكتب <div class="qonly">.
$PAGE->set_url(new moodle_url('/faq.php'));
if (!empty($CFG->forcelogin)) {
    require_login(null, true);
}
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('الأسئلة الشائعة');
$PAGE->set_heading('الأسئلة الشائعة');

echo $OUTPUT->header();
?>

<style>
    .mfaq { max-width: 900px; margin: 0 auto; padding: 4px 0 30px; color: #26361d; }
    .mfaq .mfaq-sub { color: #5b6470; margin: 0 0 18px; font-size: 1rem; }
    .mfaq h2 { color: #0f5132; font-size: 1.2rem; margin: 28px 0 12px; padding-right: 12px; border-right: 4px solid #c39237; }
    .mfaq details, .mfaq .qonly { background: #fff; border: 1px solid #dfe6d8; border-radius: 10px; margin-bottom: 10px; }
    .mfaq .qonly { padding: 14px 18px; font-size: 1rem; font-weight: 700; }
    .mfaq summary { cursor: pointer; padding: 14px 18px 14px 42px; font-size: 1rem; font-weight: 700; list-style: none; position: relative; }
    .mfaq summary::-webkit-details-marker { display: none; }
    .mfaq summary::after { content: "+"; position: absolute; left: 16px; top: 9px; font-size: 1.4rem; color: #c39237; }
    .mfaq details[open] summary::after { content: "−"; }
    .mfaq details[open] summary { color: #0f5132; border-bottom: 1px solid #eef2ea; }
    .mfaq .a { padding: 12px 18px 16px; font-size: .97rem; line-height: 1.9; color: #3b4636; }
    .mfaq .a ul { margin: 6px 0; padding-right: 20px; }
    .mfaq .contact { background: #0f5132; color: #fff; border-radius: 12px; padding: 18px 20px; margin-top: 28px; line-height: 1.9; }
    .mfaq .contact b { color: #e6c76a; }
</style>

<div class="mfaq" dir="rtl">
<p class="mfaq-sub">إجابات سريعة عن أكثر ما يسأل عنه المتعلّمون في منصة مِشكاة الأسباط.</p>

<h2>عن المنصة</h2>
<details><summary>ما هي منصة مِشكاة الأسباط؟</summary><div class="a">منصة تعليمية إلكترونية تقدّم مقررات علمية متخصصة باللغة العربية، بمحتوى مصوَّر وأنشطة واختبارات تفاعلية، يقدّمها نخبة من المختصين.</div></details>
<details><summary>هل المنصة مخصّصة لطلبة الكلية فقط؟</summary><div class="a">لا، المنصة متاحة لكل من يرغب بالتعلّم، من الطلبة والخرّيجين والموظفين وغيرهم.</div></details>
<div class="qonly">هل المقررات مجانية؟</div>
<details><summary>بأي لغة تُقدَّم المقررات؟</summary><div class="a">تُقدَّم المقررات باللغة العربية، مع استخدام المصطلحات الإنجليزية الأساسية في المجالات التقنية.</div></details>

<h2>الحساب والتسجيل</h2>
<details><summary>كيف أنشئ حساباً جديداً؟</summary><div class="a">اضغط «تسجيل الدخول» أعلى الصفحة، ثم «إنشاء حساب جديد»، واملأ البيانات المطلوبة. سيصلك بريد إلكتروني لتأكيد الحساب؛ اضغط الرابط الموجود فيه لتفعيل حسابك.</div></details>
<details><summary>لم تصلني رسالة تأكيد الحساب، ماذا أفعل؟</summary><div class="a">
<ul><li>تأكّد من كتابة بريدك الإلكتروني بشكل صحيح.</li><li>إذا لم تصل الرسالة خلال ساعة، تواصل معنا عبر البريد it@alasbat.edu.iq.</li></ul></div></details>
<details><summary>ما شروط كلمة المرور؟</summary><div class="a">يجب أن تتكوّن كلمة المرور من 8 أحرف على الأقل، وتحتوي على:
<ul><li>حرف إنجليزي كبير (A-Z) وحرف صغير (a-z)</li><li>رقم واحد على الأقل (0-9)</li><li>رمز واحد على الأقل مثل: ! @ # *</li></ul></div></details>
<details><summary>نسيت كلمة المرور، كيف أستعيدها؟</summary><div class="a">من صفحة تسجيل الدخول اضغط «نسيت اسم المستخدم أو كلمة المرور؟»، واكتب اسم المستخدم أو بريدك الإلكتروني، وستصلك رسالة فيها رابط لتعيين كلمة مرور جديدة.</div></details>
<details><summary>هل أستطيع تصفّح المقررات قبل إنشاء حساب؟</summary><div class="a">نعم، من صفحة تسجيل الدخول اضغط «تصفّح الدورات مجاناً»، أو من الصفحة الرئيسية «تصفّح المقررات»، لترى المقررات ووصفها والفيديو التعريفي لكل مقرر.</div></details>
<div class="qonly">كيف أعدّل بياناتي أو صورتي الشخصية؟</div>

<h2>المقررات والاشتراك</h2>
<div class="qonly">كيف أشترك في مقرر؟</div>
<div class="qonly">هل للمقرر موعد بداية ونهاية؟</div>
<details><summary>هل أستطيع الاشتراك في أكثر من مقرر؟</summary><div class="a">نعم، يمكنك طلب الاشتراك في أكثر من مقرر، ومتابعتها في الوقت نفسه بعد تسجيلك فيها.</div></details>
<details><summary>أين أجد المقررات التي اشتركت فيها؟</summary><div class="a">بعد تسجيل الدخول تجدها في صفحة «مقرراتي» أعلى الصفحة.</div></details>
<details><summary>كيف أعرف مقدار تقدّمي في المقرر؟</summary><div class="a">تظهر علامة إكمال بجانب كل نشاط تُنهيه، ونسبة تقدّمك في المقرر تظهر في صفحة «مقرراتي».</div></details>

<h2>التعلّم والاختبارات</h2>
<details><summary>كيف تكون المحاضرات؟</summary><div class="a">المحاضرات مصوَّرة بجودة عالية من قبل فريق إعلامي متخصص، وترافقها ملفات وأنشطة واختبارات لتثبيت المعلومات.</div></details>
<details><summary>ماذا يحدث إذا لم أنجح في الاختبار؟</summary><div class="a">يختلف ذلك من اختبار لآخر؛ بعض الاختبارات تسمح بأكثر من محاولة. تجد عدد المحاولات المسموح بها في صفحة كل اختبار قبل أن تبدأه.</div></details>
<details><summary>هل أستطيع التواصل مع المحاضر أو زملائي؟</summary><div class="a">نعم، عبر منتديات المقرر، وعبر الرسائل داخل المنصة مع المشتركين في المقررات نفسها.</div></details>
<details><summary>هل أستطيع استخدام المنصة من الموبايل؟</summary><div class="a">نعم، المنصة تعمل من متصفح الموبايل بشكل كامل، وتطبيق المنصة سيتوفر قريباً.</div></details>

<h2>الشهادات</h2>
<details><summary>متى أحصل على الشهادة؟</summary><div class="a">تحصل على الشهادة بعد إكمال متطلبات المقرر، ومنها اجتياز الاختبارات المطلوبة. تجد شروط كل مقرر في صفحة المقرر.</div></details>
<details><summary>كيف أحمّل شهادتي؟</summary><div class="a">بعد إكمال المتطلبات يظهر نشاط الشهادة داخل المقرر؛ اضغط عليه لتحميل شهادتك بصيغة PDF.</div></details>
<details><summary>هل الشهادة معتمدة؟</summary><div class="a">نعم، الشهادة معتمدة، وتوثّق المقرر الذي أكملته وتاريخ إكماله.</div></details>
<details><summary>كيف يمكن التحقّق من صحة الشهادة؟</summary><div class="a">تحمل كل شهادة رمزاً خاصاً يمكن من خلاله التحقّق من صحتها عبر المنصة.</div></details>

<h2>المحاضرون</h2>
<details><summary>من هم المحاضرون في المنصة؟</summary><div class="a">نخبة من الأكاديميين والخبراء الممارسين من داخل كلية الأسباط الجامعة وخارجها. تجدهم مع تقييماتهم في صفحة «نخبة تدريسية».</div></details>
<details><summary>كيف أنضم إلى المنصة كمحاضر؟</summary><div class="a">من صفحة «درّس معنا» املأ نموذج طلب الانضمام ببياناتك وتخصصك والمقررات التي تقترح تدريسها، وسيتواصل معك فريق المنصة.</div></details>

<h2>الدعم والخصوصية</h2>
<details><summary>واجهت مشكلة تقنية، كيف أتواصل معكم؟</summary><div class="a">راسلنا على البريد it@alasbat.edu.iq أو اتصل على 0777 935 9404، واذكر اسم المستخدم ووصفاً مختصراً للمشكلة مع صورة للشاشة إن أمكن.</div></details>
<details><summary>هل بياناتي الشخصية آمنة؟</summary><div class="a">نعم، نستخدم بياناتك لأغراض التعلّم في المنصة فقط، ولا نشاركها مع أي جهة أخرى. تفاصيل أكثر في صفحة «سياسة الخصوصيّة».</div></details>
<details><summary>كيف أحذف حسابي؟</summary><div class="a">يمكنك تسجيل الخروج والتوقف عن استخدام المنصة في أي وقت.</div></details>

<div class="contact"><b>لم تجد إجابة سؤالك؟</b><br>تواصل معنا: it@alasbat.edu.iq — 0777 935 9404</div>
</div>

<?php
echo $OUTPUT->footer();
