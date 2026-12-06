Favicon + shortcut/tile icon  -  2026-12-05
DB backup before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_21-49.sql (OK)
Icon: C:\Moodle\branding\11-icon-white.png (1024x1024 PNG, 69 KB)
Old values: favicon_old_values.json

What changed (File API + set_config; old files kept in their file areas):
 1. theme_academi/favicon : /logo_mishkat_full.png -> /11-icon-white.png  (browser tab icon, rel="shortcut icon")
 2. core_admin/favicon    : /Gemini_Generated_Image_41f5dl41f5dl41f5.jpg -> /11-icon-white.png  (Moodle-wide)
 3. core additionalhtmlhead: appended block <!-- MISHKAT ICONS START/END -->:
      apple-touch-icon (iPhone/iPad "Add to Home Screen"), msapplication-TileImage + TileColor #0f5132 (Windows)
    Existing head HTML kept as is.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\favicon_2026-12-05\favicon.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
