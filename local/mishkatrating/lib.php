<?php
// Mishkat teacher ratings - shared helpers (used by rate.php, comments.php and /teachers.php).
defined('MOODLE_INTERNAL') || die();

/** Ratings switched on? (rollback sets local_mishkatrating/enabled = 0; nothing is deleted). */
function local_mishkatrating_enabled(): bool {
    return get_config('local_mishkatrating', 'enabled') !== '0';
}

/**
 * Average and count per teacher.
 * @param int[] $teacherids
 * @return array teacherid => (object)['avg' => float, 'count' => int]
 */
function local_mishkatrating_stats(array $teacherids): array {
    global $DB;
    if (!$teacherids) {
        return [];
    }
    [$insql, $params] = $DB->get_in_or_equal($teacherids, SQL_PARAMS_NAMED);
    $rows = $DB->get_records_sql("SELECT teacherid, AVG(rating) AS avgrating, COUNT(1) AS cnt
                                    FROM {local_mishkatrating}
                                   WHERE teacherid $insql AND rating BETWEEN 1 AND 5
                                GROUP BY teacherid", $params);
    $out = [];
    foreach ($rows as $r) {
        $out[$r->teacherid] = (object)['avg' => round((float)$r->avgrating, 1), 'count' => (int)$r->cnt];
    }
    return $out;
}

/**
 * Courses in which $userid may rate $teacherid: the teacher has the "lecturer" (مُحاضِر) role there, the course is visible,
 * and the user is an active participant who is not a teacher of that course.
 * @return array courseid => course fullname
 */
function local_mishkatrating_rateable_courses(int $teacherid, int $userid): array {
    global $DB;
    if (!$userid || $userid == $teacherid || isguestuser($userid)) {
        return [];
    }
    $rows = $DB->get_records_sql("SELECT DISTINCT c.id, c.fullname
                                    FROM {role_assignments} ra
                                    JOIN {role} r ON r.id = ra.roleid AND r.shortname = 'lecturer'
                                    JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = :lvl
                                    JOIN {course} c ON c.id = ctx.instanceid
                                   WHERE ra.userid = :teacherid AND c.visible = 1 AND c.id <> :siteid
                                ORDER BY c.fullname", ['lvl' => CONTEXT_COURSE, 'teacherid' => $teacherid, 'siteid' => SITEID]);
    $out = [];
    foreach ($rows as $c) {
        $ctx = context_course::instance($c->id);
        if (is_enrolled($ctx, $userid, '', true) && !has_capability('moodle/course:update', $ctx, $userid)) {
            $out[$c->id] = format_string($c->fullname, true, ['context' => $ctx]);
        }
    }
    return $out;
}

/** "(12 تقييماً)" - Arabic count wording. */
function local_mishkatrating_count_label(int $n): string {
    if ($n == 1) {
        return 'تقييم واحد';
    } else if ($n == 2) {
        return 'تقييمان';
    } else if ($n >= 3 && $n <= 10) {
        return $n . ' تقييمات';
    }
    return $n . ' تقييماً';
}

/** Star bar HTML (partial fill from the right in RTL). */
function local_mishkatrating_stars_html(?object $stat): string {
    if (!$stat || !$stat->count) {
        return '<div class="mr-stars mr-empty"><span class="mr-bar" aria-hidden="true">★★★★★</span>'
             . '<span class="mr-count">لا توجد تقييمات بعد</span></div>';
    }
    $pct = max(0, min(100, $stat->avg / 5 * 100));
    $label = 'التقييم ' . $stat->avg . ' من 5، ' . local_mishkatrating_count_label($stat->count);
    return '<div class="mr-stars" title="' . s($label) . '" aria-label="' . s($label) . '">'
         . '<span class="mr-bar" aria-hidden="true">★★★★★<span class="mr-fill" style="width:' . $pct . '%">★★★★★</span></span>'
         . '<span class="mr-avg">' . number_format($stat->avg, 1) . '</span>'
         . '<span class="mr-count">(' . local_mishkatrating_count_label($stat->count) . ')</span></div>';
}

/** Shared CSS for the star bar and buttons (brand colours). */
function local_mishkatrating_css(): string {
    return '<style>
.mr-stars { display: flex; align-items: center; justify-content: center; gap: 8px; margin: 4px 0 12px; flex-wrap: wrap; }
.mr-bar { position: relative; display: inline-block; color: #e0d9c8; font-size: 20px; letter-spacing: 2px; line-height: 1; }
.mr-fill { position: absolute; inset-inline-start: 0; top: 0; overflow: hidden; white-space: nowrap; color: #c39237; }
.mr-avg { font-weight: 800; color: #0f5132; font-size: 16px; }
.mr-count { color: #6b7280; font-size: 13px; }
.mr-empty .mr-count { font-size: 13px; }
.mr-btn { display: inline-block; background: #0f5132; color: #fff !important; padding: 7px 20px; border-radius: 999px;
          font-weight: 700; font-size: 14px; text-decoration: none !important; border: 0; cursor: pointer; transition: background-color .15s ease; }
.mr-btn:hover, .mr-btn:focus { background: #c39237; }
.mr-btn-light { background: #f8f5ee; color: #0f5132 !important; border: 1px solid #e6dcc6; }
.mr-btn-light:hover, .mr-btn-light:focus { background: #efe6d2; }
</style>';
}
