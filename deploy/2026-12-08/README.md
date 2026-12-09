# مِشكاة الأسباط — work of 2026-12-08

Same rules as `deploy/2026-12-05`: official Moodle tools only, core and theme files untouched, a database backup
before every change, an apply / `rollback` CLI script for every change. `../.htaccess` blocks this folder from the browser.

## What was done

### «الوقوعات» -> «سجل النشاط» (`activity_log_name_2026-12-08`)
- Moodle's Arabic word for "logs" («الوقوعات» / «وقوعات») replaced in all 100 Arabic strings that use it, e.g.
  «سجلات الوقوعات» -> «سجل النشاط», «سجلات الوقوعات الآنية» -> «سجل النشاط المباشر», «تسجيل الوقوعات» -> «تسجيل النشاط».
  A few grammar fixes after the swap (e.g. «المخصصة» -> «المخصص»).
- Through Language customisation (tool_customlang), like `completion_labels`. Core lang pack untouched.
- `php activity_log_name.php preview` shows old -> new without changing anything; `rollback` puts the old values back
  (`activity_log_name_old_values.json`, language strings only).
- If a Moodle language-pack update brings new strings with «الوقوعات», run the script again.

### Login page background (`login_bg_2026-12-08`)
- The old background (pattern with the previous emblem) replaced by the new icon `branding/11-icon-white.png`:
  faint (10%), staggered, its off-white square removed, on pure white.
- `make_pattern.php` builds the image (`login_bg_icon_pattern.png`, also kept in `C:/Moodle/branding`).
- `login_bg.php` puts it in the Academi setting «Login background image» (`theme_academi/loginbg`) with the file API.
  The old image is kept as `old_loginbg.png`; `rollback` puts it back.

### New category «البرمجة», first in the list (`programming_category_2026-12-08`)
- Top-level course category «البرمجة» (ID number `mishkat-programming`) created with the category API and moved above
  «الهندسة». Order now: البرمجة, الهندسة, الطب, القانون, اللغات, الفن. No courses moved.
- Note: after `purge_caches` the script sends the «categories changed» cache event, otherwise open sessions keep the
  old list for up to 10 minutes.
- `rollback` hides the category (not deleted) and moves it to the end.

### Profile page: no «إعادة تعيين الصفحة إلى الوضع الافتراضي» (`profile_reset_2026-12-08`)
- Lock: `moodle/user:manageownblocks` is Prohibit for the Authenticated user role, so users cannot turn on editing
  on their profile page (it only controls the profile page blocks; personal details stay editable).
- Hide: `MISHKAT PROFILE-RESET` block in Academi Custom CSS hides the reset button on the profile page for everyone,
  admins included (they ignore permissions). The Dashboard reset button is unchanged.
- `rollback` puts the old permission back and removes the CSS block.
