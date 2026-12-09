<?php
// "رجوع" (back) button at the top of every page except the front page, on the right (RTL), above the page title.
// Inside a course: logical parent (activity -> course page, course page -> «مقرراتي»).
// Elsewhere: same-site previous page -> history.back(); opened directly (no previous page on this site) -> platform home.
// A marked block in core additionalhtmlfooter (styles + script); core and theme files untouched.
//   php back_button.php            -> save old value (first run only) + apply (safe to re-run)
//   php back_button.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT BACK-BUTTON START -->';
const B_END = '<!-- MISHKAT BACK-BUTTON END -->';
$oldfile = __DIR__ . '/back_button_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Back button rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$html = <<<'HTML'
<style>
.mishkat-back-wrap { display: flex; margin: 14px 0 4px; }
.mishkat-back {
    display: inline-flex; align-items: center; gap: 6px;
    background: #fff; color: #0f5132; border: 2px solid #0f5132; border-radius: 999px;
    padding: 5px 16px; font-weight: 700; font-size: .95rem; line-height: 1.4; cursor: pointer;
    transition: background .15s, color .15s, border-color .15s;
}
.mishkat-back:hover, .mishkat-back:focus-visible { background: #c39237; border-color: #c39237; color: #fff; outline: none; }
.mishkat-back .mishkat-back-arrow { font-size: 1.1em; }
@media (max-width: 991px) {
    .mishkat-back-wrap { margin: 10px 0 2px; }
    .mishkat-back { padding: 8px 18px; min-height: 42px; }   /* comfortable for a finger */
}
@media print { .mishkat-back-wrap { display: none; } }
</style>
<script>
(function () {
    // Remember the previous page opened in THIS tab (a page opened in a new tab has none).
    var tabPrev = "";
    try { tabPrev = sessionStorage.getItem("mishkatPrev") || ""; sessionStorage.setItem("mishkatPrev", location.href); } catch (e) {}
    if (document.body.id === "page-site-index" || document.querySelector(".mishkat-back")) { return; }
    var home = (window.M && M.cfg && M.cfg.wwwroot) || location.origin;
    // Go to the parent page WITHOUT adding a new history entry (2026-12-07 fix):
    //  1. the parent is already earlier in this tab's history (Chrome / Edge Navigation API) -> jump back to it,
    //     so the pages opened after it drop out of the "back" path;
    //  2. otherwise open it in place of the current page (location.replace), so pages never pile up.
    function goParent(url) {
        try {
            var t = new URL(url, location.href);
            if (window.navigation && navigation.entries && navigation.currentEntry) {
                var es = navigation.entries();
                for (var i = navigation.currentEntry.index - 1; i >= 0; i--) {
                    var u = new URL(es[i].url);
                    if (u.origin === t.origin && u.pathname === t.pathname && u.searchParams.get("id") === t.searchParams.get("id")) {
                        navigation.traverseTo(es[i].key);
                        return;
                    }
                }
            }
        } catch (e) {}
        location.replace(url);
    }
    var anchor = document.getElementById("page-header");
    var parent = anchor ? anchor.parentNode : (document.getElementById("topofscroll") || document.getElementById("region-main"));
    if (!parent) { return; }
    var wrap = document.createElement("div");
    wrap.className = "mishkat-back-wrap";
    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "mishkat-back";
    btn.innerHTML = '<span class="mishkat-back-arrow" aria-hidden="true">→</span> رجوع';
    btn.addEventListener("click", function () {
        // "Logical parent" (2026-12-07): inside a course the button goes UP one level, not through every page visited.
        //  - course page itself (/course/view.php)               -> «مقرراتي» (/my/courses.php)
        //  - any other page of a course (activity, quiz, grades,
        //    competencies, participants...)                      -> the course page (at the activity if there is one)
        //  - course info / enrolment pages (visitor not inside yet) and pages outside courses -> previous page (below)
        var cls = document.body.className, pid = document.body.id;
        var course = cls.match(/(?:^|\s)course-(\d+)(?:\s|$)/), cm = cls.match(/(?:^|\s)cmid-(\d+)(?:\s|$)/);
        var outside = pid === "page-course-info" || pid === "page-enrol-index";
        if (course && course[1] !== "1" && !outside) {
            if (pid.indexOf("page-course-view-") === 0) { goParent(home + "/my/courses.php"); return; }
            goParent(home + "/course/view.php?id=" + course[1] + (cm ? "#module-" + cm[1] : ""));
            return;
        }
        var ref = document.referrer || "";
        var sameSite = ref.indexOf(home + "/") === 0 || ref === home;
        // Came through the login page (e.g. guest auto-login) or from this same page: "back" would loop -> home.
        var viaLogin = ref.indexOf(home + "/login/") === 0;
        var samePage = ref.split("#")[0] === location.href.split("#")[0];
        // A page opened in a new tab (target=_blank) has no earlier page in this tab -> home.
        var canBack = (window.navigation && typeof navigation.canGoBack === "boolean") ? navigation.canGoBack : history.length > 1;
        if (sameSite && tabPrev && !viaLogin && !samePage && canBack) { history.back(); } else { location.href = home + "/"; }
    });
    wrap.appendChild(btn);
    parent.insertBefore(wrap, anchor || parent.firstChild);
})();
</script>
HTML;
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Back button applied.\n";
