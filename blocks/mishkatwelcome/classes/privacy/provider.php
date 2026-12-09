<?php
// This file is part of the «مِشكاة الأسباط» customisations for Moodle.

namespace block_mishkatwelcome\privacy;

/**
 * Privacy provider: the block stores no personal data.
 *
 * @package    block_mishkatwelcome
 * @copyright  2026 مِشكاة الأسباط
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\null_provider {
    /**
     * Reason string.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
