<?php

$page_title = "Demo-01";

// Provides a DatabaseQueries object called $queries.
require path_to('controllers/shared/query-helper.php');

// This is hardcoded for demonstration purposes, but
// could come from a query string, form, etc.
$user_id = 4;

// You can split things up into two steps like this
// if you find it easier to read.
//
// $user_name = $queries->user_name_by_id($user_id)['full-name'] works, too.
// 
// Or, you could just have $query_result here, and let
// your view do the ['full-name'] part.
$query_result = $queries->user_name_by_id($user_id);

$user_name = $query_result ? $query_result['full-name'] : false;



require path_to('views/demo-01/index.view.php');
