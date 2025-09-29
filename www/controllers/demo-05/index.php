<?php

$page_title = "Demo-05";

require path_to('controllers/shared/query-helper.php');

$image_title_results = $queries->retrieve_image_from_fixed_id();

require path_to('views/demo-05/update.view.php');
