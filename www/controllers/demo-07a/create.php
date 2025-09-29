<?php

$page_title = "Demo-07a";


require path_to('controllers/shared/query-helper.php');

$new_lang_name = $_POST['lang-name'];
$new_lang_iso = strtolower($_POST['lang-iso']);

if (strlen($new_lang_iso) != 2) {
    $msg = "The ISO must have exactly two characters.";
    $prev_lang_name = $new_lang_name;
} else {
    $queries->create_new_language($new_lang_name, $new_lang_iso);
    $msg = "Created!";
}

require path_to('views/demo-07/create.view.php');
