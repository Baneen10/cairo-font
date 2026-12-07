# مِشكاة الأسباط — work of 2026-12-07

Same rules as `deploy/2026-12-05`: official Moodle tools only, core and theme files untouched, a database backup
before every change, an apply / `rollback` CLI script for every change. `../.htaccess` blocks this folder from the browser.

## What was done

### Course intro videos on more pages (`course_video_everywhere_2026-12-07`)
- Builds on `../2026-12-06/course_video_2026-12-06` (videos inside the course descriptions, shown on `/course/info.php`).
- Enrolment page (`/enrol/index.php`): the video above the description.
- Inside the course (`/course/view.php`): the video at the top of the page.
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
- Applied to the default Dashboard page; only `student1`'s own Dashboard was reset (for testing). Other users keep
  their old Dashboard until `dashboard.php reset_user <id>` / `reset_all` is run with the owner's approval.

### Back button fix
- See `../2026-12-06/back_button_2026-12-06/README.txt` (pages opened in a new tab now go to the home page).
