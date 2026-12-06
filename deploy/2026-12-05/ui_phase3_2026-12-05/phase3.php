<?php
// UI phase 3 (front page polish) - Custom CSS block only; theme files, core and page content untouched.
//   php phase3.php            -> add/replace the CSS block
//   php phase3.php rollback   -> remove the CSS block
// Items:
//   9.  "هويتنا الأكاديمية": remove the cut-off light-green square on the right, cream background like the video,
//       card top borders in the platform deep green.
//   12. Phones: green top bar on one line - phone number only (email hidden on phones), login button kept.
//   13. Phones: hero video a bit taller (16:7 instead of 1920:700, edges cropped slightly, name and lamp stay visible).
//   14. Phones: section headings smaller (24px instead of 34px).
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT PHASE3 - START ===== */';
const CSS_END = '/* ===== MISHKAT PHASE3 - END ===== */';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
$css = strip_block((string)get_config('theme_academi', 'customcss'));

if (($argv[1] ?? '') !== 'rollback') {
    $block = CSS_START . '
/* ---------- 9. Identity section ---------- */
/* (21:07) plain white, no wrapper behind the cards (beige removed, inline #f7f9f6 box of the content made transparent) */
#page-site-index #marketingspot { background: #fff !important; }
#page-site-index #marketingspot div[style*="#f7f9f6"] { background: transparent !important; }
#page-site-index #marketingspot::before { display: none !important; }
#page-site-index #marketingspot div[style*="border-top"] { border-top-color: #0f5132 !important; }

/* ---------- (21:20) Package + "ما تقدّمه" headings centred like "هويتنا", package cards centred ---------- */
#page-site-index #promoted-courses .titlebar,
#page-site-index .sitefeature-block-title { text-align: center !important; }
#page-site-index #promoted-courses .titlebar h2::after,
#page-site-index .sitefeature-block-title h2::after { margin-inline: auto; }
/* slick track is only as wide as its cards; auto margins put it in the middle (no effect once it scrolls) */
#page-site-index .promatedcourse-slider .slick-track { margin-left: auto !important; margin-right: auto !important; }

/* ---------- 12-14. Phones ---------- */
@media (max-width: 575.98px) {
    /* 12. top bar: phone only, on one line next to the login button */
    .address-head span:has(.fa-envelope-o) { display: none !important; }
    .address-head span { white-space: nowrap; font-size: 13px; }
    /* 13. hero a bit taller */
    #page-site-index .mishkat-hero { aspect-ratio: 16 / 7; }
    /* 14. smaller section headings */
    #page-site-index #promoted-courses .titlebar h2,
    #page-site-index .sitefeature-block-title h2,
    #page-site-index #marketingspot h2 { font-size: 24px !important; line-height: 1.4; }
}
' . CSS_END;
    $css = rtrim($css) . "\n\n" . $block . "\n";
}
set_config('customcss', $css, 'theme_academi');
theme_reset_all_caches();
echo (($argv[1] ?? '') === 'rollback') ? "Phase 3 CSS removed.\n" : "Phase 3 CSS added.\n";
