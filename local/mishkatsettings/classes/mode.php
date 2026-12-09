<?php
namespace local_mishkatsettings;

defined('MOODLE_INTERNAL') || die();

/**
 * Light / dark / follow-the-device setting, kept as a user preference.
 */
class mode {
    /** User preference name. */
    const PREF = 'local_mishkatsettings_mode';
    /** Light (the default). */
    const LIGHT = 'light';
    /** Dark. */
    const DARK = 'dark';
    /** Follow the device setting. */
    const AUTO = 'auto';
    /** All allowed values. */
    const ALL = [self::LIGHT, self::DARK, self::AUTO];
}
