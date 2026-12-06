<?php
// Footer alignment (all pages) - Custom CSS block only; footer texts and theme files untouched.
//   php footer.php            -> add/replace the CSS block
//   php footer.php rollback   -> remove the CSS block
// 1. the three columns centred  2. logo smaller (max 90px high) so its text rises
// 3. columns start on the same top line  4. gold underline under "اتصل بنا" / "تابعنا"
// 5. phones: columns stacked, centred
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const CSS_START = '/* ===== MISHKAT FOOTER - START ===== */';
const CSS_END = '/* ===== MISHKAT FOOTER - END ===== */';

function strip_block(string $css): string {
    return preg_replace('/\n*' . preg_quote(CSS_START, '/') . '.*?' . preg_quote(CSS_END, '/') . '\n?/s', '', $css);
}
$css = strip_block((string)get_config('theme_academi', 'customcss'));

if (($argv[1] ?? '') !== 'rollback') {
    $block = CSS_START . '
#footer .row > [class*="col-"] { text-align: center !important; align-self: flex-start; }
#footer .infoarea, #footer .contact-info, #footer .social-media { margin-top: 0 !important; padding-top: 0 !important; }
/* logo column */
/* same specificity as the theme rules (max-width 200px box, img max-height 150px) + !important */
#footer .footer-main .infoarea .footer-logo { text-align: center; margin: 0 auto 14px !important; }
#footer .footer-main .infoarea .footer-logo a img { width: auto !important; height: auto !important; max-height: 130px !important; max-width: 100%; margin: 0 auto; }
#footer .infoarea p { max-width: 380px; margin-inline: auto; line-height: 1.9; }
/* headings: centred + short gold line like the page headings */
#footer .contact-info h2, #footer .social-media h2 { text-align: center !important; margin-bottom: 18px; }
#footer .contact-info h2::after, #footer .social-media h2::after {
    content: ""; display: block; width: 48px; height: 3px; border-radius: 3px;
    background: #c39237; margin: 10px auto 0;
}
#footer .contact-info p { text-align: center !important; margin-bottom: 8px; }
/* social icons centred */
#footer .social-media ul { display: flex !important; justify-content: center; flex-wrap: wrap; gap: 14px; padding: 0 !important; margin: 0 !important; }
#footer .social-media ul li { float: none !important; margin: 0 !important; }
/* (21:40) desktop/tablet: logo area and heading area get the SAME fixed height,
   so the description, the contact lines and the social icons all start on one line */
@media (min-width: 768px) {
    #footer .footer-main .infoarea .footer-logo {
        height: 136px; margin: 0 auto 16px !important; overflow: hidden;
        display: flex; align-items: flex-start; justify-content: center;
    }
    #footer .contact-info h2, #footer .social-media h2 {
        height: 136px; margin: 0 0 16px !important; padding: 0 !important; box-sizing: border-box;
        /* heading + gold line sit in the vertical middle of the area = level with the middle of the logo */
        display: flex; flex-direction: column; justify-content: center; align-items: center;
    }
    #footer .infoarea p, #footer .contact-info p:first-of-type, #footer .social-media ul { margin-top: 0 !important; }
}
/* phones: one column under the other */
@media (max-width: 767.98px) {
    #footer .row > [class*="col-"] { margin-bottom: 28px; }
}
' . CSS_END;
    $css = rtrim($css) . "\n\n" . $block . "\n";
}
set_config('customcss', $css, 'theme_academi');
theme_reset_all_caches();
echo (($argv[1] ?? '') === 'rollback') ? "Footer CSS removed.\n" : "Footer CSS added.\n";
