UI phase 2 - front page  -  2026-12-05
DB backup before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_20-38.sql (OK)
Old values: phase2_old_values.json (hero section summary before the buttons)

What changed (course_update_section + Custom CSS; theme files and core untouched):
 5. Hero video buttons - added inside front page section 1 summary (course_sections id=6),
    between <!-- MISHKAT CTA START --> and <!-- MISHKAT CTA END -->:
      "تصفّح المقررات" -> /course/           (everyone)
      "تسجيل الدخول"   -> /login/index.php   (visitors only)
      "مقرراتي"        -> /my/courses.php    (logged-in users only)
    Desktop/tablet: over the video, under the slogan. Phones (<768px): in a row under the video.
 6. Course package cards: white card with shadow; course title shown under the image + "ابدأ الآن" button
    (part of the course link, so it opens the course). Theme fixed height 280px overridden with height:auto.
 8. Section headings (package / features / identity): deep green #0f5132 (from the video) + gold #c39237 underline.
    CSS: Custom CSS block "MISHKAT PHASE2 - START/END".

20:46 revision (DB backup moodle_db_2026-12-05_20-46.sql), on request:
    buttons REMOVED from the video (section summary back to the video only).
    Instead (all pages): top-bar "تسجيل الدخول" = white pill button; menu "المقررات الدراسية"
    and "مقرراتي" (logged-in users) = green pills; gold on hover.

20:52 revision (DB backup moodle_db_2026-12-05_20-52.sql), on request:
    menu items are plain again (no green pill) - all menu items look the same; top-bar login pill kept.
    Menu item renamed "المقررات الدراسية" -> "تصفّح المقررات" (core/custommenuitems, link /course/ unchanged).
    Rollback of the rename only: php menu_label.php rollback   (old value in menu_label_old_value.json)

21:44 (DB backup moodle_db_2026-12-05_21-43.sql): whole course card is one link (image link stretched over the
    card with .thumb a::after), so image, title, "ابدأ الآن" and empty space all open the course. Same block/rollback.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\ui_phase2_2026-12-05\phase2.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
(Note: hero_video.php rollback restores the section summary to before the video, which also removes these buttons.)
