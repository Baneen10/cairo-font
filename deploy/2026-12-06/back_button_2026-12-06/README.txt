Back button «رجوع»  -  2026-12-06
DB backup before the change: C:\Moodle\backups\db (2026-12-06, log OK)
Old value: back_button_old_value.json (core additionalhtmlfooter before the change)

What changed (core additionalhtmlfooter block <!-- MISHKAT BACK-BUTTON START/END -->; theme files untouched):
 - A «→ رجوع» button above the page title, on the right, on every page except the front page.
 - Click: if the previous page is on this site -> browser back (same as the browser arrow);
   if the page was opened directly (new tab, outside link) -> the platform home page.
 - Brand colours (green border, gold on hover); bigger on phones; hidden when printing.
 - Without JavaScript nothing is added.
 Tested as a visitor: front page (no button), course list (back -> front page), course info opened from an
 outside page (-> home), login page, phone 375px (no horizontal scroll), desktop course info (video layout unchanged).

Fix 2026-12-07: on /featured_courses.php (opened through the login / guest login page) the button did nothing:
 history.back() went to the login page, which sent the user straight back. Now: if the previous page is a login page
 (/login/...) or the same page, the button goes to the platform home page instead.
 Real cause: the front-page link «مجالات متجددة تواكب العصر» opens /featured_courses.php in a NEW TAB (target=_blank),
 so there is no earlier page in that tab. The button now remembers the previous page of the same tab (sessionStorage)
 and uses navigation.canGoBack; no earlier page in this tab -> platform home page.
 Tested: front page -> course list (same tab) -> «رجوع» -> front page.

Change 2026-12-07 (quiz): on every quiz page (start, questions, summary, result - body id page-mod-quiz-*) the button
 goes to the quiz on its course page (/course/view.php?id=<course>#module-<cm>) instead of one step back, so a
 student who finished an exam is not sent back into it. Other pages unchanged.

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\back_button_2026-12-06\back_button.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
