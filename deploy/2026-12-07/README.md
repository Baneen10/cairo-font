# مِشكاة الأسباط — work of 2026-12-07

Same rules as `deploy/2026-12-05`: official Moodle tools only, core and theme files untouched, a database backup
before every change, an apply / `rollback` CLI script for every change. `../.htaccess` blocks this folder from the browser.

## What was done

### Course intro videos on more pages (`course_video_everywhere_2026-12-07`)
- Builds on `../2026-12-06/course_video_2026-12-06` (videos inside the course descriptions, shown on `/course/info.php`).
- Enrolment page (`/enrol/index.php`): the video above the description.
- Inside the course (`/course/view.php`): no video (added first, removed the same day at the owner's request).
- Not on course cards, course images, course lists or search (the owner's choice).
- `MISHKAT COURSE-VIDEO-EVERYWHERE` block in Additional HTML. `course_video_everywhere_old_value.json` contains the
  signup-form script, so it has field names like `id_password`; no secrets.

### Eye button on the signup page (`signup_eye_2026-12-07`)
- «حساب مشترك جديد» (`/login/signup.php`): an eye inside «كلمة المرور» and «تأكيد كلمة المرور» to show / hide the password.
- Display only; the form is sent as before. `MISHKAT SIGNUP-EYE` block in Additional HTML.
- `signup_eye_old_value.json` contains the signup-form script (field names like `id_password`); no secrets.

### Front page feature boxes open in the same tab (`features_same_tab_2026-12-07`)
- «ما تقدّمه مِشكاة الأسباط»: the four box titles no longer open a new tab. The Academi template hard-codes
  `target='_blank'`, so a front-page-only script in Additional HTML removes it for links to this site.
- `features_same_tab_old_value.json` contains the signup-form script (field names like `id_password`); no secrets.

### Front page promoted courses: title and sentence (`promoted_desc_2026-12-07`)
- Requested by the platform manager (the platform is for the general public, trainers and learners).
- Title «باقة التأسيس والانطلاق» -> «ابدأ رحلة التعلّم».
- Sentence «بوابتك الاحترافية لأهم مهارات سوق العمل ومهارات الحياة اليومية» ->
  «دورات تأسيسية تناسب كل من يرغب بالتعلّم، من المبتدئ إلى المتقدّم».
- Academi settings `promotedtitle` and `promotedcoursedesc`.

### Student Dashboard (`dashboard_2026-12-07`, plugin `blocks/mishkatwelcome`)
- One column, four cards: welcome (tasks due this week + «الدعم»), Timeline «المطلوب منك», Course overview «مقرراتي»,
  certificates «شهاداتي». Calendar and Recently accessed items hidden (not deleted). CSS scoped to `#page-my-index`.
- Applied to the default Dashboard page. `student1` was reset first for testing; after the owner's approval
  `dashboard.php reset_all` reset every user's Dashboard to the new default (2026-12-07).

### Excel course competencies (`competencies_2026-12-07`)
- Three skills, each completed by passing its quiz: «إدخال البيانات وتنسيق الجداول» (existing quiz, competency renamed),
  «الدوال والمعادلات» and «الفرز والتصفية والمخططات» (two new 5-question quizzes, pass 60%, section «المستوى الثاني»).
- `fix_scale.php`: the framework's default rating was «Not yet competent», so passing gave «غير متقن بعد». Default is
  now «Competent» and earlier completions were re-rated.

### Activity completion labels (`completion_labels_2026-12-07`)
- Arabic wording through Language customisation: «للقيام به» -> «المطلوب», «منجز» -> «تم», «فشل» -> «لم يتحقق»,
  «تلقي علامة» -> «الحصول على درجة», «يحرز درجة النجاح» -> «الحصول على درجة النجاح».
- «الحصول على درجة» is hidden when «الحصول على درجة النجاح» is also shown (display only).
- `hide_grade_badge_old_value.json` contains the signup-form script (field names like `id_password`); no secrets.

### Back button on quiz pages
- On every quiz page the «رجوع» button goes to the quiz on the course page, never back into the exam
  (`../2026-12-06/back_button_2026-12-06`).

### Back button fix
- See `../2026-12-06/back_button_2026-12-06/README.txt` (pages opened in a new tab now go to the home page).

### Back button: "logical parent" inside courses
- Any page inside a course (activity, quiz, grades, competencies, participants...) -> the course page (at the activity).
- The course page itself -> «مقرراتي» (`/my/courses.php`).
- Course info / enrolment pages and pages outside courses: previous page, as before.

### Course menu on competency pages (`lp_nav_css_2026-12-07`)
- On the course «الكفاءات» page the course menu (المقرر / المشاركون / التقديرات / الكفاءات) was centred: Moodle core
  limits it to 830px on tool_lp pages and beats the Academi full-width rule. A `MISHKAT LP-NAV` block in Academi
  Custom CSS keeps it in the same place as on the other course pages (course pages only, not the admin pages).

### Preferences page: Blogs and Content bank for the admin only (`prefs_admin_only_2026-12-07`)
- Lock: every `moodle/blog:*` capability is Prohibit for the Authenticated user and Guest roles (blog pages closed
  even by typed address). Site admins ignore permissions, so the admin keeps blogs as a reminder of the feature.
  Blogs stay enabled in Site administration; nothing deleted.
- Hide: `MISHKAT PREFS-ADMIN-ONLY` block hides «المدونات», «تفضيلات بنك المحتوى», «تفضيلات المحرر» and
  «إعدادات حقيبة الظهر» (badges backpack; no badges yet) on «التفضيلات» for non-admins. These are hidden only:
  content bank and editor are tied to profile editing, and the backpack switch is site-wide.

### Notes inside Additional HTML (`html_comments_2026-12-07`)
- All our blocks live in «Before BODY is closed» (`additionalhtmlfooter`). Under each `MISHKAT ... START` line
  `html_comments.php` adds an Arabic `MISHKAT-NOTE` comment: purpose, date, owner script (folder name only, since
  visitors can see page source). Re-run it after any block script is re-run; `rollback` removes the notes only.
