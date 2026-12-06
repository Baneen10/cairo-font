# هوية «مِشْكَاةُ الأَسْبَاطِ» وتعديلات 2026-12-05

> هذه التعديلات محفوظة في **قاعدة البيانات** (إعدادات Moodle)، لا في ملفات الكود.
> هذا الملف توثيق لها حتى يمكن إعادتها على خادم جديد. النسخة الفعلية لقاعدة البيانات في النسخ الاحتياطي اليومي.

## الملفات
| الملف | الاستخدام |
|---|---|
| `hero_mishkat_noor_final.mp4` | فيديو الواجهة الرئيسية «نور المشكاة»، 19 ثانية، بدون صوت، 1920×700 |
| `noor_final_poster.jpg` | الصورة البديلة (poster) للفيديو |
| `name_only.png` | الاسم فقط بخلفية شفافة |
| `name_with_slogan.png` | الاسم مع «نورٌ يُلهم، وعطاءٌ يُثمر» بخلفية شفافة |

رمز اللوغو (القوس والشعلة) **غير معتمد بعد**.

## اسم المنصة
- الاسم الكامل: `مِشْكَاةُ الأَسْبَاطِ`
- الاسم المختصر: `مشكاة الأسباط`
- الشعار النصي: `نورٌ يُلهم، وعطاءٌ يُثمر`

## صفحة تسجيل الدخول
**تخصيص اللغة (ar، المكوّن core):**
| المعرّف | النص الجديد |
|---|---|
| `startsignup` | إنشاء حساب جديد |
| `someallowguest` | تريد تتعرف على دوراتنا أول؟ |
| `loginguest` | تصفّح الدورات مجاناً |

**Custom CSS (قالب Academi):**
```css
/* صفحة الدخول - أزرار فستقية */
#page-login-index .btn-secondary {
  background-color: #b5d99c !important;
  border-color: #b5d99c !important;
  color: #2f5d34 !important;
  font-weight: bold;
}
#page-login-index .btn-secondary:hover {
  background-color: #9cc97e !important;
  border-color: #9cc97e !important;
}
/* إخفاء زر ملفات الارتباط */
#page-login-index button[data-modal="alert"] {
  display: none !important;
}
/* زر تسجيل الدخول بعرض كامل */
#page-login-index #loginbtn {
  width: 100%;
}
/* إخفاء مؤقت: نسيت كلمة السر (لحد ربط SMTP) */
#page-login-index a[href*="forgot_password"] {
  display: none !important;
}
```

## إعدادات أخرى
- رسائل التصحيح (Debugging): **لا شيء**، وعرضها: **مطفأ**.
- رابط «نسيت كلمة السر» مخفي مؤقتاً لأن الخادم بلا إنترنت (SMTP غير مفعّل). يُعاد بعد ربط SMTP.

## الواجهة الرئيسية والهيدر
نُفّذت في جلسة محلية على الخادم، وقيم CSS الدقيقة موجودة في خانة Custom CSS:
- استبدال السلايدر بفيديو `hero_mishkat_noor_final.mp4` (`autoplay muted loop playsinline`) مع الصورة البديلة. صور السلايدر القديمة **مخفية لا محذوفة**.
- إخفاء لوغو الهيدر في الصفحة الرئيسية فقط (`#page-site-index`).
- نقل القائمة والبحث إلى يسار الهيدر في كل الصفحات.
