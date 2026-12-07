Login page button «تصفّح الدورات مجاناً»  -  2026-12-06
DB backup before the change: C:\Moodle\backups\db (2026-12-06, log OK)
Old value: guest_button_old_value.json (core additionalhtmlfooter before the change)

Problem: the button is Moodle's guest-login button (text customised). Guest login always lands on the front page.
Visitors already see the course list and course info pages without logging in (forcelogin off), and no course
allows guest access, so guest login gave nothing extra.

Change: core additionalhtmlfooter block <!-- MISHKAT GUEST-BROWSE START/END --> (login page only):
 the button opens /course/index.php directly (no guest login). Without JavaScript the original guest login works.
 Tested in the browser: click -> /course/index.php, not logged in as guest.
Future: if a course gets guest access, turn on "autologinguests" (Site admin > Users > Permissions > User policies)
 so visitors opening that course are logged in as guest automatically.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\login_guest_2026-12-06\guest_button.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
