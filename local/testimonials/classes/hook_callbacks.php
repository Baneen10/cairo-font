<?php
namespace local_testimonials;

use core\hook\output\before_footer_html_generation;

defined('MOODLE_INTERNAL') || die();

/**
 * Hook callbacks: add the «آراء طلابنا» section to the front page only.
 */
class hook_callbacks {
    public static function before_footer_html_generation(before_footer_html_generation $hook): void {
        global $PAGE;
        if (during_initial_install() || $PAGE->pagetype !== 'site-index' || !api::enabled()) {
            return;
        }
        $hook->add_html(api::render_section());
    }
}
