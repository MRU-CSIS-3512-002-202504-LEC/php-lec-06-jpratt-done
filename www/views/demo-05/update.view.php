<?php require path_to('views/partials/head.partial.php') ?>

<form action="" method="post">
    <label for="lang-title-input">Title</label>
    <input type="text" name="title" id="lang-title-input" value="<?= $image_title_results['Title'] ?>">
    <input type="submit" value="Update Title">
</form>

<p><?= $msg ?? "" ?></p>

<?php require path_to('views/partials/foot.partial.php') ?>