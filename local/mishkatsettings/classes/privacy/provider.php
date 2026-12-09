<?php
namespace local_mishkatsettings\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\writer;
use local_mishkatsettings\mode;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy: the plugin keeps one user preference (light / dark / device). Language is the core user field.
 */
class provider implements \core_privacy\local\metadata\provider, \core_privacy\local\request\user_preference_provider {
    public static function get_metadata(collection $collection): collection {
        $collection->add_user_preference(mode::PREF, 'privacy:metadata:preference:mode');
        return $collection;
    }

    public static function export_user_preferences(int $userid) {
        $value = get_user_preferences(mode::PREF, null, $userid);
        if ($value !== null) {
            writer::export_user_preference('local_mishkatsettings', mode::PREF, $value,
                get_string('privacy:metadata:preference:mode', 'local_mishkatsettings'));
        }
    }
}
