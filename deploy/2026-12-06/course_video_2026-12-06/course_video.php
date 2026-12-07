<?php
// Intro videos on the course info page (/course/info.php), at the side on desktop, above the text on mobile.
// File API (course summary area) + update_course + Custom CSS block; core and theme files untouched.
//   php course_video.php            -> save old values (first run only) + apply (safe to re-run)
//   php course_video.php rollback   -> old descriptions back, uploaded videos removed, CSS block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');

const VIDEOS = 'C:/Moodle/branding/course_videos';
const COURSES = [3 => 'excel_intro', 4 => 'ai_tools_intro'];   // course id => video base name
const CSS_START = '/* ===== MISHKAT COURSE VIDEO - START ===== */';
const CSS_END = '/* ===== MISHKAT COURSE VIDEO - END ===== */';
$json = __DIR__ . '/course_video_old_values.json';
$fs = get_file_storage();

function strip_css(string $css): string {
    return preg_replace('/\n?' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
function own_files(int $courseid, string $base): array {
    return ["$base.mp4", "{$base}_poster.jpg"];
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($json), true);
    foreach (COURSES as $id => $base) {
        $ctx = context_course::instance($id);
        foreach (own_files($id, $base) as $name) {
            if ($f = $fs->get_file($ctx->id, 'course', 'summary', 0, '/', $name)) { $f->delete(); }
        }
        update_course((object)['id' => $id, 'summary' => $old['summaries'][$id]]);
        echo "course $id restored\n";
    }
    set_config('customcss', strip_css((string)get_config('theme_academi', 'customcss')), 'theme_academi');
    theme_reset_all_caches();
    exit("Course videos rolled back.\n");
}

if (!file_exists($json)) {
    $s = [];
    foreach (array_keys(COURSES) as $id) { $s[$id] = $DB->get_field('course', 'summary', ['id' => $id]); }
    file_put_contents($json, json_encode(['saved_at' => date('c'), 'summaries' => $s],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Videos + posters into each course description's own file area; video block at the top of the description.
foreach (COURSES as $id => $base) {
    $ctx = context_course::instance($id);
    foreach (own_files($id, $base) as $name) {
        if ($f = $fs->get_file($ctx->id, 'course', 'summary', 0, '/', $name)) { $f->delete(); }
        $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'course', 'filearea' => 'summary',
            'itemid' => 0, 'filepath' => '/', 'filename' => $name], VIDEOS . "/$name");
    }
    $summary = $DB->get_field('course', 'summary', ['id' => $id]);
    $summary = preg_replace('~<div class="mc-video">.*?</div>\s*~s', '', $summary);   // re-run safe
    $video = '<div class="mc-video"><video controls preload="metadata" playsinline poster="@@PLUGINFILE@@/' . $base . '_poster.jpg">'
        . '<source src="@@PLUGINFILE@@/' . $base . '.mp4" type="video/mp4"></video></div>' . "\n";
    $summary = preg_replace('~(<div class="mishkat-course">\s*)~', '$1' . $video, $summary, 1);
    // "ChatGPT وClaude": a Latin word glued to "و" breaks the right-to-left order -> space after "و".
    $summary = str_replace('وClaude', 'و Claude', $summary);
    update_course((object)['id' => $id, 'summary' => $summary, 'summaryformat' => FORMAT_HTML]);
    echo "course $id: video added ($base)\n";
}

// 2. Layout (Custom CSS). Video only on the course info page; desktop = video column at the side (sticky).
$css = CSS_START . <<<'CSS'

.mc-video { display: none; }
body#page-course-info .mc-video { display: block; margin: 0 0 18px; }
body#page-course-info .mc-video .mediaplugin,
body#page-course-info .mc-video .mediaplugin > div { max-width: 100% !important; margin: 0 !important; }
body#page-course-info .mc-video .video-js,
body#page-course-info .mc-video video { width: 100%; border-radius: 14px; overflow: hidden; background: #0f5132;
    box-shadow: 0 8px 24px rgba(15, 81, 50, .18); border: 3px solid #c39237; }
body#page-course-info .coursebox:has(.mc-video) .courseimage { display: none !important; }
/* Moodle wraps descriptions in .no-overflow (overflow:auto), which stops "sticky"; this description has no wide content. */
body#page-course-info .no-overflow:has(.mc-video) { overflow: visible; }
@media (min-width: 992px) {
    body#page-course-info .mishkat-course:has(> .mc-video) {
        display: grid; grid-template-columns: minmax(0, 1fr) minmax(320px, 40%); column-gap: 32px; align-items: start;
    }
    body#page-course-info .mishkat-course:has(> .mc-video) > :not(.mc-video) { grid-column: 1; }
    body#page-course-info .mishkat-course > .mc-video {
        grid-column: 2; grid-row: 1 / span 40; position: sticky; top: calc(var(--mishkat-head, 74px) + 16px); margin: 0;
    }
}

CSS . CSS_END;
$current = strip_css((string)get_config('theme_academi', 'customcss'));
set_config('customcss', rtrim($current) . "\n\n" . $css . "\n", 'theme_academi');
theme_reset_all_caches();
echo "CSS block added\n";
