Front page promoted courses section: title and sentence  -  2026-12-07
DB backup before each change: C:\Moodle\backups\db (2026-12-07, log OK)
Old values: promoted_desc_old_value.json (theme_academi/promotedtitle and promotedcoursedesc)

What changed (Academi settings via set_config; core and theme files untouched).
Requested by the platform manager: the platform is for the general public (trainers and learners).
 - Title    old «باقة التأسيس والانطلاق»  ->  new «ابدأ رحلة التعلّم»
 - Sentence old «بوابتك الاحترافية لأهم مهارات سوق العمل ومهارات الحياة اليومية»
            new «دورات تأسيسية تناسب كل من يرغب بالتعلّم، من المبتدئ إلى المتقدّم»
 Tested: the front page shows the new title and sentence; the old title is gone.

Rollback (PowerShell) - brings back both the old title and the old sentence:
 C:\Moodle\server\php\php.exe C:\Moodle\backups\promoted_desc_2026-12-07\promoted_desc.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
