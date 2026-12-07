Eye button in the signup password fields  -  2026-12-07
DB backup before the change: C:\Moodle\backups\db (2026-12-07, log OK)
Old value: signup_eye_old_value.json (core additionalhtmlfooter before the change; contains the signup-form
script, so it has field names like id_password - no secrets)

What changed (core additionalhtmlfooter block <!-- MISHKAT SIGNUP-EYE START/END -->; core and theme files untouched):
 - «حساب مشترك جديد» page (/login/signup.php) only: an eye button inside «كلمة المرور» and «تأكيد كلمة المرور»,
   on the left side of each field. Click -> the password shows and the eye is crossed out; click again -> hidden.
 - Each field has its own eye. Green, gold on hover. Screen readers: «إظهار / إخفاء كلمة المرور».
 - Display only: the field goes back to hidden when the form is sent; what is sent does not change.
 - The password rules list and the «غير متطابقة» message (signup-form script) stay where they were.
 Tested: phone width and desktop 1280px (eye inside the field, show / hide works, rules list unchanged).

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\backups\signup_eye_2026-12-07\signup_eye.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
