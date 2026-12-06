Front page hero video (replaces the Academi slider)  -  2026-12-05
DB backup taken before changes: C:\Moodle\backups\db\moodle_db_2026-12-05_19-05.sql

What changed:
 1. theme_academi/toggleslideshow : 1 -> 0   (slider hidden; slide images + settings untouched)
 2. Files uploaded via File API to front page section 1 (context 2, course/section, itemid 6):
      hero_mishkat_noor_final.mp4 , noor_final_poster.jpg
 3. Front page section 1 summary (course_sections id=6): was empty, now holds the <video> tag
 4. theme_academi/customcss : appended a block between
      /* ===== MISHKAT HERO VIDEO - START ===== */  and  /* ===== MISHKAT HERO VIDEO - END ===== */
    (Academi hides the front page section by default; the CSS shows it only when it holds the video.)

    19:29 update (DB backup moodle_db_2026-12-05_19-29.sql):
      - hero now fills its container (no 100vw) -> edge to edge in RTL, no horizontal scroll
      - same block hides the header logo on the front page only (#page-site-index .navbar .navbar-brand.has-logo)
 5. Header logo: theme_academi/logo  /logo_mishkat_full.png -> /name_only.png
    (name_only.png added to the theme_academi/logo file area via File API; old file kept there)
    + Custom CSS block "MISHKAT HEADER LOGO - START/END" (64px high, 44px on phones)
    Rollback: php header_logo.php rollback   (old value in header_logo_old_values.json)

 6. Mobile header search (19:34, DB backup moodle_db_2026-12-05_19-34.sql):
    the custom search (Additional HTML footer, .yt-search-*) was pushed off-screen below 992px.
    Custom CSS block "MISHKAT MOBILE SEARCH - START/END" puts it on its own full-width row (<992px only).
    Additional HTML itself NOT changed.  Rollback: php search_mobile.php rollback
    19:37 (DB backup moodle_db_2026-12-05_19-37.sql): same block also keeps logo + menu on one row (<992px);
    phone logo height 44px -> 40px (header_logo.php).

 7. 19:44 (DB backup moodle_db_2026-12-05_19-44.sql):
    - hero video: width calc(100% + 2px), margin 0 -1px (no vw) -> covers sub-pixel sliver at 125% scaling;
      the extra px is clipped by #page-wrapper, no horizontal scroll.
    - Header layout, all pages: Custom CSS block "MISHKAT HEADER LAYOUT - START/END"
      (logo right; menu + search together on the left; logical margins because Moodle flips left/right in RTL CSS)
      Rollback: php header_layout.php rollback
    19:56 (DB backup moodle_db_2026-12-05_19-56.sql): layout changed on request:
      logo + menu titles on the RIGHT (front page: titles start at the right edge), search on the LEFT.
      Selector uses ".navbar.navbar-light" to beat the theme's "margin-right:auto" on .primary-navigation.
      Same rollback: php header_layout.php rollback

 8. 20:06 (DB backup moodle_db_2026-12-05_20-06.sql): thin page scrollbar in platform colours
    (track #f8f5ee like the video, thumb #556b2f like the buttons). Custom CSS block "MISHKAT SCROLLBAR - START/END".
    Rollback: php scrollbar.php rollback

 9. 20:09 (DB backup moodle_db_2026-12-05_20-09.sql): thin dark lines at the video edges removed.
    Hero box now has the exact 1920/700 ratio + overflow:hidden; video fills it and is zoomed 1.5% (transform:scale)
    so its edges are clipped. Applied with: php hero_video.php update-css
    Custom CSS before this change: customcss_before_video_edges_2009.json

 10. 20:15 (DB backup moodle_db_2026-12-05_20-15.sql): front page course package cards were not clickable.
    Theme overlay (.thumb::before) and the invisible title box (.info, opacity 0) sat over the course link.
    Custom CSS block "MISHKAT PROMOTED CLICK - START/END": pointer-events:none on those layers.
    Rollback: php promoted_click.php rollback
    20:20 the block was found removed (a rollback run); re-applied 20:22 (DB backup moodle_db_2026-12-05_20-22.sql).
    (item 9 rollback snapshot below predates this block - after restoring it, rerun promoted_click.php)
    Rollback of just this change: restore that snapshot, e.g. (PowerShell, then purge caches):
      C:\Moodle\server\php\php.exe -r "define('CLI_SCRIPT',1); require 'C:/Moodle/server/moodle/config.php'; set_config('customcss', json_decode(file_get_contents('C:/Moodle/backups/hero_video_2026-12-05/customcss_before_video_edges_2009.json'),true)['customcss'], 'theme_academi');"

old_values.json  = values before the change.
customcss_before_logo_fix_*.json = Custom CSS snapshot taken before the 19:29 update.

Back to the old slider (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\hero_video_2026-12-05\hero_video.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php

Manual alternative: Site admin > Appearance > Themes > Academi > Home page slider > "Slide show display" = Yes,
then remove the video from "Edit site home" section summary and delete the marked CSS block.
