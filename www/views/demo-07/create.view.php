<?php require path_to('views/partials/head.partial.php') ?>

<form action="" method="post">
    <label for="lang-name-input">Language</label>
    <input type="text" name="lang-name" id="lang-name-input" value="<?= $prev_lang_name ?? "" ?>">
    <label for="lang-iso-input">ISO</label>
    <input type="text" name="lang-iso" id="lang-iso-input">
    <input type="submit" value="Create">
</form>

<?php if (isset($msg)): ?>
    <p><?= $msg ?></p>
<?php endif; ?>

<?php require path_to('views/partials/foot.partial.php') ?>