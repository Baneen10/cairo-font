Teacher ratings ("نخبة التدريسيين")  -  2026-12-05
DB backup before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_23-00.sql (OK)
Original page: teachers.php.original (copy of C:\Moodle\server\moodle\teachers.php before the change)

What was added (no core / theme files changed):
 1. New plugin C:\Moodle\server\moodle\local\mishkatrating (installed with admin\cli\upgrade.php)
    - table local_mishkatrating: teacherid, courseid, userid, rating (1-5), commenttext, timecreated, timemodified
      (one rating per student + teacher + course; a student can update it)
    - rate.php     : rating form (stars + optional comment). Only active students of the teacher's courses can rate.
                     The teacher and site admins cannot rate.
    - comments.php : admins/managers (capability local/mishkatrating:viewall) see all ratings with student names;
                     a teacher sees only their own ratings and comments, WITHOUT student names.
    - Visitors/everyone see only the stars, the average and the number of ratings. Comments are never public.
 2. teachers.php (custom page, not core):
    - open to visitors (unless "Force users to log in" is turned on in site settings)
    - under each teacher name: stars + average + count, or "لا توجد تقييمات بعد"
    - buttons: "قيّم الأستاذ" (students who may rate), "عرض الملف الشخصي" (logged-in users, as before),
      "التقييمات والتعليقات" (admins, and the teacher on their own card)
    - brand colours (#0f5132 / gold #c39237)
 Note: the upgrade tool also stored empty default settings of the installed (not used) themes Moove and Snap.
 Note: PHP opcache re-checks changed files every 10 minutes (opcache.revalidate_freq=600), so edits to PHP files
       can take up to 10 minutes to show.

23:18 (DB backup moodle_db_2026-12-05_23-18.sql), on request - profile privacy:
 a) teachers.php: "عرض الملف الشخصي" button shown to site admins / user managers only
    (copy before this change: teachers.php.before_profile_button)
 b) Site setting hiddenuserfields (was empty, saved in hiddenuserfields_old_value.txt) =
    timezone, firstaccess, lastip, mycourses, groups      ("آخر دخول" lastaccess kept visible, on request)
    Rollback of b) only:
      C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\cfg.php --name=hiddenuserfields --set=""
 Note: teachers who share a course still see the "التقارير" links and, inside the course, hidden fields
       (Moodle gives course teachers that capability). Advice given: separate teacher account for the site admin.

23:25 (DB backup moodle_db_2026-12-05_23-25.sql), on request - site-wide reports leak fixed:
 Cause: user 4 (Noor Amer) had role "editingteacher" on the SITE FRONT PAGE (course 1), which gives site-wide
        logs/reports of every user. In the real courses she is a student.
 a) frontpage_role.php: that front page role removed with role_unassign (details in frontpage_role_old.json).
    Her student roles in courses 3 and 4 kept. Checked after: site report/log, outline, stats, grades = no.
    Rollback: C:\Moodle\server\php\php.exe C:\Moodle\backups\teacher_rating_2026-12-05\frontpage_role.php rollback
 b) teachers.php lists teachers of real courses only (front page excluded) - copy before: teachers.php.before_site_filter
    Result: Noor Amer no longer listed (she teaches no course).

23:33 (DB backup moodle_db_2026-12-05_23-33.sql), on request - admin uploads all content, the lecturer name is shown:
 a) lecturer_role.php: new role "مُحاضِر" (shortname lecturer, id 9), course level only, ZERO capabilities
    (cannot edit/upload, no reports, no grades; can open the course it is enrolled in). Managers may assign it.
 b) Site setting coursecontact 3 (editingteacher) -> 9 (lecturer): the course listings / course info show
    "مُحاضِر: <name>". Old value in lecturer_role_old.json.
 c) teachers.php + local/mishkatrating/lib.php use the "lecturer" role instead of "editingteacher"
    (copies before: teachers.php.before_lecturer, mishkatrating_lib.php.before_lecturer).
    No lecturers yet -> teachers page shows "سيتم الإعلان عن المحاضرين قريباً."
 Tested in a rolled-back transaction (nothing kept): lecturer has no edit/report/grade rights, a student of the
 course can rate the lecturer, the admin cannot, course contact shows "مُحاضِر: <name>".
 How to add a lecturer: course > المشاركون > تسجيل مستخدمين > choose the user + role "مُحاضِر".
 Rollback: php lecturer_role.php rollback (course contacts back; role kept, unused) and copy the two .before_lecturer
           files back over teachers.php and local\mishkatrating\lib.php, then purge caches.

Rollback (PowerShell) - nothing deleted, all ratings kept:
 1) old teachers page back:
    Copy-Item C:\Moodle\backups\teacher_rating_2026-12-05\teachers.php.original C:\Moodle\server\moodle\teachers.php -Force
 2) switch ratings off (rate page closed, stars hidden):
    C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\cfg.php --component=local_mishkatrating --name=enabled --set=0
    (switch on again: --set=1)
 3) C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
