<?php

$page_title = "Demo-04";

// Provides a DatabaseQueries object called $queries.
require path_to('controllers/shared/query-helper.php');

$new_lang_name = $_POST['lang-name'];
$new_lang_iso = $_POST['lang-iso'];

// Notice we're not storing anything off here - we're just
// running the query (which creates a new record).
$queries->create_new_language($new_lang_name, $new_lang_iso);

// Since we're not doing any error-checking, this is ok.
$msg = "$new_lang_name($new_lang_iso) created!";


require path_to('views/demo-04/create.view.php');
