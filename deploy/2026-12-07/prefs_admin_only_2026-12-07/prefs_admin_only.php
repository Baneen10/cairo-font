<?php
// «التفضيلات» page (/user/preferences.php): Blogs and Content bank preferences are for the site admin only.
//  1. LOCK (official permissions): every blog capability is set to Prohibit for the "Authenticated user" and
//     "Guest" roles, so nobody can open the blog pages even by typing the address. Site admins ignore
//     permissions, so the admin keeps blogs (a reminder that the feature exists and can be brought back).
//  2. HIDE (display only): a marked block in core additionalhtmlfooter hides the «المدونات» box and the
//     «تفضيلات بنك المحتوى», «تفضيلات المحرر» and «إعدادات حقيبة الظهر» lines (editor and backpack added
//     2026-12-07 at the owner's request; no badges exist yet) for everyone who is not a site admin. These are
//     hidden only: content bank / editor are tied to "edit own profile", and the backpack switch is site-wide
//     (it would also remove it for the admin). Harmless personal pages.
// Blogs stay enabled in Site administration (enableblogs) - nothing is deleted.
//   php prefs_admin_only.php            -> save old values (first run only) + apply (safe to re-run)
//   php prefs_admin_only.php rollback   -> old permissions back + block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT PREFS-ADMIN-ONLY START -->';
const B_END = '<!-- MISHKAT PREFS-ADMIN-ONLY END -->';
const CAPS = ['moodle/blog:view', 'moodle/blog:search', 'moodle/blog:viewdrafts', 'moodle/blog:create',
    'moodle/blog:manageentries', 'moodle/blog:manageexternal'];
const ROLES = ['user', 'guest'];   // Authenticated user (every logged-in account), Guest
$oldfile = __DIR__ . '/prefs_admin_only_old_values.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

$sys = context_system::instance();
$roleids = [];
foreach (ROLES as $short) {
    $roleids[$short] = $DB->get_field('role', 'id', ['shortname' => $short], MUST_EXIST);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    foreach (ROLES as $short) {
        foreach (CAPS as $cap) {
            $perm = $old['capabilities'][$short][$cap] ?? null;
            if ($perm === null) {
                unassign_capability($cap, $roleids[$short], $sys->id);
            } else {
                assign_capability($cap, (int)$perm, $roleids[$short], $sys->id, true);
            }
        }
    }
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    $sys->mark_dirty();
    exit("Preferences admin-only rolled back.\n");
}

if (!file_exists($oldfile)) {
    $caps = [];
    foreach (ROLES as $short) {
        foreach (CAPS as $cap) {
            $caps[$short][$cap] = $DB->get_field('role_capabilities', 'permission',
                ['roleid' => $roleids[$short], 'contextid' => $sys->id, 'capability' => $cap]) ?: null;
        }
    }
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'capabilities' => $caps,
        'additionalhtmlfooter' => $CFG->additionalhtmlfooter], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Lock blogs.
foreach (ROLES as $short) {
    foreach (CAPS as $cap) {
        assign_capability($cap, CAP_PROHIBIT, $roleids[$short], $sys->id, true);
    }
}
$sys->mark_dirty();
echo "blog capabilities prohibited for: " . implode(', ', ROLES) . "\n";

// 2. Hide on the preferences page (the «المدونات» title in Arabic and English, as Moodle shows it).
$titles = array_values(array_unique([
    get_string_manager()->get_string('blogs', 'blog', null, 'ar'),
    get_string_manager()->get_string('blogs', 'blog', null, 'en'),
]));
$titlesjson = json_encode($titles, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

$html = <<<'HTML'
<script>
(function () {
    if (document.body.id !== "page-user-preferences") { return; }
    // Site admins see the «إدارة الموقع» link in the top menu: they keep the full page.
    if (document.querySelector('a[href*="/admin/search.php"]')) { return; }
    var blogTitles = @@TITLES@@;
    function isBlog(text) { return blogTitles.indexOf(text.trim()) !== -1; }
    function hide(el) { el.style.setProperty("display", "none", "important"); }
    document.querySelectorAll("#region-main .card").forEach(function (card) {
        var title = card.querySelector(".card-title");
        card.querySelectorAll("li").forEach(function (li) {
            var a = li.querySelector("a"), href = a ? (a.getAttribute("href") || "") : "";
            if (href.indexOf("/user/contentbank.php") !== -1 || href.indexOf("/user/editor.php") !== -1 ||
                href.indexOf("/badges/mybackpack.php") !== -1 ||
                href.indexOf("/blog/") !== -1 || isBlog(li.textContent)) { hide(li); }
        });
        var left = Array.prototype.filter.call(card.querySelectorAll("li"), function (li) { return li.style.display !== "none"; });
        if ((title && isBlog(title.textContent)) || left.length === 0) { hide(card.closest(".col-md-4") || card); }
    });
})();
</script>
HTML;
$html = str_replace('@@TITLES@@', $titlesjson, $html);
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Preferences admin-only applied.\n";
