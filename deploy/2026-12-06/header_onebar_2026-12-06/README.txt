One header bar  -  2026-12-06
DB backup before the change: C:\Moodle\backups\db (2026-12-06, log OK)
Old value: header_onebar_old_value.json (core additionalhtmlfooter before the change)

What changed (core additionalhtmlfooter block <!-- MISHKAT HEADER-ONEBAR START/END -->; theme files untouched):
 - The green top bar (phone / email; theme navbar.mustache) is hidden. Phone and email stay in the footer.
 - Its user area (#usernavigation: notifications, messages, user menu, edit mode; login button for visitors)
   is MOVED (not copied) next to the search box in the white bar (.header-main), so Moodle's menus keep working.
 - Desktop: the white bar stays at the top while scrolling (sticky); side drawers start under it.
   Phone: logo + menu, then icons, then search full width; the bar scrolls away.
 - The styles only apply after the script ran (body class mishkat-onebar): without JavaScript nothing changes.
 - course_video_2026-12-06: the sticky video now starts under the white bar (top = bar height + 16px).
 Tested as a visitor: front page, course list, course info (desktop sticky, video under the bar), phone 375px
 (no horizontal scroll). NOT tested logged in (icons, notifications, edit mode): check once while logged in.
 Note: on the front page the small logo in the white bar is hidden by an older rule (the big hero logo is shown).

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\header_onebar_2026-12-06\header_onebar.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
