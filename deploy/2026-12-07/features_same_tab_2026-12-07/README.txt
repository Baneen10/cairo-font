Front page feature boxes open in the same tab  -  2026-12-07
DB backup before the change: C:\Moodle\backups\db (2026-12-07, log OK)
Old value: features_same_tab_old_value.json (core additionalhtmlfooter before the change; contains the signup-form
script, so it has field names like id_password - no secrets)

What changed (core additionalhtmlfooter block <!-- MISHKAT FEATURES-SAME-TAB START/END -->; core and theme files untouched):
 - Front page «ما تقدّمه مِشكاة الأسباط»: the four box titles now open in the same tab:
   «مجالات متجددة تواكب العصر» (/featured_courses.php), «نخبة تدريسية...» (/teachers.php),
   «شهادات ترفع قيمتك...» (/certificates_catalog.php), «يمكنك أن تكون من ضمن الكادر...» (/join_teacher.php).
 - Why a script: the Academi template academi_blocks.mustache hard-codes target='_blank' (no setting for it).
   Only links to pages of this site are changed. Without JavaScript they open in a new tab as before.
 Tested: all four links have no new-tab target; front page -> «نخبة تدريسية» (same tab) -> «رجوع» -> front page.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\features_same_tab_2026-12-07\features_same_tab.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
