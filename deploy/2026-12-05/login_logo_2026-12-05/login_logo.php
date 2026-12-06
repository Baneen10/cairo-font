<?php
// Login page logo = site logo (core_admin/logo) -> C:\Moodle\branding\04-vertical-slogan-white.png
// On request: the old logo file is removed from Moodle (File API). A copy is exported first to old_logo\ here.
//   php login_logo.php            -> export old file(s) + old setting, delete old, upload new, set config
//   php login_logo.php rollback   -> remove new, upload the exported old file back, restore setting
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const NEWLOGO = 'C:/Moodle/branding/04-vertical-slogan-white.png';
$dir = __DIR__ . '/old_logo';
$json = __DIR__ . '/login_logo_old_value.json';
$ctx = context_system::instance();
$fs = get_file_storage();

function area_files($fs, $ctx) {
    return $fs->get_area_files($ctx->id, 'core_admin', 'logo', 0, 'filename', false);
}
function put($fs, $ctx, string $path, string $name) {
    $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'core_admin', 'filearea' => 'logo',
        'itemid' => 0, 'filepath' => '/', 'filename' => $name], $path);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($json), true);
    foreach (area_files($fs, $ctx) as $f) { $f->delete(); }
    foreach ($old['files'] as $name) { put($fs, $ctx, "$dir/$name", $name); }
    set_config('logo', $old['setting'], 'core_admin');
    theme_reset_all_caches();
    exit("Old site logo restored: {$old['setting']}\n");
}

if (!is_readable(NEWLOGO)) { exit("Missing " . NEWLOGO . "\n"); }
$newname = basename(NEWLOGO);

// 1. Export the old file(s) once (copy kept for rollback).
if (!file_exists($json)) {
    @mkdir($dir, 0777, true);
    $names = [];
    foreach (area_files($fs, $ctx) as $f) {
        $f->copy_content_to("$dir/" . $f->get_filename());
        $names[] = $f->get_filename();
        echo "exported: " . $f->get_filename() . " (" . $f->get_filesize() . " bytes)\n";
    }
    file_put_contents($json, json_encode(['saved_at' => date('c'), 'setting' => get_config('core_admin', 'logo'),
        'files' => $names], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

// 2. Remove every other file in the logo area, 3. upload the new one.
foreach (area_files($fs, $ctx) as $f) {
    if ($f->get_filename() !== $newname) { echo "deleted from Moodle: " . $f->get_filename() . "\n"; $f->delete(); }
}
if (!$fs->get_file($ctx->id, 'core_admin', 'logo', 0, '/', $newname)) {
    put($fs, $ctx, NEWLOGO, $newname);
    echo "uploaded: $newname\n";
}
set_config('logo', '/' . $newname, 'core_admin');
theme_reset_all_caches();
echo "core_admin/logo = " . get_config('core_admin', 'logo') . "\n";
echo "files now in area: " . implode(', ', array_map(fn($f) => $f->get_filename(), area_files($fs, $ctx))) . "\n";
