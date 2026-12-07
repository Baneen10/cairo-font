<?php
// Activity completion: when an activity shows BOTH «المطلوب: الحصول على درجة» and «… الحصول على درجة النجاح»
// (pass-grade completion always includes "receive a grade"), hide the first one - the pass condition says it all.
// Activities that only need a grade keep their badge. Display only: the completion rules are unchanged.
// A marked block in core additionalhtmlfooter; core and theme files untouched.
//   php hide_grade_badge.php            -> save old value (first run only) + apply (safe to re-run)
//   php hide_grade_badge.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT HIDE-GRADE-BADGE START -->';
const B_END = '<!-- MISHKAT HIDE-GRADE-BADGE END -->';
$oldfile = __DIR__ . '/hide_grade_badge_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Hide grade badge rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

// The two texts come from the language strings, so the script follows any later wording change.
$grade = get_string('detail_desc:receivegrade', 'completion');
$pass = get_string('detail_desc:receivepassgrade', 'completion');
$texts = json_encode(['grade' => $grade, 'pass' => $pass], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

$html = <<<'HTML'
<script>
(function () {
    var T = @@TEXTS@@;
    // Works for the badges on the activity page and the completion pop-up on the course page:
    // every completion list (role="list") whose items end with the two condition texts.
    function ends(s, e) { return s.length >= e.length && s.slice(-e.length) === e; }
    function tidy() {
        document.querySelectorAll("[role='list']").forEach(function (list) {
            var gradeItem = null, hasPass = false;
            Array.prototype.forEach.call(list.querySelectorAll("[role='listitem']"), function (it) {
                var t = it.textContent.replace(/\s+/g, " ").trim();
                if (ends(t, T.pass)) { hasPass = true; } else if (ends(t, T.grade)) { gradeItem = it; }
            });
            // "important": the course-page pop-up lines use Bootstrap .d-flex (display:flex !important).
            if (gradeItem && hasPass) { gradeItem.style.setProperty("display", "none", "important"); }
        });
    }
    tidy();
    if (window.MutationObserver) {
        var t = null;
        new MutationObserver(function () { clearTimeout(t); t = setTimeout(tidy, 120); })
            .observe(document.body, {childList: true, subtree: true});
    }
})();
</script>
HTML;
$html = str_replace('@@TEXTS@@', $texts, $html);
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Hide grade badge applied.\n";
