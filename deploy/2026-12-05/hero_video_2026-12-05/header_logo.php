<?php
// Header logo -> name_only.png (via File API, same file area the theme_academi/logo setting uses).
//   php header_logo.php            -> upload name_only.png to theme_academi/logo area, point the setting at it, add CSS
//   php header_logo.php rollback   -> point the setting back at the old logo, remove the CSS block
// No file is deleted: the old logo stays in the same area.
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const NEWLOGO = 'C:/Moodle/branding/name_only.png';
const CSS_START = '/* ===== MISHKAT HEADER LOGO - START ===== */';
const CSS_END = '/* ===== MISHKAT HEADER LOGO - END ===== */';
$oldfile = __DIR__ . '/header_logo_old_values.json';
$ctx = context_system::instance();
$fs = get_file_storage();

function logo_css(): string {
    return CSS_START . '
/* Name-only logo, about 64px high, never cropped. Selectors match the theme rule
   ".header-main .navbar.navbar-light .navbar-brand.has-logo" (max-width:200px) so ours wins. */
.header-main .navbar.navbar-light .navbar-brand.has-logo { max-width: none; height: auto; display: flex; align-items: center; padding-top: 0; padding-bottom: 0; flex-shrink: 0; }
.header-main .navbar.navbar-light .navbar-brand.has-logo .logo { display: flex; align-items: center; height: auto; overflow: visible; }
.header-main .navbar.navbar-light .navbar-brand.has-logo .logo img { height: 64px; max-height: 64px; width: auto; max-width: none; object-fit: contain; }
@media (max-width: 575.98px) {
    .header-main .navbar.navbar-light .navbar-brand.has-logo .logo img { height: 40px; max-height: 40px; }
}
' . CSS_END;
}
function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('logo', $old['logo'], 'theme_academi');
    set_config('customcss', strip_block((string)get_config('theme_academi', 'customcss')), 'theme_academi');
    theme_reset_all_caches();
    exit("Rolled back: logo = {$old['logo']}, logo CSS block removed.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'logo' => get_config('theme_academi', 'logo')],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
if (!is_readable(NEWLOGO)) { exit("Missing " . NEWLOGO . "\n"); }

$name = basename(NEWLOGO);
if (!$fs->get_file($ctx->id, 'theme_academi', 'logo', 0, '/', $name)) {
    $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'theme_academi', 'filearea' => 'logo',
        'itemid' => 0, 'filepath' => '/', 'filename' => $name], NEWLOGO);
}
set_config('logo', '/' . $name, 'theme_academi');

$css = strip_block((string)get_config('theme_academi', 'customcss'));
set_config('customcss', rtrim($css) . "\n\n" . logo_css() . "\n", 'theme_academi');
theme_reset_all_caches();

echo "logo setting = " . get_config('theme_academi', 'logo') . "\nfiles in logo area: ";
foreach ($fs->get_area_files($ctx->id, 'theme_academi', 'logo', 0, 'filename', false) as $f) { echo $f->get_filename() . '  '; }
echo "\n";
