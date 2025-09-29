<?php

$page_title = "Demo-06";

require path_to('controllers/shared/query-helper.php');

$image_id_to_delete = $_POST['image-id'];

$queries->delete_image($image_id_to_delete);

$image_title_results = $queries->retrieve_images(10);

require path_to('views/demo-06/delete.view.php');
