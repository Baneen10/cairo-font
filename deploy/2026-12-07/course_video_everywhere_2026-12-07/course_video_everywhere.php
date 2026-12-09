<?php
// Course intro videos on more pages (builds on course_video_2026-12-06, which put the videos into the course
// descriptions and shows them on /course/info.php).
//  - Enrolment page (/enrol/index.php): the video above the description.
//  - Inside the course (/course/view.php): no video (removed 2026-12-07 at the owner's request).
// Not on course cards, course images or course lists (user's choice).
// A marked block in core additionalhtmlfooter (styles + script); core and theme files untouched.
// The video list is the same as in course_video.php: add a course there and here, then re-run both.
//   php course_video_everywhere.php            -> save old value (first run only) + apply (safe to re-run)
//   php course_video_everywhere.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT COURSE-VIDEO-EVERYWHERE START -->';
const B_END = '<!-- MISHKAT COURSE-VIDEO-EVERYWHERE END -->';
const COURSES = [3 => 'excel_intro', 4 => 'ai_tools_intro'];   // same list as course_video.php
$oldfile = __DIR__ . '/course_video_everywhere_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Course video everywhere rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

// Video + poster paths (relative to the site address), only for videos that really exist in the course description.
$fs = get_file_storage();
$map = [];
foreach (COURSES as $id => $base) {
    $ctx = context_course::instance($id);
    if (!$fs->get_file($ctx->id, 'course', 'summary', 0, '/', "$base.mp4")) {
        echo "course $id: video file missing, skipped\n";
        continue;
    }
    $map[$id] = [
        'mp4' => "/pluginfile.php/{$ctx->id}/course/summary/$base.mp4",
        'poster' => "/pluginfile.php/{$ctx->id}/course/summary/{$base}_poster.jpg",
    ];
}
$mapjson = json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);

$html = <<<'HTML'
<style>
/* Enrolment page: video above the description (the course image stays hidden only where the video shows). */
#page-enrol-index .mc-video { display: block; max-width: 720px; margin: 0 auto 18px; }
#page-enrol-index .coursebox:has(.mc-video) .courseimage { display: none !important; }
#page-enrol-index .mc-video .mediaplugin, #page-enrol-index .mc-video .mediaplugin > div { max-width: 100% !important; margin: 0 !important; }
#page-enrol-index .mc-video .video-js, #page-enrol-index .mc-video video {
    width: 100%; border-radius: 14px; overflow: hidden; background: #0f5132; border: 3px solid #c39237;
    box-shadow: 0 8px 24px rgba(15, 81, 50, .18);
}
#page-enrol-index .no-overflow:has(.mc-video) { overflow: visible; }
/* Inside the course (/course/view.php): NO video - removed 2026-12-07 at the owner's request
   (enrolled students already joined; the intro video is for people deciding to join). */
</style>
HTML;
$html = str_replace('@@MAP@@', $mapjson, $html);
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Course video everywhere applied (" . count($map) . " courses).\n";
