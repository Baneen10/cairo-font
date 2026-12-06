# مِشكاة الأسباط — work of 2026-12-05 / 06

Moodle 4.5 + Academi theme, XAMPP on Windows.
All changes were made with official Moodle tools: `set_config`, `admin/cli/cfg.php`, the File API, `update_course`,
`core_course_category`, `role_assign` / `role_unassign` and `upgrade.php`.
Core code and the original theme files were not edited. CSS went into Academi **Custom CSS** in marked blocks
(`/* ===== MISHKAT X - START/END ===== */`); page scripts went into *Additional HTML (footer)* in marked blocks
(`<!-- MISHKAT X START/END -->`). A database backup was taken before every change.

## This folder
- `custom.css`: a copy of Academi Custom CSS (`theme_academi/customcss`) as it is now.
- One folder per change. Each holds a CLI script (apply, or `rollback`), a README.txt and the old values (*.json).
- `../.htaccess` (`Require all denied`) blocks these files from the browser. The scripts are CLI only (`CLI_SCRIPT`).

Run a script (PowerShell):

    C:\Moodle\server\php\php.exe <folder>\<script>.php            # apply
    C:\Moodle\server\php\php.exe <folder>\<script>.php rollback   # undo
    C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php

## What was done

### Courses and categories (`courses_page_2026-12-05`)
- Categories: الهندسة، الطب، القانون (new)، اللغات، الفن.
- Courses page in the brand colours; «الكل» option in the category menu; repeated site-name heading hidden on `/course/` only.
- Unified course description template (`course_desc.php`): category pages show the intro and a «التفاصيل والاشتراك»
  button to `/course/info.php`; «معلومات المساق» heading hidden and the course name enlarged.

### Teacher ratings: `local_mishkatrating` (`teacher_rating_2026-12-05`)
- New local plugin (`local/mishkatrating/`): 1–5 stars visible to everyone, including visitors.
- Private comment: the lecturer sees it without the student's name; the admin sees it with the name.
- Only a student enrolled in the lecturer's course can rate: one rating per course, editable.
- `teachers.php` open to visitors, with stars and buttons.

### Lecturer role (`teacher_rating_2026-12-05/lecturer_role.php`)
- Role «مُحاضِر» (`lecturer`) with no capabilities: the admin uploads the content.
- The lecturer's name is shown on the course (`coursecontact`).

### Privacy (`teacher_rating_2026-12-05`)
- `hiddenuserfields`: timezone, first access, last IP, courses, groups hidden; «آخر دخول» kept.
- «عرض الملف الشخصي» button for admins only.
- Removed a front-page `editingteacher` assignment that exposed site-wide logs (`frontpage_role.php`).
- The teachers page lists lecturers of real courses only.

### Signup form (`signup_form_2026-12-06`)
- Field order: first name, second name, username, country, city, password, confirm password, email.
- 22 Arab countries + Turkey + Iran; Iraq first, then its neighbours; country search box.
- Password rules inside the field plus a live checklist; email asked once.

### Header, footer, favicon and logos
- `hero_video_2026-12-05`, `ui_phase1/2/3_2026-12-05`: header layout, slim scrollbar, video edges, clickable cards,
  centred headings, mobile fixes, front-page texts, footer columns with a 130px logo.
- `favicon_2026-12-05`: favicon and touch icons from `11-icon-white.png`; compact mobile logo.
- `login_logo_2026-12-05`: login logo `04-vertical-slogan-white.png`; the old `logo.jpg` is kept in `old_logo/`.

## Not included on purpose
- Database backups, `config.php` and any sensitive file.
- Five JSON files in `hero_video_2026-12-05` (old Custom CSS copies), pending review.
- `rename_mishkat_2026-12-05` (SCORM zips).
