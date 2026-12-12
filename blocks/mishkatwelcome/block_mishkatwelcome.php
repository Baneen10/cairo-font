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
     * @return string welcome|links|certificates|account
     */
    protected function section(): string {
        $section = $this->config->section ?? 'welcome';
        return in_array($section, self::SECTIONS, true) ? $section : 'welcome';
    }

    /** @var string[] the cards this block can show (2026-12-12: links and account came from the profile page) */
    const SECTIONS = ['welcome', 'links', 'certificates', 'account'];

    /**
     * Title per card (the welcome card has no title bar).
     */
    public function specialization() {
        $titles = ['welcome' => 'section_welcome', 'links' => 'linkstitle', 'certificates' => 'certificates',
            'account' => 'accounttitle'];
        $this->title = get_string($titles[$this->section()], 'block_mishkatwelcome');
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
        // Site admins keep the Dashboard they had before 2026-12-12: no «روابط سريعة» / «حسابي» cards (an empty block
        // is not shown) and the short welcome card.
        $admin = is_siteadmin();
        if ($admin && in_array($this->section(), ['links', 'account'], true)) {
            return $this->content;
        }
        switch ($this->section()) {
            case 'certificates':
                $this->content->text = $this->certificates_html((int)$USER->id);
                break;
            case 'links':
                $this->content->text = $this->links_html();
                break;
            case 'account':
                $this->content->text = $this->account_html();
                break;
            default:
                $this->content->text = $admin ? $this->welcome_short_html() : $this->welcome_html();
        }
        return $this->content;
    }

    /**
     * The welcome card as it was before 2026-12-12 (used for site admins): hello, tasks this week, «الدعم».
     *
     * @return string
     */
    protected function welcome_short_html(): string {
        global $USER;
        $p = 'block_mishkatwelcome';
        $name = format_string($USER->firstname, true, ['context' => context_system::instance()]);
        $html = html_writer::tag('div', get_string('hello', $p, $name) . ' 👋', ['class' => 'mw-hello']);
        $html .= html_writer::tag('div', $this->due_text(), ['class' => 'mw-due']);
        $html .= html_writer::tag('div', $this->btn(new moodle_url('/user/contactsitesupport.php'), 'fa-headset',
            get_string('support', $p), 'mw-support'), ['class' => 'mw-links']);
        return html_writer::div($html, 'mw-short');
    }

    /**
     * «لا توجد مهام…» / «لديك … مهام…» for the next 7 days.
     *
     * @return string
     */
    protected function due_text(): string {
        $count = $this->due_count();
        if ($count === 0) {
            return get_string('due_none', 'block_mishkatwelcome') . ' ✓';
        } else if ($count === 1) {
            return get_string('due_one', 'block_mishkatwelcome');
        } else if ($count === 2) {
            return get_string('due_two', 'block_mishkatwelcome');
        } else if ($count <= 10) {
            return get_string('due_few', 'block_mishkatwelcome', $count);
        }
        return get_string('due_many', 'block_mishkatwelcome', $count);
    }

    /**
     * Small icon + text button.
     */
    protected function btn(moodle_url $url, string $icon, string $text, string $class): string {
        return html_writer::link($url, html_writer::tag('i', '', ['class' => 'fa ' . $icon, 'aria-hidden' => 'true'])
            . ' ' . html_writer::span($text), ['class' => $class]);
    }

    /**
     * «روابط سريعة»: the useful links of the profile page, one tap each.
     *
     * @return string
     */
    protected function links_html(): string {
        global $USER, $CFG;
        $p = 'block_mishkatwelcome';
        $uid = (int)$USER->id;
        $sys = context_system::instance();
        $links = [];
        if (core_component::get_component_directory('mod_customcert')) {
            $links[] = [new moodle_url('/mod/customcert/my_certificates.php', ['userid' => $uid]), 'fa-certificate',
                get_string('link_certificates', $p)];
        }
        $links[] = [new moodle_url('/grade/report/overview/index.php'), 'fa-chart-column', get_string('link_grades', $p)];
        // 2026-12-12: moved here from the picture menu (hidden there for members).
        if (has_capability('moodle/user:manageownfiles', context_user::instance($uid))) {
            $links[] = [new moodle_url('/user/files.php'), 'fa-folder-open', get_string('link_files', $p)];
        }
        $links[] = [new moodle_url('/user/preferences.php'), 'fa-sliders', get_string('link_preferences', $p)];
        $links[] = [new moodle_url('/mod/forum/user.php', ['id' => $uid]), 'fa-comments', get_string('link_posts', $p)];
        $links[] = [new moodle_url('/mod/forum/user.php', ['id' => $uid, 'mode' => 'discussions']), 'fa-list',
            get_string('link_discussions', $p)];
        if (!empty($CFG->enableblogs) && has_capability('moodle/blog:view', $sys)) {
            $links[] = [new moodle_url('/blog/index.php', ['userid' => $uid]), 'fa-pen', get_string('link_blog', $p)];
        }
        if (has_capability('report/usersessions:manageownsessions', $sys)) {
            $links[] = [new moodle_url('/report/usersessions/user.php'), 'fa-laptop', get_string('link_sessions', $p)];
        }
        // Colour icons as in her approved preview (2026-12-12); the full name stays as the tooltip.
        $emoji = ['fa-certificate' => '🎓', 'fa-chart-column' => '📊', 'fa-folder-open' => '📁', 'fa-sliders' => '🎚️',
            'fa-comments' => '💬', 'fa-list' => '🗂️', 'fa-pen' => '✍️', 'fa-laptop' => '💻'];
        $html = '';
        foreach ($links as [$url, $icon, $text]) {
            $html .= html_writer::link($url, html_writer::span($emoji[$icon] ?? '•', 'mw-emoji', ['aria-hidden' => 'true'])
                . html_writer::span($text), ['class' => 'mw-q', 'title' => $text]);
        }
        return html_writer::div($html, 'mw-quick');
    }

    /**
     * «حسابي»: a few facts from the profile page.
     *
     * @return string
     */
    protected function account_html(): string {
        global $USER, $DB;
        $p = 'block_mishkatwelcome';
        $fmt = get_string('strftimedate', 'langconfig');
        $courses = count(enrol_get_all_users_courses($USER->id, true, 'id'));
        $certs = $DB->get_manager()->table_exists('customcert_issues')
            ? $DB->count_records('customcert_issues', ['userid' => $USER->id]) : 0;
        $rows = [
            [get_string('acc_username', $p), s($USER->username)],
            [get_string('acc_firstaccess', $p), $USER->firstaccess ? userdate($USER->firstaccess, $fmt) : '—'],
            [get_string('acc_courses', $p), $courses],
            [get_string('acc_certificates', $p), $certs],
        ];
        $html = '';
        foreach ($rows as [$k, $v]) {
            $html .= html_writer::div(html_writer::span($k, 'mw-k') . html_writer::span($v, 'mw-v'), 'mw-row');
        }
        return $html;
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
        $p = 'block_mishkatwelcome';
        global $OUTPUT;

        // 2026-12-12: the profile page merged into the welcome card (picture, e-mail, country, last login, edit buttons).
        $pic = $OUTPUT->user_picture($USER, ['size' => 100, 'link' => false, 'visibletoscreenreaders' => false,
            'class' => 'mw-avatar']);
        $meta = [];
        if (!empty($USER->email)) {
            $meta[] = html_writer::span(html_writer::tag('i', '', ['class' => 'fa fa-envelope', 'aria-hidden' => 'true'])
                . ' ' . s($USER->email), 'mw-meta-i', ['dir' => 'ltr']);
        }
        if (!empty($USER->country)) {
            $countries = get_string_manager()->get_list_of_countries();
            if (isset($countries[$USER->country])) {
                $meta[] = html_writer::span(html_writer::tag('i', '', ['class' => 'fa fa-location-dot', 'aria-hidden' => 'true'])
                    . ' ' . s($countries[$USER->country]), 'mw-meta-i');
            }
        }
        if (!empty($USER->lastlogin)) {
            $meta[] = html_writer::span(html_writer::tag('i', '', ['class' => 'fa fa-clock', 'aria-hidden' => 'true'])
                . ' ' . get_string('lastlogin', $p, userdate($USER->lastlogin, get_string('strftimedatetimeshort', 'langconfig'))),
                'mw-meta-i');
        }

        $main = html_writer::tag('div', get_string('hello', $p, $name) . ' 👋', ['class' => 'mw-hello']);
        if ($meta) {
            $main .= html_writer::div(implode('', $meta), 'mw-meta');
        }
        $main .= html_writer::tag('div', $due, ['class' => 'mw-due' . ($count ? '' : ' mw-due-none')]);

        $btns = $this->btn(new moodle_url('/user/edit.php', ['id' => $USER->id, 'returnto' => 'profile']), 'fa-user-pen',
            get_string('editprofile', $p), 'mw-support mw-primary');
        if (get_config('local_mishkatsettings', 'enabled')
                && file_exists($GLOBALS['CFG']->dirroot . '/local/mishkatsettings/index.php')) {
            $btns .= $this->btn(new moodle_url('/local/mishkatsettings/index.php'), 'fa-gear', get_string('settings', $p),
                'mw-support');
        }
        $btns .= $this->btn(new moodle_url('/user/contactsitesupport.php'), 'fa-headset', get_string('support', $p),
            'mw-support');

        return html_writer::div($pic, 'mw-pic') . html_writer::div($main, 'mw-main')
            . html_writer::div($btns, 'mw-links');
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
            $sql = "SELECT ci.id, ci.timecreated, c.name, c.course, cm.id AS cmid, co.fullname AS coursename
                      FROM {customcert_issues} ci
                      JOIN {customcert} c ON c.id = ci.customcertid
                      JOIN {course} co ON co.id = c.course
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
            // 2026-12-12: the course name first (the certificate name is the same in every course), then name · date.
            $course = format_string($r->coursename, true, ['context' => $context]);
            $meta = $name . ' · ' . userdate($r->timecreated, get_string('strftimedatefullshort', 'langconfig'));
            $items .= html_writer::tag('li', html_writer::span(
                html_writer::tag('strong', $course, ['class' => 'mw-cert-course'])
                . html_writer::tag('small', $meta, ['class' => 'mw-cert-meta']), 'mw-cert-name') . $view);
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
