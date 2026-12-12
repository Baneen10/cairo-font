# 2026-12-12

DB backup before the changes: `C:\Moodle\backups\db\moodle_db_2026-12-12_08-37.sql` (backup_log.txt: OK).

### «الإعدادات»: a choice is saved the moment it is picked
- She chose «داكن» / «English» but nothing changed: the «حفظ» button was at the bottom of the page, out of sight,
  and was never pressed (the server log showed no save request). Saving itself worked.
- `local/mishkatsettings/index.php`: clicking a language or appearance option submits the form straight away
  (small inline script). The «حفظ» button is now inside `<noscript>`, shown only if JavaScript is off.
- Roll back: put the `<button type="submit" class="msett-save">` back outside `<noscript>` and remove the script
  under the form (or `git checkout` the previous version of the file).

### «رجوع» on footer pages goes straight to the front page
- Before: opening «نخبة تدريسية» → «شهادات موثّقة» → «درّس معنا» from the footer, «رجوع» walked back through each one.
- Now on the 8 footer pages (featured_courses, teachers, certificates_catalog, join_teacher, about, faq, privacy,
  terms) «رجوع» goes to the front page: if the front page is earlier in this tab's history it jumps back to it
  (the footer pages after it drop out of the back path), otherwise it opens the front page in place of the current page.
  Other pages keep the old behaviour.
- `back_home_2026-12-12/back_home.php` patches the existing MISHKAT BACK-BUTTON block in `additionalhtmlfooter` in place
  (two exact replacements; the old full value is saved next to the script on the server, first run only).
- Roll back: `php back_home.php rollback`.

### «رجوع» on the picture-menu pages goes straight to the front page too
- DB backup: `moodle_db_2026-12-12_08-44.sql` (OK).
- Pages: الملف الشخصي (`/user/profile.php`), التقديرات (`/grade/report/overview/index.php`), الملفات الخاصة
  (`/user/files.php`), الإعدادات (`/local/mishkatsettings/index.php`), التفضيلات (`/user/preferences.php`), only when
  opened from the menu (no `?query`). A lecturer's profile `profile.php?id=…` opened from a list keeps the old behaviour.
- `back_home_2026-12-12/usermenu_back.php` adds one line after the footer-pages line (needs `back_home.php` applied).
- Roll back: `php usermenu_back.php rollback`.

### «خطط التعلم» hidden, «الكفاءات» kept
- DB backup: `moodle_db_2026-12-12_08-55.sql` (OK).
- She does not use learning plans. Competencies stay on: the framework «مستوى كفاءة Excel» (3 competencies, linked to
  the Excel course) keeps working.
- `hide_learningplans_2026-12-12/hide_lp.php` appends a marked block to the Academi Custom CSS
  (`theme_academi/customcss`; old value saved next to the script on the server, first run only). It hides:
  - every link to `/admin/tool/lp/plans.php` (the «خطط التعلم» line in the profile, «متنوع» card) and its list item;
  - the «خطط التعلم / ليست هناك خطة تعلم…» part under each competency on the course competencies page.
- The page itself still opens if someone types its address; nothing is turned off or deleted.
- Roll back: `php hide_lp.php rollback`.

### Profile «التقارير»: the front-page «التقديرات» link hidden
- DB backup: `moodle_db_2026-12-12_09-01.sql` (OK).
- The link `/course/user.php?mode=grade&id=1&user=…` opens grades for the front page (course id 1), which has no
  activities, so it is always empty. Only admins see it. «جلسات المستعرض» and «نظرة عامة على التقديرات» stay.
- `hide_sitegrades_2026-12-12/hide_sitegrades.php` appends a marked block to the Academi Custom CSS, profile page only
  (`#page-user-profile`); links to real courses (id=3, id=11…) are not matched. Old value saved next to the script.
- Roll back: `php hide_sitegrades.php rollback`.

### Cron runs every minute (no more "4 minutes" warning)
- `C:\Moodle\cron\moodle_cron.vbs` (outside git): `admin\cli\cron.php --keep-alive=0`, so each run does the due tasks
  once and exits; the Windows task «Moodle Cron» starts it again every minute. Before, each run stayed alive ~3 minutes
  (Moodle's default keep-alive) and the admin page warned about a 4-minute gap although tasks ran every minute.
- Roll back: copy `moodle_cron_old_2026-12-12.vbs` (same folder) over `moodle_cron.vbs`.
- Note: the task is set to "No Start On Batteries" - on a laptop running on battery, cron does not start.

### Profile merged into the Dashboard («لوحة التحكم»)
- DB backup: `moodle_db_2026-12-12_10-02.sql` (OK).
- `blocks/mishkatwelcome` version 2026121200 (release 1.1), two new cards and a bigger welcome card:
  - welcome: picture, «مرحباً …», e-mail, country, last login, tasks this week; buttons «تعديل بياناتي وصورتي»
    (`/user/edit.php`), «الإعدادات» (only if local_mishkatsettings is on), «الدعم».
  - `links` «روابط سريعة»: شهاداتي، تقديراتي، منشوراتي بالمنتدى، نقاشاتي بالمنتدى، مدونتي (only if blogs are on),
    أجهزتي المسجّلة (= «جلسات المستعرض»).
  - `account` «حسابي»: username, first access, number of courses, number of certificates.
  - Dark-mode colours for all three in the block's `styles.css`.
- `dashboard_profile_2026-12-12/dashboard_profile.php` adds the two cards (links after welcome, account at the end) to
  the default Dashboard AND to every user's own Dashboard copy (nobody reset, nothing deleted). Ids saved next to the
  script. Roll back: `php dashboard_profile.php rollback` (removes only those cards).
- `dashboard_profile_2026-12-12/menu_profile.php`: picture menu «الملف الشخصي» now opens `/my/`.
  `/user/profile.php` still works (lecturers and members open each other's profiles there; after «تعديل بياناتي»
  Moodle returns to it). Roll back: `php menu_profile.php rollback`.
- `back_home_2026-12-12/usermenu_back.php` updated: «رجوع» on the Dashboard (`/my/`) goes to the front page too.
- Admin: the admin's Dashboard gets the same cards; site administration pages are not touched.

### Admin Dashboard kept as it was (same day, after her review)
- DB backup: `moodle_db_2026-12-12_10-15.sql` (OK).
- `blocks/mishkatwelcome` 2026121201 (1.2): for site admins the welcome card is the old short one (hello, tasks, «الدعم»)
  and the «روابط سريعة» / «حسابي» cards return empty content, so Moodle does not show them. Members keep the new cards.
- New `local/mishkatsettings/profile.php`: site admins -> `/user/profile.php`, everyone else -> `/my/`.
  `menu_profile.php` now points «الملف الشخصي» to it (old menu saved; `php menu_profile.php rollback`).
- Checked from the command line as admin (old card only) and in the browser as student2 (new cards, menu -> /my/).
