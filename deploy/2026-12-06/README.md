# مِشكاة الأسباط — work of 2026-12-06

Same rules as `deploy/2026-12-05`: official Moodle tools only, core and theme files untouched, a database backup
before every change, an apply / `rollback` CLI script for every change. `../.htaccess` blocks this folder from the browser.

## This folder
- `custom.css`: Academi Custom CSS as it is now (adds the `MISHKAT COURSE VIDEO` block).
- One folder per change, each with its script(s), old values and notes.
- `cron/moodle_cron.vbs`: the launcher used by the Windows scheduled task.

## What was done

### Contact phone (`phone_2026-12-06`)
- Academi `phoneno` 07779359402 → 07779359404 (`cfg.php`); same number in the course descriptions (`course_phone.php`)
  and in `deploy/2026-12-05/.../course_desc.php`.

### Programmes page `featured_courses.php` (`featured_images_2026-12-06`)
- Course images: the page built `/overviewfiles/0/...` URLs (404). Now `course_summary_exporter::get_course_image()`,
  with Moodle's generated pattern when a course has no image.
- Redesign: equal cards with image, category badge, name, intro only (3 lines), lecturer, one button
  («التفاصيل والاشتراك» or «دخول المقرّر» for enrolled users). All visible courses are listed automatically.

### Certificates page `certificates_catalog.php` (`certificates_2026-12-06`)
- A certificate showed twice: the query ignored activities waiting for deletion. Added `cm.deletioninprogress = 0`.

### Cron
- Moodle cron had never run (21 background tasks waiting since October). Pending activity deletions were run first
  (4 activities, kept in the recycle bin). Windows scheduled task «Moodle Cron» runs `admin/cli/cron.php` every minute,
  hidden, as the same user as Apache (`cron/moodle_cron.vbs`). Remove it with: `schtasks /delete /tn "Moodle Cron" /f`.
- Known: outgoing mail fails (`noreplyaddress` is `noreply@localhost`, and the server has no internet).

### Course certificates (`certificate_design_2026-12-06`)
- New A4 landscape background without text (`branding/certificate_bg_a4_landscape.jpg`, made by `make_background.ps1`).
- Excel certificate rebuilt: centred title, student name, course name, Arabic issue date, QR + verification code.
  Font FreeSerif (the Cairo / Tajawal PDF fonts lack Arabic letter forms).
- Site template «قالب شهادة مِشكاة الأسباط» and a certificate for AI Tools loaded from it.
- AI Tools certificate in the last section, open only with ≥ 80% in «اختبار المستوى الاول» (`ai_cert_condition.php`).
- Preview PDFs are not in git (they hold a real user's name).

### Login page button «تصفّح الدورات مجاناً» (`login_guest_2026-12-06`)
- It was Moodle's guest-login button and always landed on the front page. A login-page-only script in
  Additional HTML now opens `/course/index.php` directly (visitors see it without logging in; no course allows guests).
- `guest_button_old_value.json` contains the signup-form script, so it has field names like `id_password`; no secrets.

### Course intro videos (`course_video_2026-12-06`)
- 10-second motion videos (no sound) made with Windows built-in tools: `branding/course_videos/make_course_video.ps1`.
- Shown on `/course/info.php` only: at the side and sticky on desktop, above the text on mobile.
- Later: the sticky offset follows the header height (`--mishkat-head`) instead of a fixed 90px.

### One-bar header (`header_onebar_2026-12-06`)
- Logo, menu, search and the user menu in one bar (`MISHKAT HEADER-ONEBAR` block in Additional HTML + Custom CSS).

### Back button «رجوع» (`back_button_2026-12-06`)
- A «→ رجوع» button above the page title on every page except the front page (`MISHKAT BACK-BUTTON` block in Additional HTML).
- Previous page in the same tab -> browser back; page opened in a new tab, after the login page or with no earlier page
  -> platform home. (Fixed 2026-12-07: «مجالات متجددة تواكب العصر» opens `/featured_courses.php` in a new tab.)
- `*_old_value.json` files contain the signup-form script, so they have field names like `id_password`; no secrets.
