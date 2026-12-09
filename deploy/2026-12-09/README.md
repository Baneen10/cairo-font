# مِشكاة الأسباط — work of 2026-12-09

Same rules as `deploy/2026-12-05`: official Moodle tools only, core and theme files untouched, a database backup
before every change, an apply / `rollback` CLI script for every change. `../.htaccess` blocks this folder from the browser.

## What was done

### New site footer (`footer_2026-12-09`)
- Layout (all pages), right to left:
  - logo, the description «نُضيء طريقك نحو المعرفة، بمقررات علمية متخصصة تُقدَّم بأسلوب واضح ومنهجية رصينة.»,
    and round, transparent, light-gold social icons;
  - «المميزات»: مجالات متجددة، نخبة تدريسية، شهادات موثّقة (each opens the same page as its card in «ما تقدّمه مِشكاة الأسباط»: featured_courses.php, teachers.php, certificates_catalog.php),
    and «درّس معنا» in gold (to `/join_teacher.php`);
  - «المنصّة»: عن المنصّة، التطبيق، الأسئلة الشائعة;
  - «تواصل معنا»: address, phone, email, each with an icon;
  - «سياساتنا»: سياسة الخصوصيّة، الشروط والأحكام.
- The copyright line is unchanged. Below 992px the columns wrap to two, below 576px to one.
- Footer logo: the Academi setting «Footer logo» (`theme_academi/footerlogo`) now holds the same logo without the gold
  band «نورٌ يُلهم، وعطاءٌ يُثمر» (`03-vertical-band-noband.png`, cut by the script). The old file is kept as
  `old_footerlogo.png`.
- The layout is a marked block `MISHKAT FOOTER` in Additional HTML (`additionalhtmlfooter`): styles, a template and
  a short script that puts it in the footer and hides the theme's old three columns.
- Contact and social values are read from the Academi settings when the script runs: after changing them, run it again.
- «الأسئلة الشائعة» opens `faq.php`, «عن المنصّة» `about.php`, «سياسة الخصوصيّة» `privacy.php`, «الشروط والأحكام» `terms.php`. Still `#`: «التطبيق» (until the server is online).
  Put their addresses (relative to the site root, e.g. `faq.php`) in `LINKS` at the top of `footer.php` and run it again.
- `rollback` puts the old logo back and removes the block.

### «مجالات متجددة» open to visitors (`featured_courses.php`)
- The page behind the footer link «مجالات متجددة» (and the front page card) no longer sends visitors who are not logged
  in to the login page. Same rule as `teachers.php`: open to everyone unless "Force users to log in" is turned on.
- Visitors see the visible courses (picture, intro, category, lecturer) and each opens its details / enrol page.
- Original file: `C:\Moodle\backups\featured_open_2026-12-09\featured_courses.php.original` (copy it back to roll back).
- Note: the web server caches PHP code for up to 10 minutes (opcache), so a changed PHP file shows after that time or
  after Site administration > Development > Purge all caches.

### «الأسئلة الشائعة» page (`faq.php`)
- New page in the site root, open to everyone (same rule as `teachers.php`), with the site header and footer.
- 24 questions in seven groups (the platform, account, courses, learning and quizzes, certificates, lecturers, support
  and privacy); each opens and closes on click. Four questions are shown without an answer, as asked:
  هل المقررات مجانية؟، كيف أعدّل بياناتي أو صورتي الشخصية؟، كيف أشترك في مقرر؟، هل للمقرر موعد بداية ونهاية؟
- The text is in the file: to add a question copy a `<details>` block; a question with no answer is a `<div class="qonly">`.
- Linked from «الأسئلة الشائعة» in the footer (`LINKS['faq']` in `footer.php`).
- Roll back: set `'faq' => '#'` in `footer.php` and run it again (the page file can stay, nothing links to it).

### Front page order (`front_order_2026-12-09`)
- Order now: banner, «هويتنا الأكاديمية» (رؤيتنا، رسالتنا، أهدافنا), «ابدأ رحلة التعلّم» (courses), footer.
- «ما تقدّمه مِشكاة الأسباط» hidden with the Academi setting «Site features» status (`theme_academi/sitefblockstatus` = 0).
  Its titles, texts and links stay saved; the feature pages still open from the footer column «المميزات».
- «هويتنا الأكاديمية» moved up with the `MISHKAT FRONT-ORDER` block in Academi Custom CSS (display order only).
- `rollback` puts the old setting back and removes the CSS block.

### «عن المنصّة» page (`about.php`)
- New page in the site root, open to everyone (same rule as `faq.php`), with the site header and footer.
- Sections: an introduction, the meaning of the name «مِشكاة», who runs the platform (شعبة تكنولوجيا المعلومات في كلية
  الأسباط الجامعة), and two buttons: «تصفّح المقررات» (`/course/index.php`) and «الأسئلة الشائعة» (`/faq.php`).
  «رؤيتنا، رسالتنا، أهدافنا» are not repeated (they are on the front page).
- Linked from «عن المنصّة» in the footer (`LINKS['about']` in `footer.php`).
- Roll back: set `'about' => '#'` in `footer.php` and run it again (the page file can stay, nothing links to it).

### «سياسة الخصوصيّة» page (`privacy.php`)
- New page in the site root, open to everyone (same rule as `about.php`), with the site header and footer.
- Eight sections written from the platform's real settings: data collected (signup fields, learning activity,
  certificates, activity log), how it is used, who can see it (admins, course lecturers, classmates: name, picture and
  forum posts only), keeping data (account, records and certificates are kept after a user stops, so certificates can
  be checked), protection, cookies (login only, no advertising), user rights, changes.
- No mention of Moodle. «الاتصال مشفّر» is NOT claimed: add it when the site runs on HTTPS.
- Linked from «سياسة الخصوصيّة» in the footer (`LINKS['privacy']` in `footer.php`).
- Roll back: set `'privacy' => '#'` in `footer.php` and run it again (the page file can stay).

### «الشروط والأحكام» page (`terms.php`)
- New page in the site root, open to everyone (same rule as `privacy.php`), with the site header and footer.
- Eleven sections: account, enrolment (by the platform admins), content rights (no recording, downloading or sharing
  lectures), conduct, academic integrity, certificates, account suspension (only AFTER notifying the account owner),
  availability, privacy (links to `privacy.php`), changes, governing law (Republic of Iraq).
- Linked from «الشروط والأحكام» in the footer (`LINKS['terms']` in `footer.php`).
- Roll back: set `'terms' => '#'` in `footer.php` and run it again (the page file can stay).

### «آراء مشتركينا» plugin (`local/testimonials`) - first named «آراء طلابنا»
- New local plugin `local_testimonials`, installed with `php admin/cli/upgrade.php --non-interactive`
  (creates the table `local_testimonials` and two capabilities). The old `testimonials.php` is not used or changed.
- Students (logged in) open «شاركنا رأيك» (`/local/testimonials/submit.php`): a course they are enrolled in,
  1-5 stars, 20-400 characters. One opinion per student per course. It waits for review.
- Admins review it at Site administration › Plugins › Local plugins › «مراجعة آراء الطلاب»
  (`/local/testimonials/manage.php`): publish, reject, hide, pin on the front page. The student's text is never edited.
- The front page shows the newest published opinions (pinned first; how many is the setting below) right after «ابدأ رحلة التعلّم», with the
  student's first name, profile picture (or first letter), course and stars. Visitors see the cards only;
  the «شاركنا رأيك» button shows for logged-in users. With nothing published, visitors see nothing.
- Arabic strings are in `local/testimonials/lang/ar`.
- Roll back: untick «إظهار آراء الطلاب في الصفحة الرئيسية» in the plugin settings
  (`local_testimonials/enabled` = 0). The section and the form disappear; nothing is deleted.
- Admin notification (plugin version 2026120901): when a student sends an opinion, every reviewer
  (`local/testimonials:manage`) and every site admin gets a bell notification «رأي جديد بانتظار المراجعة» that opens
  the «بانتظار المراجعة» tab. Email is allowed but off by default (no SMTP yet); each admin can switch it on in
  their notification preferences. To stop it: turn off «إرسال طالب رأياً جديداً» in the notification settings.
- How many show on the front page (plugin version 2026120902): setting «عدد الآراء في الصفحة الرئيسية»
  (`local_testimonials/frontcount`): 3, 6 (default), 9 or 12; three cards per row on a computer, one per row on a phone.
- The section has no grey frame (only the cards have frames).
- Wording (plugin version 2026120903): the Arabic strings say «مشترك / المشتركين», never «طالب / الطلاب»;
  the section title is «آراء مشتركينا». Footer, FAQ and teachers.php were left as they are (her choice).
- One row instead of a grid: the cards sit side by side; 3 show on a computer (2 on a tablet, 1 and a bit on a
  phone). Drag with the mouse, swipe on a phone, or click the dots under the row to see the rest.
  Script: `api::SCRIPT` (inline, no build step); styles: `.mtst-cards` / `.mtst-dots` in `styles.css`.

### «الإعدادات» page (`local/mishkatsettings`)
- New local plugin `local_mishkatsettings`, installed with `php admin/cli/upgrade.php --non-interactive`.
- «الإعدادات» added to the user menu (picture menu) after «الملفات الخاصة» by `settings_2026-12-09/menu.php`
  (core setting «User menu items» / `customusermenuitems`; the old value is saved next to the script on the server).
- The page (`/local/mishkatsettings/index.php`, logged-in users only) has three cards:
  - Language: العربية / English (the installed language packs); saved in the account. Texts we wrote ourselves
    (front page, footer, about, FAQ...) stay Arabic.
  - Appearance: فاتح / داكن / حسب جهازي, kept as the user preference `local_mishkatsettings_mode`.
  - Profile: links to edit details and picture, change password, notification preferences.
- Dark mode: a script in `<head>` sets `data-mtheme="dark"` on `<html>`; the colours are in the plugin's `styles.css`
  (page #121a14, cards #1a241d, gold headings). Covered: header, front page, course list, featured courses, teachers,
  about, FAQ, privacy, terms, login, cards, forms, tables, menus, alerts. Site administration pages stay light.
- Roll back: `php menu.php rollback` puts the old user menu back; untick «تشغيل صفحة الإعدادات والوضع الداكن»
  (`local_mishkatsettings/enabled` = 0) and everyone sees the light mode. Nothing is deleted.
