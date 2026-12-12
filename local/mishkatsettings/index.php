<?php
// «الإعدادات» - language, light/dark mode and profile links for the logged-in user.
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/user/lib.php');

use local_mishkatsettings\mode;

require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/login/index.php'));
}
$p = 'local_mishkatsettings';
$url = new moodle_url('/local/mishkatsettings/index.php');
$context = context_user::instance($USER->id);
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('mishkatsettings', $p));
$PAGE->set_heading(get_string('mishkatsettings', $p));

if (!get_config($p, 'enabled')) {
    redirect(new moodle_url('/'), get_string('disabled', $p), null, \core\output\notification::NOTIFY_INFO);
}

// Languages installed on the site (only these can be chosen).
$langs = get_string_manager()->get_list_of_translations();
$names = ['ar' => 'العربية', 'en' => 'English'];
foreach ($langs as $code => $name) {
    $langs[$code] = $names[$code] ?? $name;
}

if (data_submitted() && confirm_sesskey()) {
    $lang = optional_param('lang', '', PARAM_LANG);
    $newmode = optional_param('mode', mode::LIGHT, PARAM_ALPHA);
    if (in_array($newmode, mode::ALL, true)) {
        set_user_preference(mode::PREF, $newmode);
    }
    if ($lang !== '' && isset($langs[$lang]) && $lang !== $USER->lang) {
        user_update_user((object) ['id' => $USER->id, 'lang' => $lang], false, true);
        $USER->lang = $lang;
        unset($SESSION->lang); // A language picked from a ?lang= link would win over the account setting.
    }
    redirect($url, get_string('saved', $p), null, \core\output\notification::NOTIFY_SUCCESS);
}

$curlang = current_language();
$curmode = get_user_preferences(mode::PREF, mode::LIGHT);

/** One row of pill-shaped radio buttons. */
$pills = function (string $name, array $options, string $current): string {
    $h = '<div class="msett-pills" role="radiogroup">';
    foreach ($options as $value => $label) {
        $id = 'msett-' . $name . '-' . $value;
        $h .= '<input type="radio" class="msett-radio" name="' . $name . '" id="' . $id . '" value="' . s($value) . '"'
            . ($value === $current ? ' checked' : '') . '>'
            . '<label for="' . $id . '">' . $label . '</label>';
    }
    return $h . '</div>';
};

$links = [
    [new moodle_url('/user/edit.php', ['id' => $USER->id, 'returnto' => 'profile']), get_string('editprofile', $p)],
];
$auth = get_auth_plugin($USER->auth);
if ($auth->can_change_password()) {
    $pwurl = $auth->change_password_url() ?: new moodle_url('/login/change_password.php');
    $links[] = [$pwurl, get_string('changepassword', $p)];
}
$links[] = [new moodle_url('/message/notificationpreferences.php'), get_string('notifications', $p)];

echo $OUTPUT->header();
?>
<form class="msett" method="post" action="<?php echo $url->out(); ?>">
  <input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
  <p class="msett-sub"><?php echo s(get_string('pagesub', $p)); ?></p>

  <section class="msett-card">
    <h2><i class="fa fa-globe" aria-hidden="true"></i><?php echo s(get_string('language', $p)); ?></h2>
    <p><?php echo s(get_string('languagedesc', $p)); ?></p>
    <?php echo $pills('lang', array_map('s', $langs), $curlang); ?>
  </section>

  <section class="msett-card">
    <h2><i class="fa fa-circle-half-stroke" aria-hidden="true"></i><?php echo s(get_string('mode', $p)); ?></h2>
    <p><?php echo s(get_string('modedesc', $p)); ?></p>
    <?php echo $pills('mode', [
        mode::LIGHT => '<i class="fa fa-sun" aria-hidden="true"></i> ' . s(get_string('modelight', $p)),
        mode::DARK => '<i class="fa fa-moon" aria-hidden="true"></i> ' . s(get_string('modedark', $p)),
        mode::AUTO => '<i class="fa fa-display" aria-hidden="true"></i> ' . s(get_string('modeauto', $p)),
    ], $curmode); ?>
  </section>

  <section class="msett-card">
    <h2><i class="fa fa-user" aria-hidden="true"></i><?php echo s(get_string('profile', $p)); ?></h2>
    <div class="msett-links">
      <?php foreach ($links as [$lurl, $ltext]) { ?>
        <a href="<?php echo (new moodle_url($lurl))->out(); ?>"><span><?php echo s($ltext); ?></span><b aria-hidden="true">&larr;</b></a>
      <?php } ?>
    </div>
  </section>

  <noscript><button type="submit" class="msett-save"><?php echo s(get_string('save', $p)); ?></button></noscript>
</form>
<script>
// A choice is saved the moment it is picked (no separate "save" button to miss at the bottom of the page).
document.querySelectorAll('form.msett .msett-radio').forEach(function (r) {
    r.addEventListener('change', function () { r.form.submit(); });
});
</script>
<?php
echo $OUTPUT->footer();
