<?php require path_to('views/partials/head.partial.php') ?>

<form action="" method="post">
    <label for="lang-name-input">Language</label>
    <input type="text" name="lang-name" id="lang-name-input">
    <label for="lang-iso-input">ISO</label>
    <input type="text" name="lang-iso" id="lang-iso-input">
    <input type="submit" value="Create">
</form>

<p><?= $msg ?? "" ?></p>

<?php require path_to('views/partials/foot.partial.php') ?>