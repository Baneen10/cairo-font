<?php
namespace local_mishkatsettings;

defined('MOODLE_INTERNAL') || die();

/**
 * 2026-12-12: «إحصائيات المنصة» band on the front page (as in previews/stats_preview.html), live numbers:
 * visible courses, members (not admins, not lecturers), lecturers (role «مُحاضِر»), issued certificates.
 * Shown to everyone (visitors included) while local_mishkatsettings/showstats is ticked.
 */
class stats {

    /** Hook: add the band to the front page, for everyone. */
    public static function before_footer_html_generation(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE;
        if (during_initial_install() || $PAGE->pagetype !== 'site-index' || !get_config('local_mishkatsettings', 'showstats')) {
            return;
        }
        $hook->add_html(self::render());
    }

    /** Live numbers. */
    public static function numbers(): array {
        global $DB, $CFG;
        $lecturers = $DB->get_fieldset_sql("SELECT DISTINCT ra.userid
                                              FROM {role_assignments} ra
                                              JOIN {role} r ON r.id = ra.roleid AND r.shortname = 'lecturer'
                                              JOIN {user} u ON u.id = ra.userid AND u.deleted = 0 AND u.suspended = 0");
        $exclude = array_unique(array_merge(array_map('intval', explode(',', $CFG->siteadmins)), array_map('intval', $lecturers),
            [(int)$CFG->siteguest]));
        [$notin, $params] = $DB->get_in_or_equal($exclude ?: [0], SQL_PARAMS_NAMED, 'x', false);
        $members = $DB->count_records_select('user', "deleted = 0 AND suspended = 0 AND confirmed = 1 AND id $notin", $params);
        $certs = $DB->get_manager()->table_exists('customcert_issues') ? $DB->count_records('customcert_issues') : 0;
        return [
            'courses' => $DB->count_records_select('course', 'id <> :site AND visible = 1', ['site' => SITEID]),
            'members' => $members,
            'lecturers' => count($lecturers),
            'certificates' => $certs,
        ];
    }

    /** The band (hidden until the script moves it after «هويتنا الأكاديمية»). */
    public static function render(): string {
        $p = 'local_mishkatsettings';
        $icons = [
            'courses' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>',
            'members' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.6"/>'
                . '<path d="M15.5 14.2c2.9.3 5.5 2.6 5.5 5.8"/>',
            'lecturers' => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M8 20h8M12 16v4"/><path d="M7 9l3 2-3 2"/>',
            'certificates' => '<circle cx="12" cy="9" r="5"/><path d="M8.5 13l-1.5 8 5-3 5 3-1.5-8"/>',
        ];
        $items = '';
        foreach (self::numbers() as $key => $n) {
            $items .= '<div class="mst-item"><div class="mst-ico"><svg viewBox="0 0 24 24" aria-hidden="true">' . $icons[$key]
                . '</svg></div><div class="mst-label">' . s(get_string('stat_' . $key, $p)) . '</div>'
                . '<div class="mst-num">' . number_format($n) . '</div></div>';
        }
        $css = '.mst{order:1;position:relative;padding:46px 18px;color:#fff;margin:24px 0;border-radius:16px;overflow:hidden;'
            . 'background:linear-gradient(rgba(16,60,45,.88),rgba(16,60,45,.88)),radial-gradient(circle at 20% 30%,#4f7a62 0,transparent 40%),'
            . 'radial-gradient(circle at 80% 70%,#2f5a45 0,transparent 45%),#1e4a39}'
            . '.mst-grid{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:20px;text-align:center}'
            . '.mst-ico{width:92px;height:92px;margin:0 auto 14px;border-radius:50%;border:1px dashed rgba(255,255,255,.45);display:grid;place-items:center}'
            . '.mst-ico svg{width:34px;height:34px;stroke:#e6c76a;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}'
            . '.mst-label{font-weight:700;font-size:1.05rem;margin-bottom:18px;color:#fff}'
            . '.mst-num{font-size:3.4rem;font-weight:800;color:#e6c76a;line-height:1}'
            . '@media (max-width:760px){.mst-grid{grid-template-columns:repeat(2,1fr);gap:30px 10px}.mst-num{font-size:2.4rem}}';
        $js = '(function(){var s=document.getElementById("mishkat-stats");if(!s){return;}'
            . 'var a=document.getElementById("marketingspot")||document.getElementById("promoted-courses");'
            . 'if(a&&a.parentNode){a.parentNode.insertBefore(s,a.nextSibling);}s.hidden=false;})();';
        return '<style>' . $css . '</style><section id="mishkat-stats" class="mst" dir="rtl" hidden aria-label="'
            . s(get_string('stat_title', $p)) . '"><div class="mst-grid">' . $items . '</div></section><script>' . $js . '</script>';
    }
}
