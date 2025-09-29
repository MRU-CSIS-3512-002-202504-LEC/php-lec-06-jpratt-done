<?php require path_to('views/partials/head.partial.php') ?>

<?php if (empty($users_results)): ?>
    <h1>No results.</h1>
<?php else: ?>
    <h1>Users from <?= $country ?></h1>
    <ol>
        <?php foreach ($users_results as $result): ?>
            <li><?= $result['full-name'] ?></li>
        <?php endforeach ?>
    </ol>
<?php endif ?>





<?php require path_to('views/partials/foot.partial.php') ?>