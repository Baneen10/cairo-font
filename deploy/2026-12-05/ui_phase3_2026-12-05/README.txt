UI phase 3 - front page polish  -  2026-12-05
DB backup before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_20-55.sql (OK)

What changed (Custom CSS block "MISHKAT PHASE3 - START/END" only; content, theme files, core untouched):
 9.  "هويتنا الأكاديمية": cut-off light-green square on the right removed (#marketingspot::before hidden),
     section background cream #f8f5ee like the video, card top borders deep green #0f5132.
 12. Phones (<576px): top bar on one line - phone number + login button (email hidden on phones only).
 13. Phones: hero video taller, 16:7 (137px -> 164px at 375px wide); name and lamp stay visible.
 14. Phones: section headings 34px -> 24px.
 Not done (need a decision): 10 header logo on the front page (hidden earlier on request), 11 numbers section.

21:07 update (DB backup moodle_db_2026-12-05_21-07.sql), on request:
 - identity section: plain white, no wrapper (beige removed; the content's inline #f7f9f6 box made transparent by CSS)
 - texts (texts.php, old values in texts_old_values.json):
     theme_academi/mspotcontent  "تجمع بين المعرفة الأكاديمية والتطبيق العملي" -> "قائمة على المعرفة الأكاديمية"
     theme_academi/sitefeaturetitle  lang:sitefeaturesdefault ("مميزات موقعنا") -> "ما تقدّمه مِشكاة الأسباط"
   Rollback of the texts only: php texts.php rollback

21:17 update (DB backup moodle_db_2026-12-05_21-16.sql), on request:
 - "باقة التأسيس والانطلاق" (+ subtitle) and "ما تقدّمه مِشكاة الأسباط" headings centred, gold underline centred
 - package cards centred (slick track auto margins). Same CSS block, same rollback.
 - Four feature cards: left with the user's original texts (decided 21:10).

21:29 footer (DB backup moodle_db_2026-12-05_21-29.sql), all pages, Custom CSS block "MISHKAT FOOTER - START/END":
 - three footer columns centred and starting on the same top line
 - footer logo 150px -> 90px high and centred, so its text sits level with the other columns
 - gold underline under "اتصل بنا" / "تابعنا"; social icons centred; phones: columns stacked, centred
 21:35 (DB backup moodle_db_2026-12-05_21-34.sql): desktop/tablet - logo area and "اتصل بنا"/"تابعنا" heading
   areas get the same fixed height (100px + 16px), so description, contact lines and social icons start on one line.
 21:37 (DB backup moodle_db_2026-12-05_21-37.sql): footer logo 90px -> 130px high; logo/heading areas 100px -> 136px
   (content still on one line).
 21:39 (DB backup moodle_db_2026-12-05_21-39.sql): "اتصل بنا"/"تابعنا" (+ gold line) vertically centred in their
   area = level with the middle of the logo. Content line unchanged.
 Rollback of the footer only: php footer.php rollback

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\ui_phase3_2026-12-05\phase3.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
