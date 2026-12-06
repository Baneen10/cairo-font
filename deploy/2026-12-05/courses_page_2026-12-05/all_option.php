<?php
// Courses page: add «الكل» (all categories -> /course/index.php) at the top of the category menu.
// The menu is built by Moodle core, so a small script is added to the official setting
// core additionalhtmlfooter ("Before BODY is closed"), inside a marked block. Existing footer HTML is kept.
//   php all_option.php            -> save old value (first run only) + apply (safe to re-run)
//   php all_option.php rollback   -> remove the block
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT ALL-CATEGORIES START -->';
const B_END = '<!-- MISHKAT ALL-CATEGORIES END -->';
$oldfile = __DIR__ . '/all_option_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("All-categories option removed.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$block = B_START . '
<script>
(function () {
    var b = document.body;
    if (!b || !b.classList.contains("path-course-index")) { return; }
    var sel = document.querySelector("#action_bar select.urlselect");
    if (!sel || sel.querySelector("option[data-mishkat-all]")) { return; }
    var opt = document.createElement("option");
    opt.value = "/course/index.php";
    opt.textContent = "الكل";
    opt.setAttribute("data-mishkat-all", "1");
    sel.insertBefore(opt, sel.firstChild);
    /* main all-courses page (system context, no category-N class) -> show «الكل» as selected */
    if (!/(^|\s)category-\d+(\s|$)/.test(b.className)) { sel.value = opt.value; opt.selected = true; }
})();
</script>
' . B_END;
$html = strip_block((string)$CFG->additionalhtmlfooter);
set_config('additionalhtmlfooter', rtrim($html) . "\n" . $block . "\n");
echo "All-categories option applied.\n";
