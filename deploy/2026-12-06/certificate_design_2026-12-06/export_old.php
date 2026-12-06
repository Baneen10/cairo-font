<?php define('CLI_SCRIPT', true); require('C:/Moodle/server/moodle/config.php');
$d = $argv[1];
$pages = $DB->get_records('customcert_pages', ['templateid' => 2]);
$elements = $DB->get_records_list('customcert_elements', 'pageid', array_keys($pages));
file_put_contents("$d/certificate_old_values.json", json_encode(['saved_at' => date('c'), 'templateid' => 2,
  'template' => $DB->get_record('customcert_templates', ['id' => 2]), 'pages' => array_values($pages), 'elements' => array_values($elements)],
  JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
foreach (get_file_storage()->get_area_files(52, 'mod_customcert', 'image', false, 'id', false) as $f) {
  $f->copy_content_to("$d/old_bg/" . $f->get_filename()); echo "exported bg: ", $f->get_filename(), " itemid ", $f->get_itemid(), " path ", $f->get_filepath(), "\n";
}
echo "pages ", count($pages), " elements ", count($elements), "\n";
echo "ctx 52 = ", context::instance_by_id(52)->get_context_name(), "\n";
