<?php
// Profile merged into the Dashboard (2026-12-12). Adds two cards of block_mishkatwelcome to every Dashboard:
//   «روابط سريعة» (section links)  right after the welcome card  (weight -9)
//   «حسابي»       (section account) at the end, after «شهاداتي»   (weight 3)
// The welcome card itself (picture, e-mail, country, last login, buttons) comes from the block code (version 2026121200).
// Done on the DEFAULT Dashboard page AND on every user's own Dashboard copy (so nobody has to be reset; nothing deleted).
//   php dashboard_profile.php            -> apply (safe to re-run; ids of the added blocks saved next to the script)
//   php dashboard_profile.php rollback   -> removes only the blocks this script added
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/my/lib.php');

$logfile = __DIR__ . '/dashboard_profile_added.json';
$added = file_exists($logfile) ? json_decode(file_get_contents($logfile), true) : [];

if (($argv[1] ?? '') === 'rollback') {
    foreach ($added as $id) {
        if ($bi = $DB->get_record('block_instances', ['id' => $id])) {
            blocks_delete_instance($bi);
            echo "removed block $id\n";
        }
    }
    file_put_contents($logfile, json_encode([]));
    purge_all_caches();
    exit("Dashboard profile cards rolled back.\n");
}

/** Section of a mishkatwelcome instance. */
function mw_section(stdClass $bi): string {
    $cfg = $bi->configdata ? unserialize_object(base64_decode($bi->configdata)) : new stdClass();
    return $cfg->section ?? 'welcome';
}

/** Adds the missing cards to one Dashboard page (context + subpage). */
function mw_apply(context $ctx, string $subpage, array &$added): void {
    global $DB;
    $have = [];
    foreach ($DB->get_records('block_instances', ['parentcontextid' => $ctx->id, 'pagetypepattern' => 'my-index',
            'subpagepattern' => $subpage, 'blockname' => 'mishkatwelcome']) as $bi) {
        $have[mw_section($bi)] = true;
    }
    if (empty($have['welcome'])) {
        echo "  skip (no welcome card on this page)\n";   // a page without our cards: leave it alone
        return;
    }
    foreach (['links' => -9, 'account' => 3] as $section => $weight) {
        if (!empty($have[$section])) {
            continue;
        }
        $id = $DB->insert_record('block_instances', (object)[
            'blockname' => 'mishkatwelcome', 'parentcontextid' => $ctx->id, 'showinsubcontexts' => 0,
            'requiredbytheme' => 0, 'pagetypepattern' => 'my-index', 'subpagepattern' => $subpage,
            'defaultregion' => 'content', 'defaultweight' => $weight,
            'configdata' => base64_encode(serialize((object)['section' => $section])),
            'timecreated' => time(), 'timemodified' => time(),
        ]);
        context_block::instance($id);
        $added[] = $id;
        echo "  added $section ($id)\n";
    }
}

$sys = context_system::instance();
$def = my_get_page(null, MY_PAGE_PRIVATE);
echo "default page {$def->id}\n";
mw_apply($sys, (string)$def->id, $added);

foreach ($DB->get_records_select('my_pages', 'userid IS NOT NULL AND private = ? AND name = ?',
        [MY_PAGE_PRIVATE, '__default']) as $pg) {
    $uctx = context_user::instance($pg->userid, IGNORE_MISSING);
    if (!$uctx) {
        continue;
    }
    echo "user {$pg->userid} page {$pg->id}\n";
    mw_apply($uctx, (string)$pg->id, $added);
}
file_put_contents($logfile, json_encode(array_values(array_unique($added))));
purge_all_caches();
echo "Dashboard profile cards applied.\n";
