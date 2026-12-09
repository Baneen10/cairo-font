<?php
// Login page background: the new Mishkat icon (C:/Moodle/branding/11-icon-white.png) as a faint pattern on white,
// instead of the old pattern with the previous emblem. Uses the Academi setting «Login background image»
// (theme_academi/loginbg, a file setting) through Moodle's file API - theme files untouched.
// The pattern image is built by make_pattern.php -> C:/Moodle/branding/login_bg_icon_pattern.png
//   php login_bg.php            -> save old image + value (first run only) + apply (safe to re-run)
//   php login_bg.php rollback   -> old image back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const NEWFILE = 'C:/Moodle/branding/login_bg_icon_pattern.png';
$oldjson = __DIR__ . '/login_bg_old_value.json';
$fs = get_file_storage();
$ctx = context_system::instance();

function put_bg(string $path, string $name): void {
    global $fs, $ctx;
    $fs->delete_area_files($ctx->id, 'theme_academi', 'loginbg', 0);
    $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'theme_academi', 'filearea' => 'loginbg',
        'itemid' => 0, 'filepath' => '/', 'filename' => $name], $path);
    set_config('loginbg', '/' . $name, 'theme_academi');
    theme_reset_all_caches();
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldjson), true);
    put_bg(__DIR__ . '/' . $old['savedfile'], $old['filename']);
    exit("Login background rolled back to {$old['filename']}.\n");
}

if (!file_exists($oldjson)) {
    $files = $fs->get_area_files($ctx->id, 'theme_academi', 'loginbg', 0, 'id', false);
    $f = reset($files);
    $saved = 'old_loginbg.' . pathinfo($f->get_filename(), PATHINFO_EXTENSION);
    $f->copy_content_to(__DIR__ . '/' . $saved);
    file_put_contents($oldjson, json_encode(['saved_at' => date('c'), 'theme_academi/loginbg' => get_config('theme_academi', 'loginbg'),
        'filename' => $f->get_filename(), 'savedfile' => $saved], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "old image saved as $saved\n";
}

if (!file_exists(NEWFILE)) {
    exit("Missing " . NEWFILE . " - run: php make_pattern.php " . NEWFILE . "\n");
}
put_bg(NEWFILE, 'login_bg_icon_pattern.png');
echo "Login background applied.\n";
