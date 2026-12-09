<?php
// Student Dashboard for «مِشكاة الأسباط» on the DEFAULT Dashboard page (Site admin > Appearance > Default Dashboard page).
// New order in the main column ("content" region):
//   1. «ترحيب مِشكاة» welcome card (block_mishkatwelcome, section welcome)
//   2. Timeline («المطلوب منك»)        - existing block, moved
//   3. Course overview («مقرراتي»)     - added
//   4. «شهاداتي» certificates card     (block_mishkatwelcome, section certificates)
// Calendar (month) and Recently accessed items are HIDDEN on the default page (not deleted).
// Users who already have their own Dashboard copy keep it until it is reset (separate step: reset_user / reset_all).
// Official block APIs only; core and theme files untouched.
//   php dashboard.php                    -> save old values (first run only) + apply (safe to re-run)
//   php dashboard.php rollback           -> default page back to how it was (added blocks removed, hidden ones shown)
//   php dashboard.php reset_user <id>    -> reset ONE user's Dashboard to the default (official my_reset_page)
//   php dashboard.php reset_all          -> reset ALL users' Dashboards (= «Reset Dashboard for all users»)
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/my/lib.php');

$oldfile = __DIR__ . '/dashboard_old_values.json';
$sys = context_system::instance();
$def = my_get_page(null, MY_PAGE_PRIVATE);
$subpage = (string)$def->id;
$action = $argv[1] ?? 'apply';

/**
 * Block instances on the default Dashboard page.
 */
function dash_instances(int $ctxid, string $subpage): array {
    global $DB;
    return $DB->get_records_select('block_instances',
        'parentcontextid = ? AND pagetypepattern = ? AND subpagepattern = ?',
        [$ctxid, 'my-index', $subpage], 'defaultregion, defaultweight');
}

/**
 * Show / hide a block on the default page through block_positions (the same table the "Hide" action uses).
 */
function dash_position(stdClass $bi, int $ctxid, string $subpage, int $visible, string $region, int $weight): void {
    global $DB;
    $key = ['blockinstanceid' => $bi->id, 'contextid' => $ctxid, 'pagetype' => 'my-index', 'subpage' => $subpage];
    $rec = (object)($key + ['visible' => $visible, 'region' => $region, 'weight' => $weight]);
    if ($id = $DB->get_field('block_positions', 'id', $key)) {
        $rec->id = $id;
        $DB->update_record('block_positions', $rec);
    } else {
        $DB->insert_record('block_positions', $rec);
    }
}

if ($action === 'reset_user') {
    $userid = (int)($argv[2] ?? 0);
    if (!$userid || !$DB->record_exists('user', ['id' => $userid, 'deleted' => 0])) {
        exit("Usage: php dashboard.php reset_user <userid>\n");
    }
    my_reset_page($userid, MY_PAGE_PRIVATE);
    exit("Dashboard of user $userid reset to the default.\n");
}
if ($action === 'reset_all') {
    my_reset_page_for_all_users(MY_PAGE_PRIVATE, 'my-index');
    exit("Dashboard reset for all users.\n");
}

if ($action === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    $oldids = array_map('intval', array_column($old['instances'], 'id'));
    foreach (dash_instances($sys->id, $subpage) as $bi) {
        if (!in_array((int)$bi->id, $oldids, true)) {
            blocks_delete_instance($bi);   // only blocks this script added
            echo "removed added block {$bi->blockname} ({$bi->id})\n";
        }
    }
    foreach ($old['instances'] as $o) {
        $DB->set_field('block_instances', 'defaultregion', $o['defaultregion'], ['id' => $o['id']]);
        $DB->set_field('block_instances', 'defaultweight', $o['defaultweight'], ['id' => $o['id']]);
    }
    $DB->delete_records_list('block_positions', 'blockinstanceid', $oldids ?: [0]);
    foreach ($old['positions'] as $p) {
        unset($p['id']);
        $DB->insert_record('block_positions', (object)$p);
    }
    purge_all_caches();
    exit("Default Dashboard rolled back.\n");
}

// Save old values once.
if (!file_exists($oldfile)) {
    $instances = array_values(array_map(function ($b) {
        return ['id' => $b->id, 'blockname' => $b->blockname, 'defaultregion' => $b->defaultregion,
            'defaultweight' => $b->defaultweight];
    }, dash_instances($sys->id, $subpage)));
    $ids = array_column($instances, 'id') ?: [0];
    $positions = array_values(array_map(function ($p) { return (array)$p; },
        $DB->get_records_list('block_positions', 'blockinstanceid', $ids)));
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'default_page_id' => $def->id,
        'instances' => $instances, 'positions' => $positions], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "old values saved\n";
}

// The page as Moodle builds it for «Default Dashboard page».
$page = new moodle_page();
$page->set_context($sys);
$page->set_pagetype('my-index');
$page->set_subpage($subpage);
$page->blocks->add_region('content');

$find = function (string $name, ?string $section = null) use ($sys, $subpage) {
    foreach (dash_instances($sys->id, $subpage) as $bi) {
        if ($bi->blockname !== $name) {
            continue;
        }
        if ($section !== null) {
            $cfg = $bi->configdata ? unserialize_object(base64_decode($bi->configdata)) : new stdClass();
            if (($cfg->section ?? 'welcome') !== $section) {
                continue;
            }
        }
        return $bi;
    }
    return null;
};
$add = function (string $name, int $weight, ?string $section = null) use ($page, $find, $DB) {
    if ($bi = $find($name, $section)) {
        return $bi;
    }
    $page->blocks->add_block($name, 'content', $weight, false, 'my-index', $page->subpage);
    $bi = $DB->get_record_sql("SELECT * FROM {block_instances} WHERE blockname = ? AND parentcontextid = ?
        AND pagetypepattern = 'my-index' AND subpagepattern = ? ORDER BY id DESC", [$name, $page->context->id, $page->subpage],
        IGNORE_MULTIPLE);
    if ($section !== null) {
        $DB->set_field('block_instances', 'configdata', base64_encode(serialize((object)['section' => $section])),
            ['id' => $bi->id]);
    }
    echo "added $name" . ($section ? " ($section)" : '') . "\n";
    return $bi;
};

// Wanted order (weights) in the main column.
$order = [
    [$add('mishkatwelcome', -10, 'welcome'), -10],
    [$find('timeline') ?: $add('timeline', 0), 0],
    [$add('myoverview', 1), 1],
    [$add('mishkatwelcome', 2, 'certificates'), 2],
];
foreach ($order as [$bi, $weight]) {
    $DB->update_record('block_instances', (object)['id' => $bi->id, 'defaultregion' => 'content', 'defaultweight' => $weight]);
    dash_position($bi, $sys->id, $subpage, 1, 'content', $weight);
}
// Hidden on the default page (kept, not deleted).
foreach (['calendar_month', 'recentlyaccesseditems'] as $name) {
    if ($bi = $find($name)) {
        dash_position($bi, $sys->id, $subpage, 0, $bi->defaultregion, (int)$bi->defaultweight);
        echo "hidden $name\n";
    }
}
purge_all_caches();
echo "Default Dashboard applied.\n";
