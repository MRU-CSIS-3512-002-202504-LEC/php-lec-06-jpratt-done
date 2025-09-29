<?php require path_to('views/partials/head.partial.php') ?>

<?php foreach ($image_title_results as $result): ?>
    <form action="" method="post">
        <label for="lang-title-input">Title</label>
        <input type="text" name="title" id="lang-title-input" value="<?= $result['Title'] ?>">
        <input type="hidden" name="image-id" value="<?= $result['ImageID'] ?>">
        <input type="submit" value="Delete Image">
    </form>
<?php endforeach ?>

<p><?= $msg ?? "" ?></p>

<?php require path_to('views/partials/foot.partial.php') ?>