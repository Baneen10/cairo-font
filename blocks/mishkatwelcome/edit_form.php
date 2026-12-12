<?php
// This file is part of the «مِشكاة الأسباط» customisations for Moodle.

/**
 * Block settings: which card this block shows (welcome or certificates).
 *
 * @package    block_mishkatwelcome
 * @copyright  2026 مِشكاة الأسباط
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Edit form for block_mishkatwelcome.
 */
class block_mishkatwelcome_edit_form extends block_edit_form {
    /**
     * Card choice.
     *
     * @param MoodleQuickForm $mform
     */
    protected function specific_definition($mform) {
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));
        $mform->addElement('select', 'config_section', get_string('section', 'block_mishkatwelcome'), [
            'welcome' => get_string('section_welcome', 'block_mishkatwelcome'),
            'links' => get_string('linkstitle', 'block_mishkatwelcome'),
            'certificates' => get_string('section_certificates', 'block_mishkatwelcome'),
            'account' => get_string('accounttitle', 'block_mishkatwelcome'),
        ]);
        $mform->setDefault('config_section', 'welcome');
    }
}
