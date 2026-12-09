<?php
// This file is part of the «مِشكاة الأسباط» customisations for Moodle.

/**
 * Student Dashboard cards for «مِشكاة الأسباط».
 *  - welcome: «مرحباً [first name]», how many tasks are due in the next 7 days (the same action events the
 *    Timeline block shows, so submitted / completed work is not counted) and a Support link.
 *  - certificates: the user's issued course certificates (mod_customcert) with a link to all of them.
 *
 * @package    block_mishkatwelcome
 * @copyright  2026 مِشكاة الأسباط
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Block class.
 */
class block_mishkatwelcome extends block_base {

    /** @var bool the Dashboard helper script is added once per page */
    protected static $jsadded = false;

    /**
     * Init.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_mishkatwelcome');
    }

    /**
     * Only on the Dashboard.
     *
     * @return array
     */
    public function applicable_formats() {
        return ['my' => true, 'all' => false];
    }

    /**
     * Two instances: one welcome card and one certificates card.
     *
     * @return bool
     */
    public function instance_allow_multiple() {
        return true;
    }

    /**
     * Which card this instance shows.
     *
     * @return string welcome|certificates
     */
    protected function section(): string {
        $section = $this->config->section ?? 'welcome';
        return $section === 'certificates' ? 'certificates' : 'welcome';
    }

    /**
     * Title per card (the welcome card has no title bar).
     */
    public function specialization() {
        $this->title = $this->section() === 'certificates'
            ? get_string('certificates', 'block_mishkatwelcome')
            : get_string('section_welcome', 'block_mishkatwelcome');
    }

    /**
     * The welcome card has no header.
     *
     * @return bool
     */
    public function hide_header() {
        return $this->section() === 'welcome';
    }

    /**
     * Extra CSS class for styling.
     *
     * @return array
     */
    public function html_attributes() {
        $attributes = parent::html_attributes();
        $attributes['class'] .= ' mishkat-card mishkat-card-' . $this->section();
        return $attributes;
    }

    /**
     * Content.
     *
     * @return stdClass
     */
    public function get_content() {
        global $USER;
        if ($this->content !== null) {
            return $this->content;
        }
        $this->content = (object)['text' => '', 'footer' => ''];
        if (!isloggedin() || isguestuser()) {
            return $this->content;
        }
        $this->add_dashboard_js();
        $this->content->text = $this->section() === 'certificates'
            ? $this->certificates_html((int)$USER->id)
            : $this->welcome_html();
        return $this->content;
    }

    /**
     * Welcome card.
     *
     * @return string
     */
    protected function welcome_html(): string {
        global $USER;
        $count = $this->due_count();
        if ($count === 0) {
            $due = get_string('due_none', 'block_mishkatwelcome') . ' ✓';
        } else if ($count === 1) {
            $due = get_string('due_one', 'block_mishkatwelcome');
        } else if ($count === 2) {
            $due = get_string('due_two', 'block_mishkatwelcome');
        } else if ($count <= 10) {
            $due = get_string('due_few', 'block_mishkatwelcome', $count);
        } else {
            $due = get_string('due_many', 'block_mishkatwelcome', $count);
        }
        $name = format_string($USER->firstname, true, ['context' => context_system::instance()]);
        $html = html_writer::tag('div', get_string('hello', 'block_mishkatwelcome', $name) . ' 👋', ['class' => 'mw-hello']);
        $html .= html_writer::tag('div', $due, ['class' => 'mw-due' . ($count ? '' : ' mw-due-none')]);
        $support = html_writer::link(new moodle_url('/user/contactsitesupport.php'),
            html_writer::tag('i', '', ['class' => 'fa fa-headset', 'aria-hidden' => 'true']) . ' '
            . get_string('support', 'block_mishkatwelcome'), ['class' => 'mw-support']);
        $html .= html_writer::tag('div', $support, ['class' => 'mw-links']);
        return $html;
    }

    /**
     * Tasks due in the next 7 days: the action events the Timeline block shows (already hides done work).
     *
     * @return int
     */
    protected function due_count(): int {
        try {
            $now = time();
            $events = \core_calendar\local\api::get_action_events_by_timesort($now, $now + 7 * DAYSECS, null, 50);
            return count($events);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Certificates card.
     *
     * @param int $userid
     * @return string
     */
    protected function certificates_html(int $userid): string {
        global $DB;
        $rows = [];
        if ($DB->get_manager()->table_exists('customcert_issues')) {
            $sql = "SELECT ci.id, ci.timecreated, c.name, c.course, cm.id AS cmid
                      FROM {customcert_issues} ci
                      JOIN {customcert} c ON c.id = ci.customcertid
                      JOIN {modules} m ON m.name = 'customcert'
                      JOIN {course_modules} cm ON cm.instance = c.id AND cm.module = m.id
                     WHERE ci.userid = :userid AND cm.deletioninprogress = 0
                  ORDER BY ci.timecreated DESC";
            $rows = $DB->get_records_sql($sql, ['userid' => $userid], 0, 5);
        }
        if (!$rows) {
            return html_writer::tag('div', get_string('certificates_none', 'block_mishkatwelcome'), ['class' => 'mw-empty']);
        }
        $items = '';
        foreach ($rows as $r) {
            $context = context_module::instance($r->cmid, IGNORE_MISSING);
            if (!$context) {
                continue;
            }
            $name = format_string($r->name, true, ['context' => $context]);
            $view = html_writer::link(new moodle_url('/mod/customcert/view.php', ['id' => $r->cmid, 'downloadown' => 1]),
                get_string('certificate_view', 'block_mishkatwelcome'), ['class' => 'mw-cert-view']);
            $items .= html_writer::tag('li', html_writer::span($name, 'mw-cert-name') . $view);
        }
        $html = html_writer::tag('ul', $items, ['class' => 'mw-certs']);
        $html .= html_writer::link(new moodle_url('/mod/customcert/my_certificates.php', ['userid' => $userid]),
            get_string('certificates_all', 'block_mishkatwelcome') . ' ←', ['class' => 'mw-all']);
        return $html;
    }

    /**
     * Dashboard only: short titles for the Timeline and Course overview cards («المطلوب منك», «مقرراتي»).
     */
    protected function add_dashboard_js(): void {
        if (self::$jsadded) {
            return;
        }
        self::$jsadded = true;
        $titles = json_encode([
            'block_timeline' => get_string('duetitle', 'block_mishkatwelcome'),
            'block_myoverview' => get_string('coursestitle', 'block_mishkatwelcome'),
        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        $this->page->requires->js_init_code("(function () {
            if (document.body.id !== 'page-my-index') { return; }
            var t = $titles;
            Object.keys(t).forEach(function (cls) {
                var h = document.querySelector('#page-my-index .' + cls + ' .card-title');
                if (h) { h.textContent = t[cls]; }
            });
        })();", true);
    }
}
