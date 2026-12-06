Courses page ("تصفّح المقررات", /course/)  -  2026-12-05
DB backups before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_21-58.sql (OK)
                              C:\Moodle\backups\db\moodle_db_2026-12-05_22-00.sql (OK, gap fix re-run)
Old values: courses_page_old_values.json

What changed (official APIs: core_course_category, File API, set_config; core and theme files untouched):
 1. Category names (on request):
      id 4 "فئة الطلاب / الهندسة"  -> الهندسة   (has the 2 courses: Excel, AI Tools)
      id 3 "فئة الشركات / الصحة"   -> الطب
      id 5 "فئة الجامعات / اللغات" -> اللغات
      id 7 "الفن"                  -> الفن (unchanged)
      NEW id 8                     -> القانون
    Order: الهندسة, الطب, القانون, اللغات, الفن. All visible.
 2. Custom CSS block "MISHKAT COURSES - START/END" (course index + category pages):
    page heading deep green + gold line; category bars = white cards with green edge (gold on hover),
    gold arrow, even gaps; category menu + search box in brand colours; courses inside a category = white cards;
    phones: course image above the text.
 3. core_admin/logocompact (logo at the top of the mobile menu): Gemini image -> 11-icon-white.png
    (old file kept in its file area).

22:05 (DB backup moodle_db_2026-12-05_22-05.sql), on request: main all-courses page (/course/) only -
    heading "مِشْكَاةُ الأَسْبَاطِ" + gold line hidden. Category pages still show their own name. Same CSS block.

22:08 (DB backup moodle_db_2026-12-05_22-08.sql), on request: «الكل» option at the top of the category menu
    (-> /course/index.php, all categories; shown selected on the main page). The menu is built by core, so a small
    script was added to core additionalhtmlfooter between <!-- MISHKAT ALL-CATEGORIES START/END -->
    (existing footer HTML kept; old value in all_option_old_value.json).
    Rollback of this only:
      C:\Moodle\server\php\php.exe C:\Moodle\backups\courses_page_2026-12-05\all_option.php rollback
      C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php

22:37 (DB backup moodle_db_2026-12-05_22-37.sql), on request: course descriptions (course_desc.php)
    - Ready template for new courses: C:\Moodle\branding\course_description_template.html (fill the [[ ]] fields)
    - Example courses 3 (Excel) and 4 (AI Tools): description rewritten with the template in Modern Standard Arabic
      (update_course); missing info = "يُحدَّد لاحقاً". Old descriptions in course_desc_old_values.json.
    - Custom CSS block "MISHKAT COURSE DESC": template look; category pages show only the intro.
    - core additionalhtmlfooter block <!-- MISHKAT COURSE-MORE -->: "التفاصيل والاشتراك" button under each course
      on category pages -> /course/info.php?id=N (public info page; course content still needs login).
    Rollback of this only:
      C:\Moodle\server\php\php.exe C:\Moodle\backups\courses_page_2026-12-05\course_desc.php rollback
      C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php

22:48 (DB backup moodle_db_2026-12-05_22-48.sql), on request: course info page - "معلومات المساق" heading hidden,
    course name 30px deep green (24px on phones). Same CSS block / rollback as course_desc.php.

Rollback (PowerShell) - names back, القانون HIDDEN (not deleted), old compact logo back, CSS removed:
 C:\Moodle\server\php\php.exe C:\Moodle\backups\courses_page_2026-12-05\courses_page.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
