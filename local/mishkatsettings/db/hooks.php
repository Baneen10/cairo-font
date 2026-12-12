<?php
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core\hook\output\before_standard_head_html_generation::class,
        'callback' => [\local_mishkatsettings\hook_callbacks::class, 'before_standard_head_html_generation'],
    ],
    [
        // 2026-12-12: Moodle's profile of a lecturer opens the lecturer page (lecturer.php) for everyone but the admin.
        'hook' => \core\hook\output\before_http_headers::class,
        'callback' => [\local_mishkatsettings\hook_callbacks::class, 'before_http_headers'],
    ],
    [
        // 2026-12-12: «إحصائيات المنصة» band on the front page (classes/stats.php).
        'hook' => \core\hook\output\before_footer_html_generation::class,
        'callback' => [\local_mishkatsettings\stats::class, 'before_footer_html_generation'],
    ],
];
