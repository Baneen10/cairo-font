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
  - «المنصّة»: عن المنصّة، التطبيقات، الأسئلة الشائعة;
  - «تواصل معنا»: address, phone, email, each with an icon;
  - «سياساتنا»: سياسة الخصوصيّة، الشروط والأحكام.
- The copyright line is unchanged. Below 992px the columns wrap to two, below 576px to one.
- Footer logo: the Academi setting «Footer logo» (`theme_academi/footerlogo`) now holds the same logo without the gold
  band «نورٌ يُلهم، وعطاءٌ يُثمر» (`03-vertical-band-noband.png`, cut by the script). The old file is kept as
  `old_footerlogo.png`.
- The layout is a marked block `MISHKAT FOOTER` in Additional HTML (`additionalhtmlfooter`): styles, a template and
  a short script that puts it in the footer and hides the theme's old three columns.
- Contact and social values are read from the Academi settings when the script runs: after changing them, run it again.
- Still waiting for their pages (`#` for now): عن المنصّة، التطبيقات، الأسئلة الشائعة، سياسة الخصوصيّة، الشروط والأحكام.
  Put their addresses in `LINKS` at the top of `footer.php` and run it again.
- `rollback` puts the old logo back and removes the block.

### «مجالات متجددة» open to visitors (`featured_courses.php`)
- The page behind the footer link «مجالات متجددة» (and the front page card) no longer sends visitors who are not logged
  in to the login page. Same rule as `teachers.php`: open to everyone unless "Force users to log in" is turned on.
- Visitors see the visible courses (picture, intro, category, lecturer) and each opens its details / enrol page.
- Original file: `C:\Moodle\backups\featured_open_2026-12-09\featured_courses.php.original` (copy it back to roll back).
- Note: the web server caches PHP code for up to 10 minutes (opcache), so a changed PHP file shows after that time or
  after Site administration > Development > Purge all caches.
