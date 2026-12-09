Activity completion labels  -  2026-12-07
DB backup before each change: C:\Moodle\backups\db (2026-12-07, log OK)

1. Clearer Arabic wording (completion_labels.php; Language customisation tool, Arabic only; old values in
   completion_labels_old_values.json - none were customised before):
   core_course     completion_automatic:todo     «للقيام به:»          -> «المطلوب:»
   core_course     completion_automatic:done     «منجز:»               -> «تم:»
   core_course     completion_automatic:failed   «فشل:»                -> «لم يتحقق:»
   core_completion detail_desc:receivegrade      «تلقي علامة»          -> «الحصول على درجة»
   core_completion detail_desc:receivepassgrade  «يحرز درجة النجاح»    -> «الحصول على درجة النجاح»
   Shown on every activity. Checked: Moodle returns the new texts.

2. Hide «الحصول على درجة» when «الحصول على درجة النجاح» is also shown (hide_grade_badge.php; core
   additionalhtmlfooter block <!-- MISHKAT HIDE-GRADE-BADGE START/END -->; old value hide_grade_badge_old_value.json).
   Pass-grade completion always includes "receive a grade", so the second line was repeating it. Activities that
   only need a grade keep their line. Display only: completion rules unchanged.
   Tested in the browser: both lines -> first hidden; grade line alone -> stays.
   Fix (same day): the course-page completion pop-up lines use Bootstrap .d-flex (display:flex !important), so the
   line is now hidden with "important". Re-tested with the pop-up markup: computed display none / flex.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\completion_labels_2026-12-07\hide_grade_badge.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\backups\completion_labels_2026-12-07\completion_labels.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
