<?php
// Profile page (/user/profile.php): the «إعادة تعيين الصفحة إلى الوضع الافتراضي» button (resets the profile page
// blocks) is not shown to anyone.
//  1. LOCK (official permissions): moodle/user:manageownblocks = Prohibit for the "Authenticated user" role, so users
//     cannot turn on editing on their profile page (no block changes, so no need for the reset button). It is only
//     used on the profile page. Personal details (name, photo, email...) are still editable as before.
//  2. HIDE (display only): site admins ignore permissions, so one marked line in Academi Custom CSS hides the button
//     on the profile page for everyone. The Dashboard reset button is NOT touched.
//   php profile_reset.php            -> save old values (first run only) + apply (safe to re-run)
//   php profile_reset.php rollback   -> old permission back + CSS block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CAP = 'moodle/user:manageownblocks';
const ROLE = 'user';   // Authenticated user (every logged-in account)
const B_START = '/* MISHKAT PROFILE-RESET START */';
const B_END = '/* MISHKAT PROFILE-RESET END */';
$oldfile = __DIR__ . '/profile_reset_old_values.json';

function strip_block(string $css): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $css);
}

$sys = context_system::instance();
$roleid = $DB->get_field('role', 'id', ['shortname' => ROLE], MUST_EXIST);
$css = (string)get_config('theme_academi', 'customcss');

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    if ($old['permission'] === null) {
        unassign_capability(CAP, $roleid, $sys->id);
    } else {
        assign_capability(CAP, (int)$old['permission'], $roleid, $sys->id, true);
    }
    $sys->mark_dirty();
    set_config('customcss', strip_block($css), 'theme_academi');
    theme_reset_all_caches();
    exit("Profile reset button rolled back.\n");
}

if (!file_exists($oldfile)) {
    $perm = $DB->get_field('role_capabilities', 'permission',
        ['roleid' => $roleid, 'contextid' => $sys->id, 'capability' => CAP]) ?: null;
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'role' => ROLE, 'capability' => CAP,
        'permission' => $perm, 'theme_academi/customcss' => $css], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Lock.
assign_capability(CAP, CAP_PROHIBIT, $roleid, $sys->id, true);
$sys->mark_dirty();
echo CAP . " prohibited for role " . ROLE . "\n";

// 2. Hide (the reset button is a single-button form with a hidden input name="reset").
$block = B_START . "\n"
    . "/* الملف الشخصي: إخفاء زر «إعادة تعيين الصفحة إلى الوضع الافتراضي» عن الكل (والطلاب مقفول عليهم تحرير الصفحة) - 2026-12-08 */\n"
    . "#page-user-profile .singlebutton:has(input[name=\"reset\"]) { display: none !important; }\n"
    . B_END;
set_config('customcss', rtrim(strip_block($css)) . "\n\n" . $block . "\n", 'theme_academi');
theme_reset_all_caches();
echo "Profile reset button hidden.\n";
