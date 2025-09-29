<?php

$page_title = "Demo-02";

// Provides a DatabaseQueries object called $queries.
require path_to('controllers/shared/query-helper.php');

$country = 'Narnia';

$users_results = $queries->users_from($country);


require path_to('views/demo-02/index.view.php');
