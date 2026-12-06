<?php
// Front page hero video (replaces the Academi slider without deleting it).
//   php hero_video.php            -> save old values, upload video+poster (File API), hide slider,
//                                   put <video> in front page section 1 summary, append Custom CSS
//   php hero_video.php rollback   -> show slider again, restore section summary and Custom CSS
//   php hero_video.php update-css -> rewrite only the marked hero CSS block
// Uploaded files are left in place on rollback (harmless, reusable).
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');

const VIDEO = 'C:/Moodle/branding/hero_mishkat_noor_final.mp4';
const POSTER = 'C:/Moodle/branding/noor_final_poster.jpg';
const CSS_START = '/* ===== MISHKAT HERO VIDEO - START ===== */';
const CSS_END = '/* ===== MISHKAT HERO VIDEO - END ===== */';

$oldfile = __DIR__ . '/old_values.json';
$ctx = context_course::instance(SITEID);
$section = $DB->get_record('course_sections', ['course' => SITEID, 'section' => 1], '*', MUST_EXIST);
\core\session\manager::set_user(get_admin());

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('toggleslideshow', $old['toggleslideshow'], 'theme_academi');
    course_update_section(SITEID, $section, ['summary' => $old['section_summary'], 'summaryformat' => $old['section_summaryformat']]);
    // Remove only our CSS block (keeps any other CSS edits made since).
    $css = (string)get_config('theme_academi', 'customcss');
    $css = preg_replace('/\n?' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
    set_config('customcss', $css, 'theme_academi');
    theme_reset_all_caches();
    echo "Rolled back: slider shown, section summary + Custom CSS restored.\n";
    exit;
}

if (($argv[1] ?? '') === 'update-css') {
    // Replace only our marked CSS block with the current hero_css().
    $css = (string)get_config('theme_academi', 'customcss');
    $css = preg_replace('/' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '/s', str_replace(['\\', '$'], ['\\\\', '\\$'], hero_css()), $css, 1, $n);
    if ($n !== 1) { exit("Hero CSS block not found.\n"); }
    set_config('customcss', $css, 'theme_academi');
    theme_reset_all_caches();
    exit("Hero CSS block updated.\n");
}

if (file_exists($oldfile)) { exit("old_values.json already exists - already applied? Not running twice.\n"); }
foreach ([VIDEO, POSTER] as $p) { if (!is_readable($p)) { exit("Missing $p\n"); } }

// 1. Save old values.
file_put_contents($oldfile, json_encode([
    'saved_at' => date('c'),
    'toggleslideshow' => get_config('theme_academi', 'toggleslideshow'),
    'section_id' => $section->id,
    'section_summary' => $section->summary,
    'section_summaryformat' => $section->summaryformat,
    'customcss' => get_config('theme_academi', 'customcss'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// 2. Upload files to the section's own file area (component course, filearea section, itemid = section id).
$fs = get_file_storage();
foreach ([VIDEO, POSTER] as $p) {
    $rec = ['contextid' => $ctx->id, 'component' => 'course', 'filearea' => 'section',
            'itemid' => $section->id, 'filepath' => '/', 'filename' => basename($p)];
    if (!$fs->get_file($rec['contextid'], 'course', 'section', $section->id, '/', $rec['filename'])) {
        $fs->create_file_from_pathname($rec, $p);
    }
    echo "uploaded: " . basename($p) . "\n";
}

// 3. Hide the slider (images and slide settings untouched).
set_config('toggleslideshow', 0, 'theme_academi');

// 4. Put the video at the top of front page section 1 summary.
$video = '<div class="mishkat-hero"><video class="nomediaplugin" src="@@PLUGINFILE@@/' . basename(VIDEO) . '" '
       . 'poster="@@PLUGINFILE@@/' . basename(POSTER) . '" autoplay muted loop playsinline preload="auto"></video></div>';
course_update_section(SITEID, $section, ['summary' => $video . $section->summary, 'summaryformat' => FORMAT_HTML]);

// 5. Append Custom CSS (front page only, full width, no horizontal scroll).
set_config('customcss', rtrim((string)get_config('theme_academi', 'customcss')) . "\n\n" . hero_css() . "\n", 'theme_academi');
theme_reset_all_caches();

$s = $DB->get_record('course_sections', ['id' => $section->id]);
echo "toggleslideshow=" . get_config('theme_academi', 'toggleslideshow') . "\nsection summary: {$s->summary}\n";

/**
 * The hero CSS block (between CSS_START / CSS_END markers).
 * Academi hides the front page section (.course-content) for non-editing views; show it only when it holds the hero.
 */
function hero_css(): string {
    return CSS_START . '
#page-wrapper { overflow-x: clip; }
.pagelayout-frontpage .course-content:has(.mishkat-hero) { display: block; max-width: none; }
.pagelayout-frontpage .course-content:has(.mishkat-hero) li.section { margin: 0; padding: 0; border: 0; }
.pagelayout-frontpage .course-content:has(.mishkat-hero) .section-item { padding: 0; border: 0; background: transparent; box-shadow: none; }
.pagelayout-frontpage .course-content:has(.mishkat-hero) .course-section-header { display: none !important; }
.pagelayout-frontpage .course-content:has(.mishkat-hero) [data-for="sectioninfo"] { margin: 0 !important; }
.pagelayout-frontpage .no-overflow:has(> .mishkat-hero) { overflow: visible; }
/* All front page wrappers are already edge-to-edge (no padding), so the hero just fills its container.
   No 100vw (it includes the scrollbar and shifts the video in RTL). */
#page-site-index .mishkat-hero {
    width: auto; max-width: 100%;
    margin: 0 0 1.5rem 0;
    line-height: 0; background: #f8f5ee;
    /* exact box + clip: hides the thin dark hairlines Chrome draws at a video\'s edges at fractional sizes (125% scaling) */
    aspect-ratio: 1920 / 700; overflow: hidden; position: relative;
}
/* Header logo hidden on the front page only (the name is in the video). Menu and search stay. */
#page-site-index .navbar .navbar-brand.has-logo { display: none !important; }
#page-site-index .mishkat-hero video {
    display: block; width: 100%; height: 100%; max-width: none; margin: 0; object-fit: cover;
    /* zoom in 1.5% so the video overflows the box on every side; the box clips it,
       so no edge line (top/bottom/left/right) can show. No vw, no horizontal scroll. */
    transform: scale(1.015); transform-origin: center;
}
' . CSS_END;
}
