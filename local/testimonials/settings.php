<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig || has_capability('local/testimonials:manage', context_system::instance())) {
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_testimonials_manage',
        get_string('managetitle', 'local_testimonials'),
        new moodle_url('/local/testimonials/manage.php'),
        'local/testimonials:manage'
    ));
}

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_testimonials', get_string('pluginname', 'local_testimonials'));
    $settings->add(new admin_setting_configcheckbox(
        'local_testimonials/enabled',
        get_string('enabled', 'local_testimonials'),
        get_string('enabled_desc', 'local_testimonials'),
        1
    ));
    $ADMIN->add('localplugins', $settings);
}
