Course certificates redesign (mod_customcert)  -  2026-12-06
DB backup before the change: C:\Moodle\backups\db (backup of 2026-12-06 ~09:5x, log OK)
Old values: certificate_old_values.json (old page + 6 old elements of the Excel certificate)
            old_bg\Gemini_Generated_Image_rbm1chrbm1chrbm1.jpg (old background; also still in Moodle, course context, untouched)

What changed (mod_customcert API; core, plugin and theme code untouched):
 1. New background C:\Moodle\branding\certificate_bg_a4_landscape.jpg (A4 landscape, 300 dpi, no text on it),
    drawn by make_background.ps1 from 11-icon-white.png + name_only.png, uploaded to the customcert shared image
    library (system context). JPEG on purpose: a 300 dpi PNG made the PDF run out of PHP memory (128 MB).
 2. Excel certificate (template 2): page A4 landscape 297x210, old elements replaced by 13 new ones:
    background, title, "تُمنح هذه الشهادة إلى", student name, "تقديراً لإتمام متطلبات المقرر بنجاح:", course name,
    wishes line, issue date (Arabic month), date / signature labels, QR code + verification code (top left).
    Font: FreeSerif (freeserif / freeserifb). The Cairo and Tajawal PDF fonts installed in Moodle miss Arabic
    letter forms (boxes instead of letters), FreeSerif renders Arabic correctly.
 3. Site template "قالب شهادة مِشكاة الأسباط" (id 4): copy of the new design
    (Site admin > Plugins > Custom certificate > Manage templates; use "Load template" in any certificate).
 4. AI Tools (course 4): new certificate "شهادة اتمام المقرر الدراسي" (cm 29, top section), loaded from the site template.
 Note: while building, the image element's form-only upload step emptied the shared (system) image area once;
 it only held our own new background at that moment (no site templates existed before), and the script no
 longer uses that step.

Previews: preview_excel.pdf, preview_ai_tools.pdf (here).

Rollback (PowerShell) - Excel certificate back to the old design; AI Tools certificate hidden; site template kept:
 C:\Moodle\server\php\php.exe C:\Moodle\backups\certificate_design_2026-12-06\certificate_design.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php

AI Tools certificate condition (2026-12-06 10:17, DB backup OK before):
 - cm 29 moved from section 0 (عام) to the last section (المستوى الثاني).
 - Open only with a grade >= 80% in "اختبار المستوى الاول" (grade item 9). Old values: ai_cert_condition_old.json
 - Tested with a temporary student inside a rolled-back transaction: no attempt / 7 = locked, 8 / 10 = open.
 Rollback:
  C:\Moodle\server\php\php.exe C:\Moodle\backups\certificate_design_2026-12-06\ai_cert_condition.php rollback
  C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
