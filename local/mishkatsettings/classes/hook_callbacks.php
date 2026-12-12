<?php
namespace local_mishkatsettings;

use core\hook\output\before_standard_head_html_generation;

defined('MOODLE_INTERNAL') || die();

/**
 * 1. Puts data-mtheme="dark" on <html> as early as possible (inside <head>), so a dark page never flashes white.
 *    Site administration pages stay light.
 * 2. (2026-12-12) For everyone except site admins: «لوحة التحكم» disappears from the top menu / phone menu, and the
 *    Dashboard page is called «الملف الشخصي» (the profile now lives there). Site admins see everything as before.
 */
class hook_callbacks {
    /**
     * 2026-12-12: «user/profile.php?id=» and «user/view.php?id=» of a lecturer (role «مُحاضِر») open
     * local/mishkatsettings/lecturer.php instead, for everyone except site admins (they keep Moodle's page).
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $SCRIPT, $DB;
        if (during_initial_install() || is_siteadmin()) {
            return;
        }
        if ($SCRIPT !== '/user/profile.php' && $SCRIPT !== '/user/view.php') {
            return;
        }
        $id = optional_param('id', 0, PARAM_INT);
        if (!$id) {
            return;
        }
        $islecturer = $DB->record_exists_sql("SELECT 1
                                                FROM {role_assignments} ra
                                                JOIN {role} r ON r.id = ra.roleid AND r.shortname = 'lecturer'
                                                JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = :lvl
                                               WHERE ra.userid = :u AND ctx.instanceid <> :site",
            ['lvl' => CONTEXT_COURSE, 'u' => $id, 'site' => SITEID]);
        if ($islecturer) {
            redirect(new \moodle_url('/local/mishkatsettings/lecturer.php', ['id' => $id]));
        }
    }

    public static function before_standard_head_html_generation(before_standard_head_html_generation $hook): void {
        if (during_initial_install()) {
            return;
        }
        if (!is_siteadmin()) {
            // 2026-12-12: no «?» footer button (support / profile / log out, all available elsewhere) for anyone
            // but the site admin: visitors, guests, members and lecturers.
            // On phones the same content (support, «تم دخولك بصفة», «التبديل إلى القالب القياسي», «مشغل بواسطة») shows inline.
            $hook->add_html('<style>[data-region="footer-container-popover"],#page-footer .footer-content-popover'
                . '{display:none !important;}</style>');
        }
        if (!isloggedin() || isguestuser()) {
            return;
        }
        self::dark_mode($hook);
        self::profile_dashboard($hook);
        if (!is_siteadmin()) {
            // 2026-12-12: no «مراسلة» (message yourself) button next to the «الإعدادات» heading.
            // 2026-12-12: no «الوصف» (HTML description editor) on «تعديل الملف الشخصي».
            $hook->add_html('<style>#page-local-mishkatsettings-index .header-button-group,'
                . '#page-user-edit #fitem_id_description_editor,'
                // Also MoodleNet profile, picture description and the «الأسماء الإضافية» / «الاهتمامات» / «اختياري» sections.
                . '#page-user-edit #fitem_id_moodlenetprofile,#page-user-edit #fitem_id_imagealt,'
                . '#page-user-edit #id_moodle_additional_names,#page-user-edit #id_moodle_interests,'
                // «اختياري» stays only for «الهاتف» (her choice).
                . '#page-user-edit #fitem_id_idnumber,#page-user-edit #fitem_id_institution,'
                . '#page-user-edit #fitem_id_department,#page-user-edit #fitem_id_phone2,#page-user-edit #fitem_id_address'
                . '{display:none !important;}</style>');
        }
        if (!is_siteadmin()) {
            // 2026-12-12: «المنطقة الزمنية» lists the same countries as «إختر البلد», by country name, in the same order.
            // Iraq = the site time zone (99, Asia/Baghdad). A value outside the list (set earlier) is kept as is.
            $zones = ['IQ' => '99', 'KW' => 'Asia/Kuwait', 'SA' => 'Asia/Riyadh', 'JO' => 'Asia/Amman',
                'SY' => 'Asia/Damascus', 'TR' => 'Europe/Istanbul', 'IR' => 'Asia/Tehran', 'AE' => 'Asia/Dubai',
                'BH' => 'Asia/Bahrain', 'DZ' => 'Africa/Algiers', 'DJ' => 'Africa/Djibouti', 'SD' => 'Africa/Khartoum',
                'SO' => 'Africa/Mogadishu', 'OM' => 'Asia/Muscat', 'PS' => 'Asia/Gaza', 'QA' => 'Asia/Qatar',
                'KM' => 'Indian/Comoro', 'LB' => 'Asia/Beirut', 'LY' => 'Africa/Tripoli', 'EG' => 'Africa/Cairo',
                'MA' => 'Africa/Casablanca', 'MR' => 'Africa/Nouakchott', 'TN' => 'Africa/Tunis', 'YE' => 'Asia/Aden'];
            $hook->add_html('<script>document.addEventListener("DOMContentLoaded",function(){'
                . 'if(document.body.id!=="page-user-edit"){return;}'
                . 'var t=document.getElementById("id_timezone"),c=document.getElementById("id_country");if(!t||!c){return;}'
                . 'var z=' . json_encode($zones) . ',cur=t.value,keep=[];'
                . 'Array.prototype.forEach.call(c.options,function(o){var v=z[o.value],x=v&&t.querySelector(\'option[value="\'+v+\'"]\');'
                . 'if(x){x.text=o.text;keep.push(x);}});'
                . 'var own=t.querySelector(\'option[value="\'+cur+\'"]\');if(own&&keep.indexOf(own)<0){keep.push(own);}'
                . 't.innerHTML="";keep.forEach(function(o){t.appendChild(o);});t.value=cur;});</script>');
        }
        if (get_config('local_mishkatsettings', 'hidenotifications') && !is_siteadmin()) {
            $hook->add_html('<style>' . notifications::css() . '</style>');
        }
    }

    /** Dark mode script. */
    protected static function dark_mode(before_standard_head_html_generation $hook): void {
        global $PAGE;
        if (!get_config('local_mishkatsettings', 'enabled') || $PAGE->pagelayout === 'admin') {
            return;
        }
        $mode = get_user_preferences(mode::PREF, mode::LIGHT);
        if ($mode === mode::DARK) {
            $js = 'document.documentElement.setAttribute("data-mtheme","dark");';
        } else if ($mode === mode::AUTO) {
            $js = 'if(window.matchMedia&&matchMedia("(prefers-color-scheme: dark)").matches)'
                . '{document.documentElement.setAttribute("data-mtheme","dark");}';
        } else {
            return;
        }
        $hook->add_html('<script>' . $js . '</script>');
    }

    /** Hide «لوحة التحكم» links and rename the Dashboard to «الملف الشخصي» (not for site admins). */
    protected static function profile_dashboard(before_standard_head_html_generation $hook): void {
        if (!get_config('local_mishkatsettings', 'hidedashboard') || is_siteadmin()) {
            return;
        }
        $a = 'a[href$="/my/"], a[href$="/my/index.php"]';
        $css = '.moremenu li.nav-item:has(> ' . str_replace(', ', '), .moremenu li.nav-item:has(> ', $a) . '),'
            . '.moremenu .dropdown-menu li:has(> ' . str_replace(', ', '), .moremenu .dropdown-menu li:has(> ', $a) . '),'
            . '.drawercontent .list-group > ' . str_replace(', ', ', .drawercontent .list-group > ', $a)
            . '{display:none !important;}'
            // Picture menu: التقديرات، الملفات الخاصة، التفضيلات now live in «الملف الشخصي» (quick links).
            . '.usermenu .dropdown-item[href$="/grade/report/overview/index.php"],'
            . '.usermenu .dropdown-item[href$="/grade/report/mygrades.php"],'
            . '.usermenu .dropdown-item[href$="/user/files.php"],'
            // 2026-12-12: «الإعدادات» too (her request); the button on «الملف الشخصي» stays.
            . '.usermenu .dropdown-item[href$="/local/mishkatsettings/index.php"],'
            . '.usermenu .dropdown-item[href$="/user/preferences.php"],'
            . '.usermenu .dropdown-divider:has(+ .dropdown-item[href$="/user/preferences.php"])'
            . '{display:none !important;}';
        $old = json_encode(get_string('myhome'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        $new = json_encode(get_string('profile'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        // html.mishkat-member: members' profile page uses the two-column layout (block_mishkatwelcome styles.css).
        $js = '(function(){document.documentElement.classList.add("mishkat-member");var o=' . $old . ',n=' . $new . ';'
            . 'if(document.title.indexOf(o)===0){document.title=n+document.title.slice(o.length);}'
            . 'document.addEventListener("DOMContentLoaded",function(){'
            . 'if(document.body.id!=="page-my-index"){return;}'
            . 'document.querySelectorAll("#page-header h1, .page-header-headings h1").forEach(function(h){'
            . 'if(h.textContent.trim()===o){h.textContent=n;}});});})();';
        $hook->add_html('<style>' . $css . '</style><script>' . $js . '</script>');
    }
}
