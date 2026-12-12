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
    // 2026-12-12: members reach everything from «الملف الشخصي»; «لوحة التحكم» is hidden for them (site admins keep it).
    $settings->add(new admin_setting_configcheckbox(
        'local_mishkatsettings/hidedashboard',
        get_string('hidedashboard', 'local_mishkatsettings'),
        get_string('hidedashboard_desc', 'local_mishkatsettings'),
        1
    ));
    $ADMIN->add('localplugins', $settings);
}
