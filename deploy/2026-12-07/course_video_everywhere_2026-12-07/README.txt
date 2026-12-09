Course intro video everywhere a course appears  -  2026-12-07
DB backup before the change: C:\Moodle\backups\db (2026-12-07, log OK)
Old value: course_video_everywhere_old_value.json (core additionalhtmlfooter before the change)
Builds on course_video_2026-12-06 (videos stored in the course descriptions, shown on /course/info.php).

What changed (core additionalhtmlfooter block <!-- MISHKAT COURSE-VIDEO-EVERYWHERE START/END -->; core and theme files untouched):
 - Enrolment page (/enrol/index.php?id=..): the video above the description.
 - Inside the course (/course/view.php?id=..): NO video. It was added first, then removed the same day at the
   owner's request (enrolled students do not need the intro video). Checked: the footer no longer has that code.
 - Course info page: unchanged.
 - NOT added (user's choice): course cards («باقة التأسيس والانطلاق», Dashboard, featured page), course images,
   course lists and search.
 - Videos load only when played. Without JavaScript nothing is added inside the course.
 New course video: add it to COURSES in course_video.php AND course_video_everywhere.php, run both, then purge caches.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\course_video_everywhere_2026-12-07\course_video_everywhere.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
