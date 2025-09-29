<?php

$page_title = "Demo-05a";

require path_to('controllers/shared/query-helper.php');


$image_title_results = $queries->retrieve_images(10);


require path_to('views/demo-05a/update.view.php');
