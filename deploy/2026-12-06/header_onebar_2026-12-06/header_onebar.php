<?php
// One header bar: the green top bar (phone / email) is hidden and its user icons (notifications, messages,
// user menu, edit mode, or the login button for visitors) move next to the search box in the white bar.
// The white bar stays at the top while scrolling. Phone and email stay in the footer.
// A marked block in core additionalhtmlfooter (styles + script). The styles only apply after the script has
// moved the icons (body class "mishkat-onebar"), so without JavaScript the header stays as it was.
//   php header_onebar.php            -> save old value (first run only) + apply (safe to re-run)
//   php header_onebar.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT HEADER-ONEBAR START -->';
const B_END = '<!-- MISHKAT HEADER-ONEBAR END -->';
$oldfile = __DIR__ . '/header_onebar_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Header rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$html = <<<'HTML'
<style>
body.mishkat-onebar nav.navbar.fixed-top.mishkat-topbar { display: none !important; }
body.mishkat-onebar #page-wrapper { margin-top: 0 !important; }
body.mishkat-onebar .header-main {
    position: sticky; top: 0; z-index: 1030; background: #fff;
    box-shadow: 0 2px 10px rgba(15, 81, 50, .07);
}
/* side drawers (course index, blocks) start under the white bar instead of the old green one */
body.mishkat-onebar .drawer { top: var(--mishkat-head, 76px) !important; height: calc(100vh - var(--mishkat-head, 76px)) !important; }
.mishkat-headtools { display: flex; align-items: center; flex-shrink: 0; margin-inline-start: 10px; }
.mishkat-headtools #usernavigation { display: flex; align-items: center; gap: 2px; margin: 0 !important; }
.mishkat-headtools .nav-link,
.mishkat-headtools .popover-region .nav-link i,
.mishkat-headtools .icon,
.mishkat-headtools .dropdown-toggle,
.mishkat-headtools .editmode-switch-form label { color: #0f5132 !important; }
.mishkat-headtools .popover-region-toggle:hover,
.mishkat-headtools .usermenu .dropdown-toggle:hover { background: #f3f1ec; border-radius: 10px; }
.mishkat-headtools .count-container { background: #c39237 !important; color: #fff !important; }
/* visitors: login button in the brand colours (it was a white capsule on the green bar) */
.mishkat-headtools .usermenu .login a,
.mishkat-headtools .usermenu a[href*="/login/index.php"] {
    background: #0f5132 !important; color: #fff !important; border: 0 !important;
    border-radius: 999px !important; padding: 6px 18px !important; font-weight: 700; white-space: nowrap;
}
.mishkat-headtools .usermenu a[href*="/login/index.php"]:hover { background: #c39237 !important; }
@media (max-width: 991px) {
    /* phone: logo + menu + icons on the first row, search full width under them; the bar scrolls away
       (a two-row bar fixed on top would take too much of a small screen) */
    body.mishkat-onebar .header-main { position: static; }
    body.mishkat-onebar .drawer { top: 0 !important; height: 100vh !important; }
    body.mishkat-onebar .header-main nav.navbar { flex-wrap: wrap; }
    .mishkat-headtools { order: 5; margin-inline-start: auto; }
    body.mishkat-onebar .header-main .yt-search-wrapper { order: 10; flex: 0 0 100%; margin: 6px 0 2px !important; width: 100% !important; }
}
</style>
<script>
(function () {
    var info = document.querySelector(".address-head");
    var top = info && info.closest("nav.navbar");
    var userNav = document.getElementById("usernavigation");
    var mainNav = document.querySelector(".header-main nav.navbar");
    if (!top || !userNav || !mainNav || document.querySelector(".mishkat-headtools")) { return; }
    var box = document.createElement("div");
    box.className = "mishkat-headtools";
    box.appendChild(userNav);                 // moved, not copied: Moodle's own menus keep working
    mainNav.appendChild(box);                 // after the search box (it is added next to the menu)
    top.classList.add("mishkat-topbar");
    document.body.classList.add("mishkat-onebar");
    var head = document.querySelector(".header-main");
    var setHeight = function () { document.documentElement.style.setProperty("--mishkat-head", head.offsetHeight + "px"); };
    setHeight();
    window.addEventListener("load", setHeight);
    window.addEventListener("resize", setHeight);
})();
</script>
HTML;
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Header one-bar applied.\n";
