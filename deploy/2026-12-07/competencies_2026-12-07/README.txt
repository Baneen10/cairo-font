Excel course competencies and quizzes  -  2026-12-07
DB backup before the change: C:\Moodle\backups\db (2026-12-07, log OK)
State / old values: competencies_old_values.json (old competency name + ids of everything this script created)

What changed (Competency API, question bank API, course module API; core and theme files untouched).
Course «Microsoft Excel2026» (id 3), framework «مستوى كفاءة Excel», scale «غير متقن بعد / متقن»:
 1. «إدخال البيانات وتنسيق الجداول» - the existing competency «ادخال البيانات في Excel», renamed only;
    still completed by «اختبار المستوى الأول» (unchanged).
 2. «الدوال والمعادلات»          <- new quiz «اختبار الدوال والمعادلات» (cm 30)
 3. «الفرز والتصفية والمخططات»    <- new quiz «اختبار الفرز والتصفية والمخططات» (cm 31)
 New quizzes, section «المستوى الثاني»: 5 single-answer questions each (answers shuffled), out of 10,
 pass mark 6 (60%), unlimited attempts, completion = pass grade; passing completes the linked competency.
 Questions are in the course question bank category «اختبارات كفاءات Excel».
 Students see the skills in the course under «الكفاءات».
 Checked (CLI): grades 10/10, pass 6, completion on pass grade, each question's correct answer, the three links.

Fix (fix_scale.php, same day): passing a linked quiz rated the skill «غير متقن بعد», because the framework's DEFAULT
 scale value was «Not yet competent» (the "complete the competency" outcome gives the default value). The default is now
 «Competent» (old configuration in fix_scale_old_value.json), and the 4 earlier completions of linked activities got the
 same evidence Moodle adds on completion, so their rating was redone.
 Checked: student1 -> «إدخال البيانات وتنسيق الجداول» and «الدوال والمعادلات» now «متقن»
 («الفرز والتصفية والمخططات» not passed yet).
 Rollback of the fix only: php fix_scale.php rollback

Rollback (PowerShell):
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\deploy\2026-12-07\competencies_2026-12-07\competencies.php rollback
 C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\purge_caches.php
 (removes the two quizzes and their questions and the two new competencies, and brings back the old name;
  the empty question category is kept)
