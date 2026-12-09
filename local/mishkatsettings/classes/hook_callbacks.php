<?php
namespace local_mishkatsettings;

use core\hook\output\before_standard_head_html_generation;

defined('MOODLE_INTERNAL') || die();

/**
 * Puts data-mtheme="dark" on <html> as early as possible (inside <head>), so a dark page never flashes white.
 * Site administration pages stay light.
 */
class hook_callbacks {
    public static function before_standard_head_html_generation(before_standard_head_html_generation $hook): void {
        global $PAGE;
        if (during_initial_install() || !get_config('local_mishkatsettings', 'enabled')
                || !isloggedin() || isguestuser() || $PAGE->pagelayout === 'admin') {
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
}
