<?php
// New site footer (all pages): logo + description + round light-gold social icons, then columns
// «المميزات» (with «درّس معنا» -> /join_teacher.php), «المنصّة», «تواصل معنا», «سياساتنا». Copyright line unchanged.
//  1. Footer logo (Academi setting «Footer logo», theme_academi/footerlogo) replaced by the same logo WITHOUT the gold
//     band «نورٌ يُلهم، وعطاءٌ يُثمر» (C:/Moodle/branding/03-vertical-band-noband.png, made by this script). Old file kept.
//  2. A marked block in core additionalhtmlfooter (styles + template + script) puts the new layout in the footer
//     and hides the theme's old three columns. Contact and social values are read from the Academi settings when the
//     script runs (re-run it after changing them). Core and theme files untouched.
// Link still waiting for its page: التطبيق (when the server is online)
// (set in LINKS below, then re-run).
//   php footer.php            -> save old values (first run only) + apply (safe to re-run)
//   php footer.php rollback   -> old logo back + block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT FOOTER START -->';
const B_END = '<!-- MISHKAT FOOTER END -->';
const ORIGLOGO_NAME = '03-vertical-band.png';
const NEWLOGO = 'C:/Moodle/branding/03-vertical-band-noband.png';
const DESC = 'نُضيء طريقك نحو المعرفة، بمقررات علمية متخصصة تُقدَّم بأسلوب واضح ومنهجية رصينة.';
// Page addresses relative to the site root ('faq.php'); pages not written yet: '#' for now.
const LINKS = [
    'about' => 'about.php', 'apps' => '#', 'faq' => 'faq.php', 'privacy' => 'privacy.php', 'terms' => 'terms.php',
];
$oldfile = __DIR__ . '/footer_old_values.json';
$fs = get_file_storage();
$ctx = context_system::instance();

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}
function put_logo(string $path, string $name): void {
    global $fs, $ctx;
    $fs->delete_area_files($ctx->id, 'theme_academi', 'footerlogo', 0);
    $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'theme_academi', 'filearea' => 'footerlogo',
        'itemid' => 0, 'filepath' => '/', 'filename' => $name], $path);
    set_config('footerlogo', '/' . $name, 'theme_academi');
}
function done(): void {
    theme_reset_all_caches();
    purge_all_caches();
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    put_logo(__DIR__ . '/' . $old['savedlogo'], $old['logoname']);
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    done();
    exit("Footer rolled back.\n");
}

if (!file_exists($oldfile)) {
    $files = $fs->get_area_files($ctx->id, 'theme_academi', 'footerlogo', 0, 'id', false);
    $f = reset($files);
    $f->copy_content_to(__DIR__ . '/old_footerlogo.png');
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'),
        'theme_academi/footerlogo' => get_config('theme_academi', 'footerlogo'), 'logoname' => $f->get_filename(),
        'savedlogo' => 'old_footerlogo.png', 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1. Logo without the gold band: cut the original just above the band (found by scanning up from the bottom).
if (!file_exists(NEWLOGO)) {
    $s = imagecreatefrompng(__DIR__ . '/old_footerlogo.png');
    $w = imagesx($s); $h = imagesy($s); $top = $h;
    for ($y = $h - 1; $y > $h * 0.6; $y--) {
        $gold = 0;
        for ($x = 0; $x < $w; $x += 20) {
            $c = imagecolorat($s, $x, $y); $a = ($c >> 24) & 127; $r = ($c >> 16) & 255; $g = ($c >> 8) & 255; $b = $c & 255;
            if ($a < 60 && $r > 130 && $g > 100 && $b < 90 && $r > $b + 60) { $gold++; }
        }
        if ($gold > ($w / 20) * 0.5) { $top = $y; } else if ($top < $h && $y < $top - 5) { break; }
    }
    if ($top === $h) { exit("Gold band not found - nothing changed.\n"); }
    $cut = $top - (int)($h * 0.015);
    $d = imagecreatetruecolor($w, $cut); imagealphablending($d, false); imagesavealpha($d, true);
    imagecopy($d, $s, 0, 0, 0, 0, $w, $cut);
    imagepng($d, NEWLOGO);
    echo "logo without band made ({$w}x{$cut})\n";
}
put_logo(NEWLOGO, basename(NEWLOGO));
echo "footer logo replaced\n";

// 2. Footer block. Values from the Academi settings.
$e = fn($v) => s($v);
$cfg = get_config('theme_academi');
$social = '';
$names = ['telegram' => 'تيليكرام', 'facebook' => 'فيسبوك', 'facebook-f' => 'فيسبوك', 'instagram' => 'إنستغرام',
    'youtube' => 'يوتيوب', 'twitter' => 'إكس', 'whatsapp' => 'واتساب', 'tiktok' => 'تيك توك', 'linkedin' => 'لينكدإن'];
for ($i = 1; $i <= (int)($cfg->numofsocialmedia ?? 0); $i++) {
    $url = $cfg->{"socialmedia{$i}_url"} ?? ''; $icon = $cfg->{"socialmedia{$i}_icon"} ?? '';
    if (empty($cfg->{"socialmedia{$i}_status"}) || $url === '' || $icon === '') { continue; }
    $social .= '<a href="' . $e($url) . '" target="_blank" rel="noopener" title="' . $e($names[$icon] ?? $icon) . '" aria-label="'
        . $e($names[$icon] ?? $icon) . '"><i class="fa fa-' . $e($icon) . '" aria-hidden="true"></i></a>';
}
$phone = (string)($cfg->phoneno ?? '');
$phoneshow = preg_match('/^\d{11}$/', $phone) ? substr($phone, 0, 4) . ' ' . substr($phone, 4, 3) . ' ' . substr($phone, 7) : $phone;
$addr = array_map('trim', explode('-', (string)($cfg->address ?? ''), 2));
$mail = (string)($cfg->emailid ?? '');
$home = $CFG->wwwroot;
$L = array_map(fn($v) => $v === '#' ? '#' : $home . '/' . $v, LINKS);

$html = B_START . "\n" . '<!-- MISHKAT-NOTE التذييل الجديد: الشعار والوصف والوسائط، وأعمدة المميزات والمنصّة وتواصل معنا وسياساتنا | 2026-12-09 | footer_2026-12-09 / footer.php -->' . "\n" . <<<HTML
<style>
#page-footer .footer-main{background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:20px 20px}
#page-footer.mishkat-ft-on .footer-main .container-fluid > .row{display:none}
html body footer#page-footer .mishkat-ft{display:grid;grid-template-columns:1.5fr 1.1fr 1fr 1.2fr 1fr;gap:28px;direction:rtl;text-align:right;padding:10px 0 6px}
html body footer#page-footer .mishkat-ft > div:not(:first-child){padding-top:34px}
html body footer#page-footer .mishkat-ft h4{color:#e6c76a !important;font-size:15px !important;font-weight:700;margin:0 0 16px}
html body footer#page-footer .mishkat-ft a{display:block;color:#e8eee3 !important;font-size:14px !important;text-decoration:none;margin-bottom:12px}
html body footer#page-footer .mishkat-ft a:hover,html body footer#page-footer .mishkat-ft a:focus-visible{color:#e6c76a !important;text-decoration:none}
html body footer#page-footer .mishkat-ft a.mishkat-ft-gold{color:#e6c76a !important}
html body footer#page-footer .mishkat-ft .mishkat-ft-logo{display:block;width:100px;height:auto}
html body footer#page-footer .mishkat-ft .mishkat-ft-desc{font-size:14px !important;line-height:1.9;color:#b9c7b0 !important;margin:10px 0 16px}
html body footer#page-footer .mishkat-ft .mishkat-ft-social{display:flex;gap:14px}
html body footer#page-footer .mishkat-ft .mishkat-ft-social a{width:38px;height:38px;border:1.5px solid #e6c76a;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0;color:#e6c76a !important;font-size:16px !important}
html body footer#page-footer .mishkat-ft .mishkat-ft-social a:hover{background:rgba(230,199,106,.12);color:#e6c76a !important}
html body footer#page-footer .mishkat-ft .mishkat-ft-social a i,html body footer#page-footer .mishkat-ft .mishkat-ft-social a i::before{color:#e6c76a !important}
html body footer#page-footer .mishkat-ft .mishkat-ft-ci{display:flex;align-items:flex-start;gap:10px;font-size:14px !important;color:#e8eee3 !important;margin-bottom:14px;line-height:1.5}
html body footer#page-footer .mishkat-ft .mishkat-ft-ci i{color:#e6c76a !important;width:18px;text-align:center;margin-top:3px;flex:none}
html body footer#page-footer .mishkat-ft .mishkat-ft-ci a{display:inline;margin:0}
html body footer#page-footer .mishkat-ft .mishkat-ft-ci small{color:#9fb096 !important;font-size:12px !important}
@media (max-width:991px){html body footer#page-footer .mishkat-ft{grid-template-columns:1fr 1fr}html body footer#page-footer .mishkat-ft > div:first-child{grid-column:1 / -1}html body footer#page-footer .mishkat-ft > div:not(:first-child){padding-top:0}}
@media (max-width:575px){html body footer#page-footer .mishkat-ft{grid-template-columns:1fr}}
</style>
<template id="mishkat-ft-tpl">
<div class="mishkat-ft">
  <div>
    <img class="mishkat-ft-logo" alt="مِشكاة الأسباط">
    <p class="mishkat-ft-desc">{$e(DESC)}</p>
    <div class="mishkat-ft-social">{$social}</div>
  </div>
  <div><h4>المميزات</h4><a href="{$home}/featured_courses.php">مجالات متجددة</a><a href="{$home}/teachers.php">نخبة تدريسية</a><a href="{$home}/certificates_catalog.php">شهادات موثّقة</a><a class="mishkat-ft-gold" href="{$home}/join_teacher.php">درّس معنا</a></div>
  <div><h4>المنصّة</h4><a href="{$L['about']}">عن المنصّة</a><a href="{$L['apps']}">التطبيق</a><a href="{$L['faq']}">الأسئلة الشائعة</a></div>
  <div><h4>تواصل معنا</h4>
    <div class="mishkat-ft-ci"><i class="fa fa-map-marker" aria-hidden="true"></i><span>{$e($addr[0])}<br><small>{$e($addr[1] ?? '')}</small></span></div>
    <div class="mishkat-ft-ci"><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:{$e($phone)}" dir="ltr">{$e($phoneshow)}</a></div>
    <div class="mishkat-ft-ci"><i class="fa fa-envelope-o" aria-hidden="true"></i><a href="mailto:{$e($mail)}">{$e($mail)}</a></div>
  </div>
  <div><h4>سياساتنا</h4><a href="{$L['privacy']}">سياسة الخصوصيّة</a><a href="{$L['terms']}">الشروط والأحكام</a></div>
</div>
</template>
<script>
(function () {
    var foot = document.getElementById("page-footer"), tpl = document.getElementById("mishkat-ft-tpl");
    if (!foot || !tpl || foot.querySelector(".mishkat-ft")) { return; }
    var box = foot.querySelector(".footer-main .container-fluid");
    if (!box) { return; }
    var node = tpl.content.firstElementChild.cloneNode(true);
    var oldlogo = foot.querySelector(".footer-logo img"), img = node.querySelector(".mishkat-ft-logo");
    if (oldlogo) { img.src = oldlogo.src; } else { img.remove(); }
    box.appendChild(node);
    foot.classList.add("mishkat-ft-on");
})();
</script>
HTML . "\n" . B_END;

set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $html . "\n");
done();
echo "Footer applied.\n";
