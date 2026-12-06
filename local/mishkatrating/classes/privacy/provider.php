<?php
namespace local_mishkatrating\privacy;

use core_privacy\local\metadata\collection;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy metadata: the plugin stores students' ratings and comments about teachers.
 */
class provider implements \core_privacy\local\metadata\provider {
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_mishkatrating', [
            'teacherid' => 'privacy:metadata:local_mishkatrating',
            'courseid' => 'privacy:metadata:local_mishkatrating',
            'userid' => 'privacy:metadata:local_mishkatrating',
            'rating' => 'privacy:metadata:local_mishkatrating',
            'commenttext' => 'privacy:metadata:local_mishkatrating',
            'timecreated' => 'privacy:metadata:local_mishkatrating',
            'timemodified' => 'privacy:metadata:local_mishkatrating',
        ], 'privacy:metadata:local_mishkatrating');
        return $collection;
    }
}
