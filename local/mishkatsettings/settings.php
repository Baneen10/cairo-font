<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_mishkatsettings', get_string('pluginname', 'local_mishkatsettings'));
    $settings->add(new admin_setting_configcheckbox(
        'local_mishkatsettings/enabled',
        get_string('enabled', 'local_mishkatsettings'),
        get_string('enabled_desc', 'local_mishkatsettings'),
        1
    ));
    $ADMIN->add('localplugins', $settings);
}
