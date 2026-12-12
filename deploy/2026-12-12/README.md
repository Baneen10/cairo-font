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

### «لوحة التحكم» hidden for members; the page is called «الملف الشخصي»
- DB backup: `moodle_db_2026-12-12_10-21.sql` (OK).
- Goal (hers): members and lecturers reach everything from «الملف الشخصي» in the picture menu; no «لوحة التحكم».
- `local_mishkatsettings` 2026121200 (1.1), new setting «إخفاء «لوحة التحكم» عن المشتركين والمحاضرين»
  (`local_mishkatsettings/hidedashboard`, on by default). For everyone except site admins, the head hook adds:
  - CSS hiding the `/my/` link in the top menu, its «المزيد» dropdown and the phone drawer;
  - a script renaming the Dashboard heading and browser-tab title «لوحة التحكم» → «الملف الشخصي».
- The Dashboard itself is NOT turned off (turning it off would send everyone to «مقرراتي» and lose the cards).
- Admin: no change (link, title and classic profile stay).
- Roll back: untick the setting. Nothing is deleted.

### Picture menu: التقديرات، الملفات الخاصة، التفضيلات moved into «الملف الشخصي»
- DB backup: `moodle_db_2026-12-12_10-31.sql` (OK).
- `blocks/mishkatwelcome` 2026121202 (1.3): «روابط سريعة» gets «الملفات الخاصة» (`/user/files.php`, if the user may
  manage own files) and «التفضيلات» (`/user/preferences.php`). «تقديراتي» was already there.
- `local_mishkatsettings` 2026121201: with «إخفاء لوحة التحكم…» on, the head hook also hides, for non-admins only, the
  picture-menu items التقديرات / الملفات الخاصة / التفضيلات and the divider before التفضيلات. The menu setting
  (`customusermenuitems`) is unchanged, so the admin's menu keeps all items.
- Members' picture menu: الملف الشخصي، الإعدادات، تسجيل الخروج.
- Roll back: untick the same setting (brings back «لوحة التحكم» and the three menu items). Nothing is deleted.

### «الملف الشخصي» (members' Dashboard) in two columns
- DB backup: `moodle_db_2026-12-12_10-40.sql` (OK).
- `local_mishkatsettings` 2026121202: for non-admins (with «إخفاء لوحة التحكم…» on) the head script adds the class
  `mishkat-member` to `<html>`.
- `blocks/mishkatwelcome` 2026121203 (1.4) `styles.css`, only under `html.mishkat-member #page-my-index`:
  CSS grid, 1080px wide: welcome (full width) | «روابط سريعة» + «المطلوب منك» | «مقرراتي» (full width) |
  «شهاداتي» + «حسابي». Cards in one row have the same height. One column at 991px and below.
- Admin: never gets the class, so the admin Dashboard stays one column as before.
- Roll back: untick the same setting, or remove that CSS block. Nothing is deleted.

### 15 notification types switched off and hidden for members and lecturers
- DB backup: `moodle_db_2026-12-12_11-07.sql` (OK).
- Her choice, after being told what members will miss (forum posts, grade changes, course welcome message).
- `local_mishkatsettings` 2026121203 (1.2):
  - `classes/notifications.php` - the list (`OFF`): feedback submission + reminder, forum posts + digests, lesson
    graded essay, badge recipient + creator, learning-plan comment, competency comment, insights, contact requests,
    async backup/restore, grade notifications, report-builder schedule, course welcome message.
  - setting «إخفاء إشعارات غير مطلوبة عن المشتركين والمحاضرين» (`hidenotifications`, on).
  - head hook: for non-admins, hides those rows on «تفضيلات الإشعارات» (and the then-empty headings
    الإفادة / منتدى / الدرس).
  - `db/events.php`: `user_created` observer switches them off in every new non-admin account.
- `notifications_off_2026-12-12/notifications_off.php`: user preference `message_provider_<type>_enabled = none` for
  every existing non-admin account (5 accounts; the admin, user 2, left alone). Old values saved next to the script.
  Checked: new-account observer works (probe inside a rolled-back transaction, nothing kept).
- Note: «جدولة منشئ التقارير» by e-mail is forced on by the site, so it can't be switched off per user; it only reaches
  people the admin sends scheduled reports to.
- Roll back: `php notifications_off.php rollback`, then untick the setting (rows come back, new accounts get the
  site defaults). Nothing is deleted.

### Members' «الملف الشخصي» styled like the approved preview
- Her request: the page should look like `previews/profile_grid_preview.html`.
- `block_mishkatwelcome` 2026121204 (1.5): colour icons in «روابط سريعة» (full name kept as tooltip), shorter names
  (منشوراتي / نقاشاتي / أجهزتي), and CSS (only under `html.mishkat-member`, so the admin page is unchanged):
  gold top line and light green welcome card, round avatar with gold ring, buttons as in the preview,
  «المطلوب منك» without its filter / sort / search bar, dark-mode colours.
- Roll back: `git revert` this commit, then purge caches.

### «مراسلة» button removed from «الإعدادات»
- `local_mishkatsettings` head hook: for non-admins, hides `.header-button-group` (the message-yourself button)
  on `/local/mishkatsettings/index.php`. Admin unchanged. Roll back: revert this commit.

### «الوصف» hidden on «تعديل الملف الشخصي»
- Same head-hook style for non-admins: `#page-user-edit #fitem_id_description_editor` hidden. No account had a
  description (only the built-in guest), so nothing is lost; HTML there was already cleaned (trusttext off).
  Admin unchanged. Roll back: revert this commit.

### «شهاداتي» card shows the course name
- DB backup 11:44 (OK). `block_mishkatwelcome` 2026121205 (1.6): each certificate line shows the course name
  (bold), then «certificate name · date» in small text. For everyone, admin included (her choice).
- Roll back: revert this commit, then purge caches.

### More fields hidden on «تعديل الملف الشخصي»
- Non-admins: MoodleNet profile, picture description, and the sections «الأسماء الإضافية», «الاهتمامات»,
  «اختياري» (idnumber, institution, department, phones, address). Hidden only; stored values untouched.
  Then (her request) «اختياري» shown again with only «الهاتف» (phone1).
  Admin unchanged. Roll back: revert this commit.

### «المنطقة الزمنية» lists the same countries as «إختر البلد»
- Non-admins, `user/edit.php`: head-hook JS keeps only one time zone per allowed country (`allcountrycodes`), named
  and ordered like the country list; العراق = site time zone (99, Asia/Baghdad). A user's existing value outside
  the list stays selectable. Options are a subset of Moodle's own, so form validation is unchanged.
  Admin unchanged. Roll back: revert this commit.

### «?» footer button hidden for everyone except the admin
- `local_mishkatsettings` head hook (now also runs for visitors and guests, for this rule only): hides
  `[data-region="footer-container-popover"]` when the viewer is not a site admin. Its links (support, profile,
  log out) are already in the user menu and the «الدعم» button. Roll back: revert this commit.

### «الإعدادات» removed from the picture menu
- Non-admins: user-menu item `/local/mishkatsettings/index.php` hidden (same CSS as التقديرات / الملفات / التفضيلات).
  The «الإعدادات» button on «الملف الشخصي» stays. Admin unchanged. Roll back: revert this commit.

### «شهاداتي» removed from «روابط سريعة»
- `block_mishkatwelcome`: the certificates link is no longer in the quick links (the «شهاداتي» card has
  «عرض جميع الشهادات»). Quick links are members-only, so the admin is unchanged. Roll back: revert this commit.

### Two test lecturer accounts
- DB backup 12:47 (OK). `test_lecturers_2026-12-12/create_test_lecturers.php`: lecturer1 (أحمد حسن, id 10,
  Microsoft Excel2026) and lecturer2 (زينب كريم, id 11, Artificial Intelligence Tools), fake example.com e-mails,
  enrolled with the «مُحاضِر» role (no capabilities). Passwords appended to the local test_accounts.txt (not in git).
- Their names now show on those courses, «نخبة المحاضرين» and the lecturer ratings - remove before launch.
- Roll back / before launch: `php create_test_lecturers.php rollback` (unenrol + suspend, nothing deleted).
- Follow-up: on phones the same footer content is shown inline (`#page-footer .footer-content-popover`: support,
  «تم دخولك بصفة», «التبديل إلى القالب القياسي», «مشغل بواسطة»); hidden too for non-admins.

### Lecturer (مدرّب/ة) profile page, as in the approved preview
- DB backup 13:37 (OK). `local_mishkatsettings` 2026121204 (1.3).
- New public page `local/mishkatsettings/lecturer.php?id=` (only for users with the «مُحاضِر» role in a course;
  anyone else goes to /teachers.php): picture, title + name, position, country / degree / course count, stars,
  «قيّم المدرّب» (only for members allowed to rate), bio, courses with images, expertise tags, rating distribution.
  «آخر التعليقات» and «التقييمات والتعليقات» only for the admin and the lecturer (comments are private).
- The admin fills the information there («تعديل معلومات المدرّب», admin only): title / degree / expertise in user
  preferences `mishkat_lec_*`, position in the standard department field, bio in the standard description
  (plain text) - both also shown on «نخبة المحاضرين».
- Hook `before_http_headers`: `user/profile.php?id=` and `user/view.php?id=` of a lecturer open the new page for
  everyone except the admin (admin keeps Moodle's page).
- `teachers.php`: «عرض الملف الشخصي» shown to everyone, pointing to the new page.
- Test trainer زينب كريم (id 11) filled with the preview's sample text.
- Roll back: revert this commit, purge caches.

### «إحصائيات المنصة» band on the front page
- `local_mishkatsettings` 2026121205 (1.4): `classes/stats.php` + `before_footer_html_generation` hook (front page
  only, everyone incl. visitors and the admin). Live numbers: visible courses, members (not admins / lecturers /
  guest), lecturers (role «مُحاضِر»), issued certificates. Look as in `previews/stats_preview.html`; placed right
  after «هويتنا الأكاديمية» (flex order 1). Setting «عرض إحصائيات المنصة في الصفحة الرئيسية» (`showstats`, on).
- Roll back: untick the setting (instant), or revert this commit.
- Follow-up (her request): transparent look in the page colours (green icons in light circles, gold numbers,
  thin separators); order rule made as specific as the theme's front-page ordering rule so it sits before
  «ابدأ رحلة التعلّم».
- Follow-up: the numbers count up from 0 (1.8 s, ease-out) when the band scrolls into view, once. Skipped when the
  visitor asks for reduced motion or the browser has no IntersectionObserver (the real number stays in the HTML).
