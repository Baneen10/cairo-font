<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    // See every rating comment with the student name (admins/managers). Teachers always see their own, anonymously.
    'local/mishkatrating:viewall' => [
        'riskbitmask' => RISK_PERSONAL,
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => ['manager' => CAP_ALLOW],
    ],
];
