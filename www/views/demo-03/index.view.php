<?php require path_to('views/partials/head.partial.php') ?>



<h1>Users from <?= $country ?></h1>
<ol>
    <?php foreach ($users_results as $result): ?>
        <li><?= $result['name'] ?></li>
    <?php endforeach ?>
</ol>




<?php require path_to('views/partials/foot.partial.php') ?>