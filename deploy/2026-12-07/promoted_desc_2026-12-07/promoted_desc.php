<?php
// Front page promoted courses section: new title and sentence (Academi settings theme_academi/promotedtitle and
// theme_academi/promotedcoursedesc). The platform is for everyone (trainers and learners), so the wording was changed.
//   Old title «باقة التأسيس والانطلاق», old sentence «بوابتك الاحترافية لأهم مهارات سوق العمل ومهارات الحياة اليومية».
//   php promoted_desc.php            -> save old values (once per setting) + apply (safe to re-run)
//   php promoted_desc.php rollback   -> old title and sentence back
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const NEW_VALUES = [
    'promotedtitle' => 'ابدأ رحلة التعلّم',
    'promotedcoursedesc' => 'دورات تأسيسية تناسب كل من يرغب بالتعلّم، من المبتدئ إلى المتقدّم',
];
$oldfile = __DIR__ . '/promoted_desc_old_value.json';
$old = file_exists($oldfile) ? json_decode(file_get_contents($oldfile), true) : ['saved_at' => date('c')];

if (($argv[1] ?? '') === 'rollback') {
    foreach (array_keys(NEW_VALUES) as $name) {
        if (array_key_exists($name, $old)) { set_config($name, $old[$name], 'theme_academi'); }
    }
    theme_reset_all_caches();
    exit("Promoted courses title and sentence rolled back.\n");
}

$changed = false;
foreach (array_keys(NEW_VALUES) as $name) {
    if (!array_key_exists($name, $old)) {
        $old[$name] = get_config('theme_academi', $name);
        $changed = true;
    }
}
if ($changed) {
    file_put_contents($oldfile, json_encode($old, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}
foreach (NEW_VALUES as $name => $value) {
    set_config($name, $value, 'theme_academi');
}
theme_reset_all_caches();
echo "Promoted courses title and sentence applied.\n";
