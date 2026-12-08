# مِشكاة الأسباط — work of 2026-12-08

Same rules as `deploy/2026-12-05`: official Moodle tools only, core and theme files untouched, a database backup
before every change, an apply / `rollback` CLI script for every change. `../.htaccess` blocks this folder from the browser.

## What was done

### «الوقوعات» -> «سجل النشاط» (`activity_log_name_2026-12-08`)
- Moodle's Arabic word for "logs" («الوقوعات» / «وقوعات») replaced in all 100 Arabic strings that use it, e.g.
  «سجلات الوقوعات» -> «سجل النشاط», «سجلات الوقوعات الآنية» -> «سجل النشاط المباشر», «تسجيل الوقوعات» -> «تسجيل النشاط».
  A few grammar fixes after the swap (e.g. «المخصصة» -> «المخصص»).
- Through Language customisation (tool_customlang), like `completion_labels`. Core lang pack untouched.
- `php activity_log_name.php preview` shows old -> new without changing anything; `rollback` puts the old values back
  (`activity_log_name_old_values.json`, language strings only).
- If a Moodle language-pack update brings new strings with «الوقوعات», run the script again.
