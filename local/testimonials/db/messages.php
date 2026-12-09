<?php
defined('MOODLE_INTERNAL') || die();

$messageproviders = [
    // A student sent a new testimonial: tell the reviewers (bell notification; email only when they switch it on).
    'newtestimonial' => [
        'capability' => 'local/testimonials:manage',
        'defaults' => [
            'popup' => MESSAGE_PERMITTED + MESSAGE_DEFAULT_ENABLED,
            'email' => MESSAGE_PERMITTED,
        ],
    ],
];
