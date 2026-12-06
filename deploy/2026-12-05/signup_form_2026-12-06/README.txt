New account page (/login/signup.php)  -  2026-12-06
DB backups before the change: C:\Moodle\backups\db\moodle_db_2026-12-06_00-00.sql (OK)
                              C:\Moodle\backups\db\moodle_db_2026-12-06_00-01.sql (OK, country sort re-run)
Old values: signup_form_old_values.json

What changed (core signup form untouched):
 1. Site setting allcountrycodes (was empty = all 250) -> 24 countries: 22 Arab League countries + Turkey + Iran
    (applies to the whole site, e.g. profile editing too).
 2. Site setting country (default country) -> IQ (was empty).
 3. core additionalhtmlfooter block <!-- MISHKAT SIGNUP START/END --> (signup page only):
    - order: الاسم الأول، الاسم الثاني، اسم المستخدم، الدولة، المدينة/البلدة، كلمة المرور، تأكيد كلمة المرور، البريد الإلكتروني
    - "الاسم الأخير" label -> "الاسم الثاني" on this page only (the field is still Moodle lastname)
    - countries: Iraq, Kuwait, Saudi Arabia, Jordan, Syria, Turkey, Iran first, then the rest A-Z; search box above
    - password rules as text inside the field + live checklist (✓ green / ✗ red) under it while typing
    - "تأكيد كلمة المرور": checked in the browser only (not sent); submit blocked with a red message if different
    - email once: the confirmation field is hidden and filled with the same email automatically
 Tested in the browser (nothing submitted): order, country search, checklist, mismatch blocks submit; mobile no
 horizontal scroll. If JavaScript is off the page falls back to the original Moodle form.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\signup_form_2026-12-06\signup_form.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
