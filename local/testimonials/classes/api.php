<?php
namespace local_testimonials;

defined('MOODLE_INTERNAL') || die();

/**
 * Small helper for reading and rendering testimonials.
 */
class api {
    /** Waiting for admin review. */
    const STATUS_PENDING = 0;
    /** Shown on the front page. */
    const STATUS_PUBLISHED = 1;
    /** Rejected, or hidden after being published. */
    const STATUS_REJECTED = 2;
    /** Minimum message length (characters). */
    const MINLEN = 20;
    /** Maximum message length (characters). */
    const MAXLEN = 400;
    /** Front page script: moves the section into place and makes the cards one draggable row. */
    const SCRIPT = <<<'JS'
(function () {
    var s = document.getElementById("mishkat-testimonials");
    if (!s) { return; }
    // Put the section right after «ابدأ رحلة التعلّم» (#promoted-courses), then show it.
    var a = document.getElementById("promoted-courses") || document.getElementById("marketingspot");
    if (a && a.parentNode) { a.parentNode.insertBefore(s, a.nextSibling); }
    s.hidden = false;

    // One row of cards: drag with the mouse, swipe on a phone, or use the dots.
    var row = s.querySelector(".mtst-cards"), dots = s.querySelector(".mtst-dots");
    if (!row) { return; }
    var cards = [].slice.call(row.children), rtl = getComputedStyle(row).direction === "rtl";
    var down = false, sx = 0, sl = 0;
    function start(el) { var r = el.getBoundingClientRect(); return rtl ? r.right : r.left; }
    function perView() {
        var w = cards[0] ? cards[0].getBoundingClientRect().width + 18 : row.clientWidth;
        return Math.max(1, Math.round((row.clientWidth + 18) / w));
    }
    function current() {
        var e = start(row), best = 0, bd = 1e9;
        cards.forEach(function (c, i) { var d = Math.abs(start(c) - e); if (d < bd) { bd = d; best = i; } });
        return best;
    }
    function go(i) {
        var c = cards[Math.max(0, Math.min(cards.length - 1, i))];
        var target = row.scrollLeft + (start(c) - start(row));
        row.scrollTo({left: target, behavior: "smooth"});
        // Where smooth scrolling cannot run, jump straight there.
        setTimeout(function () { if (!down && Math.abs(row.scrollLeft - target) > 4) { row.scrollLeft = target; draw(); } }, 700);
    }
    function atEnd() { return Math.abs(row.scrollLeft) + row.clientWidth >= row.scrollWidth - 2; }
    function draw() {
        if (!dots) { return; }
        var pv = perView(), pages = Math.ceil(cards.length / pv);
        s.classList.toggle("mtst-scroll", pages > 1);
        if (dots.childElementCount !== (pages > 1 ? pages : 0)) {
            dots.innerHTML = "";
            for (var p = 0; pages > 1 && p < pages; p++) {
                var b = document.createElement("button");
                b.type = "button";
                b.setAttribute("aria-label", String(p + 1));
                b.addEventListener("click", (function (k) { return function () { go(k * perView()); }; })(p));
                dots.appendChild(b);
            }
        }
        var act = atEnd() ? pages - 1 : Math.round(current() / pv);
        [].forEach.call(dots.children, function (d, k) { d.classList.toggle("on", k === act); });
    }
    row.addEventListener("mousedown", function (e) {
        if (e.button !== 0 || !s.classList.contains("mtst-scroll")) { return; }
        down = true; sx = e.pageX; sl = row.scrollLeft;
        row.classList.add("mtst-drag");
        e.preventDefault();
    });
    window.addEventListener("mousemove", function (e) { if (down) { row.scrollLeft = sl - (e.pageX - sx); } });
    window.addEventListener("mouseup", function () {
        if (!down) { return; }
        down = false;
        row.classList.remove("mtst-drag");
        go(current());
    });
    var t;
    row.addEventListener("scroll", function () { clearTimeout(t); t = setTimeout(draw, 60); }, {passive: true});
    window.addEventListener("resize", draw);
    draw();
})();
JS;

    /** Default number of testimonials on the front page (setting local_testimonials/frontcount). */
    const FRONTCOUNT = 6;

    /** How many testimonials the front page shows (plugin setting). */
    public static function frontcount(): int {
        $n = (int) get_config('local_testimonials', 'frontcount');
        return $n > 0 ? $n : self::FRONTCOUNT;
    }

    /** Is the feature switched on in the plugin settings? */
    public static function enabled(): bool {
        return (bool) get_config('local_testimonials', 'enabled');
    }

    /** Can the current user write a testimonial? */
    public static function can_submit(): bool {
        return isloggedin() && !isguestuser()
            && has_capability('local/testimonials:submit', \context_system::instance());
    }

    /**
     * Courses the user is enrolled in and has not written about yet.
     *
     * @param int $userid
     * @return array courseid => course name
     */
    public static function available_courses(int $userid): array {
        global $DB;
        $done = $DB->get_fieldset_select('local_testimonials', 'courseid', 'userid = ?', [$userid]);
        $list = [];
        foreach (enrol_get_users_courses($userid, true, 'id, fullname') as $course) {
            if ($course->id == SITEID || in_array($course->id, $done)) {
                continue;
            }
            $list[$course->id] = format_string($course->fullname, true, ['context' => \context_course::instance($course->id)]);
        }
        return $list;
    }

    /**
     * Published testimonials for the front page: pinned first, then newest.
     *
     * @param int $limit
     * @return array
     */
    public static function published(int $limit = 0): array {
        global $DB;
        $limit = $limit > 0 ? $limit : self::frontcount();
        $ufields = \core_user\fields::for_userpic()->get_sql('u', false, 'u_', '', false)->selects;
        $sql = "SELECT t.id, t.rating, t.message, t.pinned, t.timemodified, t.courseid,
                       c.fullname AS coursename, $ufields
                  FROM {local_testimonials} t
                  JOIN {user} u ON u.id = t.userid AND u.deleted = 0 AND u.suspended = 0
                  JOIN {course} c ON c.id = t.courseid
                 WHERE t.status = :status
              ORDER BY t.pinned DESC, t.timemodified DESC, t.id DESC";
        return array_values($DB->get_records_sql($sql, ['status' => self::STATUS_PUBLISHED], 0, $limit));
    }

    /** Stars as HTML: gold filled ones, grey empty ones. */
    public static function stars(int $rating): string {
        $rating = max(1, min(5, $rating));
        return '<span class="mtst-stars" role="img" aria-label="' . $rating . '/5">'
            . str_repeat('★', $rating) . '<i>' . str_repeat('★', 5 - $rating) . '</i></span>';
    }

    /**
     * Profile picture, or the first letter of the first name when there is none
     * (or when the visitor is not allowed to see profile pictures).
     */
    public static function avatar(\stdClass $row): string {
        global $PAGE;
        $user = \user_picture::unalias($row, null, 'u_id', 'u_');
        $first = trim((string) $user->firstname);
        if (!empty($user->picture) && \core\output\user_picture::allow_view((int) $user->id)) {
            $pic = new \user_picture($user);
            $pic->size = 100;
            $url = $pic->get_url($PAGE);
            return '<span class="mtst-av"><img src="' . s($url->out(false)) . '" alt="" loading="lazy"></span>';
        }
        $letter = $first === '' ? '؟' : \core_text::substr($first, 0, 1);
        return '<span class="mtst-av mtst-av-ph" aria-hidden="true">' . s($letter) . '</span>';
    }

    /** The whole front page section (empty string when there is nothing to show). */
    public static function render_section(): string {
        $rows = self::published();
        $cansubmit = self::can_submit();
        if (!$rows && !$cansubmit) {
            return '';
        }
        $h = '<section id="mishkat-testimonials" class="mtst" dir="rtl" hidden>';
        $h .= '<div class="mtst-ttl"><h2>' . s(get_string('sectiontitle', 'local_testimonials')) . '</h2>'
            . '<div class="mtst-bar"></div><p>' . s(get_string('sectionsub', 'local_testimonials')) . '</p></div>';
        if ($rows) {
            $h .= '<div class="mtst-cards">';
            foreach ($rows as $row) {
                $first = format_string($row->u_firstname);
                $course = format_string($row->coursename, true, ['context' => \context_course::instance($row->courseid)]);
                $h .= '<figure class="mtst-card"><span class="mtst-q" aria-hidden="true">”</span>'
                    . '<figcaption class="mtst-who">' . self::avatar($row)
                    . '<span><b>' . $first . '</b><small>' . $course . '</small></span></figcaption>'
                    . self::stars((int) $row->rating)
                    . '<blockquote>' . s($row->message) . '</blockquote></figure>';
            }
            $h .= '</div><div class="mtst-dots"></div>';
        } else {
            $h .= '<p class="mtst-empty">' . s(get_string('emptysection', 'local_testimonials')) . '</p>';
        }
        if ($cansubmit) {
            $url = new \moodle_url('/local/testimonials/submit.php');
            $h .= '<div class="mtst-cta"><a class="mtst-btn" href="' . $url->out() . '">'
                . s(get_string('sharebtn', 'local_testimonials')) . '</a></div>';
        }
        $h .= '</section>';
        // Placement after «ابدأ رحلة التعلّم» + the draggable row of cards (see SCRIPT).
        $h .= '<script>' . self::SCRIPT . '</script>';
        return $h;
    }
    /**
     * Tell everyone who can review testimonials (and the site admins) that a new one is waiting.
     * Errors are logged, never shown to the student.
     *
     * @param \stdClass $rec the saved local_testimonials record
     * @return int how many people were notified
     */
    public static function notify_reviewers(\stdClass $rec): int {
        global $DB;
        $context = \context_system::instance();
        $reviewers = get_users_by_capability($context, 'local/testimonials:manage', 'u.*');
        foreach (get_admins() as $admin) {
            $reviewers[$admin->id] = $admin;
        }
        $student = $DB->get_record('user', ['id' => $rec->userid]);
        $course = $DB->get_field('course', 'fullname', ['id' => $rec->courseid]);
        $url = new \moodle_url('/local/testimonials/manage.php', ['tab' => 'pending']);
        $rating = max(1, min(5, (int) $rec->rating));
        $a = (object) [
            'student' => $student ? fullname($student) : '-',
            'course' => format_string((string) $course, true, ['context' => $context]),
            'stars' => str_repeat('★', $rating) . str_repeat('☆', 5 - $rating),
            'excerpt' => shorten_text($rec->message, 120),
            'url' => $url->out(false),
        ];
        $sm = get_string_manager();
        $sent = 0;
        foreach ($reviewers as $userto) {
            if (!empty($userto->deleted) || !empty($userto->suspended) || $userto->id == $rec->userid) {
                continue;
            }
            $lang = !empty($userto->lang) && $sm->translation_exists($userto->lang) ? $userto->lang : null;
            $subject = $sm->get_string('notifysubject', 'local_testimonials', $a, $lang);
            $body = $sm->get_string('notifybody', 'local_testimonials', $a, $lang);
            $msg = new \core\message\message();
            $msg->component = 'local_testimonials';
            $msg->name = 'newtestimonial';
            $msg->userfrom = \core_user::get_noreply_user();
            $msg->userto = $userto;
            $msg->subject = $subject;
            $msg->fullmessage = $body;
            $msg->fullmessageformat = FORMAT_PLAIN;
            $msg->fullmessagehtml = nl2br(s($body));
            $msg->smallmessage = $subject;
            $msg->notification = 1;
            $msg->contexturl = $url->out(false);
            $msg->contexturlname = $sm->get_string('notifylink', 'local_testimonials', null, $lang);
            $msg->courseid = SITEID;
            try {
                if (message_send($msg)) {
                    $sent++;
                }
            } catch (\Throwable $e) {
                debugging('local_testimonials: notification failed: ' . $e->getMessage(), DEBUG_DEVELOPER);
            }
        }
        return $sent;
    }
}
