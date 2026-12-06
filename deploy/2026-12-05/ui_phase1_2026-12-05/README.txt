UI phase 1 - front page fixes  -  2026-12-05
DB backup before the change: C:\Moodle\backups\db\moodle_db_2026-12-05_20-34.sql (OK)
Old values: phase1_old_values.json

What changed (set_config + Custom CSS only; theme files and core untouched):
 1. core/custommenuitems: removed "تطبيق الهاتف|https://example.org/app" (placeholder link). "المقررات الدراسية" kept.
 2. theme_academi/socialmedia1_url: t.me/... -> https://t.me/...  (Telegram link works now)
 3. theme_academi/footerbtitle3: lang:footerbtitle3default ("إتصل بنا") -> "اتصل بنا"
 4. theme_academi/sitefblock4title: "يمكنك ان تكون من ضمن كادر التدريسي المتميز"
                                  -> "يمكنك أن تكون من ضمن الكادر التدريسي المتميز"
 5. Custom CSS block "MISHKAT PHASE1 - START/END":
    - front page, visitors only: orange block-drawer tab and "?" footer button hidden (scroll-to-top stays)
    - everywhere else: block-drawer tab uses the platform green (#556b2f) instead of orange

Note: 20:31 the site was down because the program KShare held ~15,000 network ports
(Windows ran out of sockets; MySQL itself was fine). The user closed KShare and the site came back.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\ui_phase1_2026-12-05\phase1.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
