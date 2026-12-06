' Moodle cron - started every minute by Windows Task Scheduler ("Moodle Cron").
' Runs hidden (no window). Output of the last run: C:\Moodle\cron\cron_last.log
CreateObject("WScript.Shell").Run "cmd /c C:\Moodle\server\php\php.exe C:\Moodle\server\moodle\admin\cli\cron.php > C:\Moodle\cron\cron_last.log 2>&1", 0, True
