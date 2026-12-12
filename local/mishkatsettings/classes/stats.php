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
                . '<div class="mst-num" data-n="' . (int)$n . '">' . number_format($n) . '</div></div>';
        }
        // Transparent, in the page's own colours (her request): green line icons in light circles, gold numbers.
        $css = '#page-site-index #region-main > div:has(> #marketingspot) > #mishkat-stats{order:1}.mst{position:relative;padding:40px 18px;margin:10px 0 24px;background:transparent}'
            . '.mst-grid{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:20px;text-align:center}'
            . '.mst-item+.mst-item{border-inline-start:1px solid #e3e9dd}'
            . '.mst-ico{width:84px;height:84px;margin:0 auto 12px;border-radius:50%;border:1px dashed #b5d99c;background:#f1f6ec;display:grid;place-items:center}'
            . '.mst-ico svg{width:32px;height:32px;stroke:#0f5132;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}'
            . '.mst-num{font-size:3rem;font-weight:800;color:#c39237;line-height:1}'
            . '.mst-label{font-weight:700;font-size:1.05rem;color:#0f5132;margin-bottom:10px}'
            . 'html[data-mtheme="dark"] .mst-ico{background:#16201a;border-color:#3a5040}'
            . 'html[data-mtheme="dark"] .mst-ico svg{stroke:#a8d08d}'
            . 'html[data-mtheme="dark"] .mst-label{color:#d9e2d3}'
            . 'html[data-mtheme="dark"] .mst-num{color:#e6c76a}'
            . 'html[data-mtheme="dark"] .mst-item+.mst-item{border-color:#2a3a2f}'
            . '@media (max-width:760px){.mst-grid{grid-template-columns:repeat(2,1fr);gap:30px 10px}.mst-item+.mst-item{border:0}'
            . '.mst-num{font-size:2.3rem}}';
        $js = '(function(){var s=document.getElementById("mishkat-stats");if(!s){return;}'
            . 'var a=document.getElementById("marketingspot")||document.getElementById("promoted-courses");'
            . 'if(a&&a.parentNode){a.parentNode.insertBefore(s,a.nextSibling);}s.hidden=false;'
            // Count up from 0 when the band comes into view (once); the real number is already in the HTML.
            . 'var ns=s.querySelectorAll(".mst-num[data-n]");'
            . 'if(!("IntersectionObserver" in window)||(window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches)){return;}'
            . 'ns.forEach(function(e){e.textContent="0";});'
            . 'function run(e){var n=+e.getAttribute("data-n"),d=1800,t0=null;'
            . 'function f(t){if(t0===null){t0=t;}var p=Math.min(1,(t-t0)/d),v=Math.round(n*(1-Math.pow(1-p,3)));'
            . 'e.textContent=v.toLocaleString("en-US");if(p<1){requestAnimationFrame(f);}}requestAnimationFrame(f);}'
            . 'var o=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){o.disconnect();ns.forEach(run);}});},{threshold:0.4});'
            . 'o.observe(s);})();';
        return '<style>' . $css . '</style><section id="mishkat-stats" class="mst" dir="rtl" hidden aria-label="'
            . s(get_string('stat_title', $p)) . '"><div class="mst-grid">' . $items . '</div></section><script>' . $js . '</script>';
    }
}
