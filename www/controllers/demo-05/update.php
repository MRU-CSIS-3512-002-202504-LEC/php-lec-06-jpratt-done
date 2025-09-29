<?php

$page_title = "Demo-05";


require path_to('controllers/shared/query-helper.php');

$new_title = $_POST['title'];

$queries->update_image_title_fixed_id($new_title);

$image_title_results = $queries->retrieve_image_from_fixed_id();

$msg = "Title updated!";

require path_to('views/demo-05/update.view.php');
