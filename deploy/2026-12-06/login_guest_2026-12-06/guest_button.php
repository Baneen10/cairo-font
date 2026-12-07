<?php
// Login page: «تصفّح الدورات مجاناً» (Moodle's guest-login button) opens the course list directly.
// Visitors can already see /course/index.php and /course/info.php without logging in (forcelogin off) and no
// course allows guests, so logging in as guest only led to the front page.
// A small script in core additionalhtmlfooter (marked block, login page only). Without JavaScript the
// original guest login still works.
//   php guest_button.php            -> save old value (first run only) + apply (safe to re-run)
//   php guest_button.php rollback   -> script removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT GUEST-BROWSE START -->';
const B_END = '<!-- MISHKAT GUEST-BROWSE END -->';
$oldfile = __DIR__ . '/guest_button_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Guest button rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$js = <<<'HTML'
<script>
(function () {
    if (!document.body || document.body.id !== "page-login-index") { return; }
    var form = document.getElementById("guestlogin");
    if (!form) { return; }
    var url = (window.M && M.cfg && M.cfg.wwwroot ? M.cfg.wwwroot : "") + "/course/index.php";
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        window.location.href = url;
    });
})();
</script>
HTML;
$block = B_START . "\n" . $js . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Guest button applied.\n";
