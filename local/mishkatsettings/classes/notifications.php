<?php
namespace local_mishkatsettings;

defined('MOODLE_INTERNAL') || die();

/**
 * 2026-12-12: notification types members and lecturers should not have at all (her choice).
 * For every user who is not a site admin, each type is switched off (user preference "none" = no web, no e-mail,
 * no app) and its row is hidden on «تفضيلات الإشعارات» (see hook_callbacks). Site admins are never touched.
 * New accounts get the same through the user_created observer.
 */
class notifications {

    /** @var string[] component_name of the message providers that are switched off and hidden. */
    const OFF = [
        'mod_feedback_submission',          // إشعارات الإفادة
        'mod_feedback_message',             // تذكير بتقديم الإفادة
        'mod_forum_posts',                  // منشورات المنتديات المشترك فيها
        'mod_forum_digests',                // إيجازات المنتديات المشترك فيها
        'mod_lesson_graded_essay',          // إشعار بتقييم مقالة الدرس
        'moodle_badgerecipientnotice',      // إشعارات متلقي الشارة
        'moodle_badgecreatornotice',        // إشعارات منشئ الشارة
        'moodle_competencyplancomment',     // نشر تعليق على خطة التعلم
        'moodle_competencyusercompcomment', // تعليق منشور على الكفاءات
        'moodle_insights',                  // المدخلات المنتجة باستخدام نماذج التنبؤ
        'moodle_messagecontactrequests',    // إشعار التماسات المراسلة
        'moodle_asyncbackupnotification',   // إشعارات الحفظ/الاستعادة اللامتزامنة
        'moodle_gradenotifications',        // إشعارات التقديرات
        'moodle_reportbuilderschedule',     // جدولة منشئ التقارير المخصصة
        'moodle_enrolcoursewelcomemessage', // رسالة الترحيب للمنضم الجديد إلى المساق
    ];

    /** Preference name of one provider. */
    public static function pref(string $key): string {
        return 'message_provider_' . $key . '_enabled';
    }

    /** Whether this user gets the change (real, not deleted, not a guest, not a site admin). */
    public static function applies_to(\stdClass $user): bool {
        return empty($user->deleted) && !isguestuser($user) && !is_siteadmin($user)
            && $user->id != \core_user::NOREPLY_USER && $user->id != \core_user::SUPPORT_USER;
    }

    /** Switch the types off for one user. */
    public static function apply_user(int $userid): void {
        $user = \core_user::get_user($userid);
        if (!$user || !self::applies_to($user)) {
            return;
        }
        foreach (self::OFF as $key) {
            set_user_preference(self::pref($key), 'none', $user);
        }
    }

    /** Observer: a new account gets the same switched-off types. */
    public static function user_created(\core\event\user_created $event): void {
        if (get_config('local_mishkatsettings', 'hidenotifications')) {
            self::apply_user((int)$event->objectid);
        }
    }

    /** CSS hiding the rows (and the then-empty group headings) on the notification preferences page. */
    public static function css(): string {
        $rows = [];
        foreach (self::OFF as $key) {
            $rows[] = '#page-message-notificationpreferences tr[data-preference-key="message_provider_' . $key . '"]';
        }
        // Group headings whose rows are all switched off (الإفادة، منتدى، الدرس): the heading row comes right before them.
        foreach (['mod_feedback_submission', 'mod_forum_posts', 'mod_lesson_graded_essay'] as $first) {
            $rows[] = '#page-message-notificationpreferences tr:not([data-preference-key])'
                . ':has(+ tr[data-preference-key="message_provider_' . $first . '"])';
        }
        return implode(',', $rows) . '{display:none !important;}';
    }
}
