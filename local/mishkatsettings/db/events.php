<?php
// 2026-12-12: new accounts get the switched-off notification types too (classes/notifications.php).
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\core\event\user_created',
        'callback' => '\local_mishkatsettings\notifications::user_created',
    ],
];
