<?php
namespace local_testimonials\privacy;

use core_privacy\local\metadata\collection;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy metadata: the plugin stores testimonials written by students.
 */
class provider implements \core_privacy\local\metadata\provider {
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_testimonials', [
            'userid' => 'privacy:metadata:local_testimonials:userid',
            'courseid' => 'privacy:metadata:local_testimonials:courseid',
            'rating' => 'privacy:metadata:local_testimonials:rating',
            'message' => 'privacy:metadata:local_testimonials:message',
            'status' => 'privacy:metadata:local_testimonials:status',
            'timecreated' => 'privacy:metadata:local_testimonials:timecreated',
        ], 'privacy:metadata:local_testimonials');
        return $collection;
    }
}
