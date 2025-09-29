<?php require path_to('views/partials/head.partial.php') ?>

<?php if ($user_name): ?>
    <h1>The user with id <?= $user_id ?> is <?= $user_name ?>. </h1>
<?php else: ?>
    <h1>No user with id <?= $user_id ?> exists. </h1>
<?php endif ?>




<?php require path_to('views/partials/foot.partial.php') ?>