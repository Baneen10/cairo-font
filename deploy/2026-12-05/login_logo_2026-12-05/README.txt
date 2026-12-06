Login page logo  -  2026-12-05
DB backup before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_23-44.sql (OK)

What changed (File API + set_config; core and theme files untouched):
 - Site logo core_admin/logo (shown on the login page, max 200px high): /logo.jpg -> /04-vertical-slogan-white.png
   (C:\Moodle\branding\04-vertical-slogan-white.png, white background, with the slogan).
 - On request, the old logo.jpg was REMOVED from Moodle (File API). A copy was exported first:
   C:\Moodle\backups\login_logo_2026-12-05\old_logo\logo.jpg (69,281 bytes). Old setting in login_logo_old_value.json.
 - The header logo is the theme logo and was not touched.

Rollback (PowerShell) - puts logo.jpg back from the exported copy:
 C:\Moodle\server\php\php.exe C:\Moodle\backups\login_logo_2026-12-05\login_logo.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
