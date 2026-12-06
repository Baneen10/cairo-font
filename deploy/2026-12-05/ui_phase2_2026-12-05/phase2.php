<?php
// UI phase 2 (front page) - official APIs only (course_update_section, set_config); theme files untouched.
//   php phase2.php            -> save old values (first run only) + apply (safe to re-run)
//   php phase2.php rollback   -> restore the hero section summary + remove the CSS block
// Changes:
//   5. Header calls-to-action (revised): video stays clean; "تسجيل الدخول" in the top bar becomes a white pill
//      button and "المقررات الدراسية" / "مقرراتي" in the menu become green pills (all pages).
//   6. Course package cards: title shown under the image + "ابدأ الآن" button (CSS only, whole card clickable)
//   8. Section headings (package / features / identity): deep green from the video + short gold underline
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->dirroot . '/course/lib.php');

const CSS_START = '/* ===== MISHKAT PHASE2 - START ===== */';
const CSS_END = '/* ===== MISHKAT PHASE2 - END ===== */';
const CTA_START = '<!-- MISHKAT CTA START -->';
const CTA_END = '<!-- MISHKAT CTA END -->';
$oldfile = __DIR__ . '/phase2_old_values.json';

\core\session\manager::set_user(get_admin());
$section = $DB->get_record('course_sections', ['course' => SITEID, 'section' => 1], '*', MUST_EXIST);

function strip_css(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
function strip_cta(string $html): string {
    return preg_replace('/' . preg_quote(CTA_START, '/') . '.*?' . preg_quote(CTA_END, '/') . '/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    course_update_section(SITEID, $section, ['summary' => $old['section_summary'], 'summaryformat' => $old['section_summaryformat']]);
    set_config('customcss', strip_css((string)get_config('theme_academi', 'customcss')), 'theme_academi');
    theme_reset_all_caches();
    exit("Phase 2 rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode([
        'saved_at' => date('c'),
        'section_id' => $section->id,
        'section_summary' => $section->summary,
        'section_summaryformat' => $section->summaryformat,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 5. (revised 20:46 on request) No buttons on the video - it stays clean. Any old CTA is removed from the summary.
$clean = strip_cta($section->summary);
if ($clean !== $section->summary) {
    course_update_section(SITEID, $section, ['summary' => $clean, 'summaryformat' => FORMAT_HTML]);
    echo "hero buttons removed from the video\n";
}

// CSS.
$block = CSS_START . '
/* ---------- 5. Header calls-to-action (all pages) instead of buttons on the video ---------- */
/* "تسجيل الدخول" in the green top bar -> white pill button */
.usermenu .login a {
    display: inline-block; white-space: nowrap;
    background: #fff; color: #0f5132 !important; font-weight: 700; font-size: 15px; line-height: 1.4;
    padding: 5px 20px; border-radius: 999px; text-decoration: none !important;
    transition: background-color .15s ease, color .15s ease;
}
.usermenu .login a:hover, .usermenu .login a:focus { background: #c39237; color: #fff !important; }
/* (20:52) menu items are NOT styled as buttons - all menu items keep the same look, on request */
@media (max-width: 575.98px) {
    .usermenu .login a { font-size: 13px; padding: 4px 14px; }
}

/* ---------- 6. Course package cards ---------- */
#page-site-index .promoted-courses .course-box {
    background: #fff; border-radius: 14px; overflow: hidden;
    height: auto !important; /* theme fixes it at 280px (image only), which hid the title */
    box-shadow: 0 6px 18px rgba(0, 0, 0, .08); border: 1px solid #ece7db;
    transition: transform .2s ease, box-shadow .2s ease;
}
#page-site-index .promoted-courses .course-box:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(0, 0, 0, .12); }
#page-site-index .promoted-courses .course-box .thumb img { border-radius: 0; }
/* title box: was invisible and floating over the image -> now a normal card footer */
#page-site-index #promoted-courses.promoted-courses .course-box .info {
    position: static !important; opacity: 1 !important; background: #fff !important;
    pointer-events: auto; padding: 12px 14px 16px; text-align: center; height: auto;
}
#page-site-index .promoted-courses .course-box .info h5 { margin: 0; font-size: 16px; font-weight: 700; line-height: 1.5; }
#page-site-index .promoted-courses .course-box .info h5 a { color: #0f5132 !important; text-decoration: none; display: block; }
/* "ابدأ الآن" button is part of the title link, so it is clickable */
#page-site-index .promoted-courses .course-box .info h5 a::after {
    content: "ابدأ الآن"; display: block; width: fit-content; margin: 10px auto 0;
    padding: 6px 26px; border-radius: 999px; background: #0f5132; color: #fff;
    font-size: 14px; font-weight: 700;
}
#page-site-index .promoted-courses .course-box:hover .info h5 a::after { background: #c39237; }
/* (21:44) the WHOLE card is one link: the image link is stretched over the card, so image, title,
   "ابدأ الآن" and empty space all open the course (same URL). */
#page-site-index .promoted-courses .course-box { position: relative; }
#page-site-index #promoted-courses .promatedcourse-slider .slider-item .course-box .thumb { position: static !important; }
#page-site-index .promoted-courses .course-box .thumb a::after {
    content: ""; position: absolute; inset: 0; z-index: 3; border-radius: 14px;
}

/* ---------- 8. Section headings ---------- */
#page-site-index #promoted-courses .titlebar h2,
#page-site-index .sitefeature-block-title h2,
#page-site-index #marketingspot h2 { color: #0f5132 !important; font-weight: 800; }
#page-site-index #promoted-courses .titlebar h2::after,
#page-site-index .sitefeature-block-title h2::after,
#page-site-index #marketingspot h2::after {
    content: ""; display: block; width: 64px; height: 3px; border-radius: 3px;
    background: #c39237; margin-top: 12px;
}
#page-site-index #marketingspot h2::after { margin-inline: auto; }
' . CSS_END;
$css = strip_css((string)get_config('theme_academi', 'customcss'));
set_config('customcss', rtrim($css) . "\n\n" . $block . "\n", 'theme_academi');

theme_reset_all_caches();
$s = $DB->get_record('course_sections', ['id' => $section->id]);
echo "section summary now:\n{$s->summary}\nPhase 2 applied.\n";
