<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    // Write a testimonial about a course the user is enrolled in.
    'local/testimonials:submit' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => ['user' => CAP_ALLOW],
    ],
    // Review testimonials: publish, reject, hide, pin.
    'local/testimonials:manage' => [
        'riskbitmask' => RISK_PERSONAL,
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => ['manager' => CAP_ALLOW],
    ],
];
