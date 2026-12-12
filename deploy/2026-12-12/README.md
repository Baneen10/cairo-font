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
