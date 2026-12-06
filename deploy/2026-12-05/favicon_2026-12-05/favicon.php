<?php
// Favicon + shortcut/tile icon = C:\Moodle\branding\11-icon-white.png (1024x1024 PNG).
// Official APIs only: File API (get_file_storage) + set_config. Old files are kept in their file areas.
//   php favicon.php            -> save old values (first run only) + apply
//   php favicon.php rollback   -> restore old setting values + remove the head block
// Changes:
//   1. theme_academi/favicon : -> /11-icon-white.png   (file area theme_academi/favicon)  = browser tab "shortcut icon"
//   2. core_admin/favicon    : -> /11-icon-white.png   (file area core_admin/favicon)     = Moodle-wide favicon
//   3. core additionalhtmlhead : + marked block with apple-touch-icon and Windows tile meta tags
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const ICON = 'C:/Moodle/branding/11-icon-white.png';
const HEAD_START = '<!-- MISHKAT ICONS START -->';
const HEAD_END = '<!-- MISHKAT ICONS END -->';
$oldfile = __DIR__ . '/favicon_old_values.json';
$syscontext = context_system::instance();

function strip_head(string $html): string {
    return preg_replace('/\n?' . preg_quote(HEAD_START, '/') . '.*?' . preg_quote(HEAD_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('favicon', $old['theme_academi_favicon'], 'theme_academi');
    set_config('favicon', $old['core_admin_favicon'], 'core_admin');
    set_config('additionalhtmlhead', strip_head((string)$CFG->additionalhtmlhead));
    theme_reset_all_caches();
    exit("Favicon rolled back.\n");
}

if (!is_readable(ICON)) { exit("Missing " . ICON . "\n"); }
if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode([
        'saved_at' => date('c'),
        'theme_academi_favicon' => get_config('theme_academi', 'favicon'),
        'core_admin_favicon' => get_config('core_admin', 'favicon'),
        'additionalhtmlhead' => $CFG->additionalhtmlhead,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

$fs = get_file_storage();
$name = basename(ICON);
foreach ([['theme_academi', 'favicon'], ['core_admin', 'favicon']] as [$component, $area]) {
    $rec = ['contextid' => $syscontext->id, 'component' => $component, 'filearea' => $area,
            'itemid' => 0, 'filepath' => '/', 'filename' => $name];
    if (!$fs->get_file($syscontext->id, $component, $area, 0, '/', $name)) {
        $fs->create_file_from_pathname($rec, ICON);
        echo "uploaded to $component/$area\n";
    }
    set_config('favicon', '/' . $name, $component);
}

// Shortcut / tile icons (no Moodle setting exists for these) - served by the theme favicon file area.
$url = '/pluginfile.php/' . $syscontext->id . '/theme_academi/favicon/1/' . $name;
$block = HEAD_START . "\n"
       . '<link rel="apple-touch-icon" href="' . $url . '">' . "\n"
       . '<meta name="msapplication-TileImage" content="' . $url . '">' . "\n"
       . '<meta name="msapplication-TileColor" content="#0f5132">' . "\n"
       . HEAD_END;
$head = strip_head((string)$CFG->additionalhtmlhead);
set_config('additionalhtmlhead', rtrim($head) . "\n" . $block . "\n");

theme_reset_all_caches();
echo "theme_academi/favicon = " . get_config('theme_academi', 'favicon') . "\n";
echo "core_admin/favicon    = " . get_config('core_admin', 'favicon') . "\n";
echo "icon url: $url\nFavicon applied.\n";
