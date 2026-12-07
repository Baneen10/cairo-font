Student Dashboard  -  2026-12-07
DB backup before each step: C:\Moodle\backups\db (2026-12-07, log OK)
Old values: dashboard_old_values.json (blocks and block positions of the default Dashboard page before the change)

Idea: the Dashboard answers one question - «what do I need to do now?». Standard Arabic text.

1. New block plugin blocks/mishkatwelcome (a new plugin, core untouched), installed with admin/cli/upgrade.php:
   - Welcome card: «مرحباً [first name] 👋», how many tasks are due in the next 7 days (the same action events as the
     Timeline block, so submitted / completed work is not counted), and a «الدعم» link (/user/contactsitesupport.php).
   - Certificates card «شهاداتي»: the user's last 5 issued certificates (mod_customcert) with «عرض», and
     «عرض جميع الشهادات» (/mod/customcert/my_certificates.php). No certificates: «أكمل مقرراتك للحصول على شهاداتك.»
   - styles.css is scoped to #page-my-index: one centred column, rounded cards, light shadow, Cairo, platform colours
     (#0f5132 green, #c39237 gold, #b5d99c light green).
   - On the Dashboard the Timeline title shows «المطلوب منك» and Course overview «مقرراتي».
2. Default Dashboard page (dashboard.php):
   order  1 welcome card  2 Timeline  3 Course overview (added)  4 certificates card
   hidden (not deleted): Calendar (month), Recently accessed items.
3. Users who already have their own Dashboard keep the old one until it is reset:
   php dashboard.php reset_user <id>   (one user)    php dashboard.php reset_all   (= «Reset Dashboard for all users»)
   Only with the owner's approval: a reset clears that user's own block layout.

Checked (CLI, as the two student accounts): welcome card and certificates card show the right text
(one student with a certificate, one without).

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\deploy\2026-12-07\dashboard_2026-12-07\dashboard.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
 (The block plugin can stay installed; to remove it use Site admin > Plugins > Plugins overview > Uninstall.)
