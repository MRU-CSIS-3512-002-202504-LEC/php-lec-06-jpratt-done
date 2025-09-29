<?php

$page_title = "Demo-03";

// Provides a DatabaseQueries object called $queries.
require path_to('controllers/shared/query-helper.php');

$country = 'bonk';

$users_results = $queries->users_from_wo_fetchAll($country);

require path_to('views/demo-03/index.view.php');
