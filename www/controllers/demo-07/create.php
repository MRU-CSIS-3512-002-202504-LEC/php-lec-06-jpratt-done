<?php

$page_title = "Demo-07";


require path_to('controllers/shared/query-helper.php');

// What do these do? Why bother?
$new_lang_name = ucwords($_POST['lang-name']);
$new_lang_iso = strtolower($_POST['lang-iso']);


if (strlen($new_lang_iso) != 2) {
    $msg = "The ISO must have exactly two characters.";
} else {
    $queries->create_new_language($new_lang_name, $new_lang_iso);
    $msg = "Created!";
}

require path_to('views/demo-07/create.view.php');
