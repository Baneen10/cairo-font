<?php
namespace local_testimonials\form;

use local_testimonials\api;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

/**
 * «شاركنا رأيك» form. customdata['courses'] = courseid => name.
 */
class submit_form extends \moodleform {
    protected function definition() {
        $mform = $this->_form;
        $p = 'local_testimonials';

        $mform->addElement('select', 'courseid', get_string('course', $p), $this->_customdata['courses']);
        $mform->addRule('courseid', null, 'required', null, 'client');
        $mform->addElement('static', 'coursehint', '', get_string('courseonlyenrolled', $p));

        $stars = [];
        for ($i = 5; $i >= 1; $i--) {
            $stars[$i] = str_repeat('★', $i) . str_repeat('☆', 5 - $i);
        }
        $mform->addElement('select', 'rating', get_string('rating', $p), $stars, ['class' => 'mtst-ratingselect']);
        $mform->setDefault('rating', 5);

        $mform->addElement('textarea', 'message', get_string('message', $p), [
            'rows' => 5, 'cols' => 60, 'maxlength' => api::MAXLEN,
            'placeholder' => get_string('messageplaceholder', $p),
        ]);
        $mform->setType('message', PARAM_TEXT);
        $mform->addRule('message', null, 'required', null, 'client');
        $mform->addElement('static', 'messagehint', '',
            get_string('messagehelp', $p, (object) ['min' => api::MINLEN, 'max' => api::MAXLEN]));

        $mform->addElement('html', '<div class="mtst-note">' . s(get_string('reviewnote', $p)) . '</div>');
        $this->add_action_buttons(true, get_string('send', $p));
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $len = \core_text::strlen(trim($data['message'] ?? ''));
        if ($len < api::MINLEN) {
            $errors['message'] = get_string('messagetooshort', 'local_testimonials', api::MINLEN);
        } else if ($len > api::MAXLEN) {
            $errors['message'] = get_string('messagetoolong', 'local_testimonials', api::MAXLEN);
        }
        if (!array_key_exists($data['courseid'] ?? 0, $this->_customdata['courses'])) {
            $errors['courseid'] = get_string('required');
        }
        $rating = (int) ($data['rating'] ?? 0);
        if ($rating < 1 || $rating > 5) {
            $errors['rating'] = get_string('required');
        }
        return $errors;
    }
}
