<?php
// Picture menu «الملف الشخصي» (2026-12-12): members go to the Dashboard (their profile now lives there);
// site admins keep the classic profile page, as before.
require_once(__DIR__ . '/../../config.php');

require_login(null, false);
if (is_siteadmin()) {
    redirect(new moodle_url('/user/profile.php'));
}
redirect(new moodle_url('/my/'));
