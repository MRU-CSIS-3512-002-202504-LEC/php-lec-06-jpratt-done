<?php

$page_title = "Demo-05a";


require path_to('controllers/shared/query-helper.php');

$new_title = $_POST['title'];
$image_id = $_POST['image-id'];

$queries->update_image_title($image_id, $new_title);

$image_title_results = $queries->retrieve_images(10);

$msg = "Updated!";


require path_to('views/demo-05a/update.view.php');
