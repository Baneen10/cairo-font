Course intro videos on the course info page  -  2026-12-06
DB backup before the change: C:\Moodle\backups\db (2026-12-06, log OK)
Old values: course_video_old_values.json (descriptions of courses 3 and 4 before the change)

Videos (10 s, 1280x720, no sound, ~2.2 MB) made with Windows built-in tools:
 C:\Moodle\branding\course_videos\make_course_video.ps1  (frames: System.Drawing, MP4: Windows.Media.Editing)
 excel_intro.mp4 / excel_intro_poster.jpg      -> course 3 Microsoft Excel2026
 ai_tools_intro.mp4 / ai_tools_intro_poster.jpg -> course 4 Artificial Intelligence Tools

What changed (File API + update_course + Custom CSS; core and theme files untouched):
 1. Video + poster uploaded into each course description's own file area (course/summary).
 2. Description: <div class="mc-video"><video ...></div> added at the top of the unified template block.
    Course 4: "ChatGPT وClaude" -> "ChatGPT و Claude" (a Latin word glued to "و" broke the right-to-left order).
 3. Custom CSS block "MISHKAT COURSE VIDEO":
    - video shown on /course/info.php only (hidden on category pages and cards);
    - desktop (>= 992px): two columns, video on the left (40%), sticky while scrolling;
    - mobile: video above the text; small course image next to the intro hidden when a video exists;
    - .no-overflow wrapper of the description set to overflow:visible on that page (needed for sticky).
 Checked in the browser: desktop side + sticky, mobile above text (no horizontal scroll), video plays (10.00 s,
 1280x720), category pages hide it.
 NOTE: courses_page_2026-12-05\course_desc.php rewrites the descriptions without the video. If it is re-run,
 run this script again afterwards (safe to re-run).

New course video:
 .\make_course_video.ps1 -CourseImage <jpg> -TitleAr '...' -TitleEn '...' -Points 'p1','p2','p3' -Out <name>
 then add the course id => <name> to COURSES in course_video.php and run it.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\course_video_2026-12-06\course_video.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
