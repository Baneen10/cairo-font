<?php
// Front page «ما تقدّمه مِشكاة الأسباط» boxes: the four title links open in the SAME tab (not a new tab).
// The theme template (academi_blocks.mustache) hard-codes target='_blank' and has no setting for it, so a small
// script removes it for links to pages of this site only. A marked block in core additionalhtmlfooter;
// core and theme files untouched.
//   php features_same_tab.php            -> save old value (first run only) + apply (safe to re-run)
//   php features_same_tab.php rollback   -> block removed (links open in a new tab again)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT FEATURES-SAME-TAB START -->';
const B_END = '<!-- MISHKAT FEATURES-SAME-TAB END -->';
$oldfile = __DIR__ . '/features_same_tab_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Features same tab rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$html = <<<'HTML'
<script>
(function () {
    if (document.body.id !== "page-site-index") { return; }
    var links = document.querySelectorAll(".site-feature-body a[target='_blank']");
    Array.prototype.forEach.call(links, function (a) {
        if (a.host === location.host) { a.removeAttribute("target"); }   // only pages of this site
    });
})();
</script>
HTML;
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Features same tab applied.\n";
