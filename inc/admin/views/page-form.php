<?php

/** Page text: all parts of one page. */

$page = chosen_page();
$typed = is_array($_POST['r'] ?? null) ? $_POST['r'] : [];
?>
<div class="adm-head">
  <h1><?= PAGES[$page] ?></h1>
  <div class="mini">
    <a href="?view=pages">All pages</a>
    <a href="?view=seo&amp;p=<?= $page ?>">Meta title</a>
    <a href="../<?= $page ?>.html" target="_blank" rel="noopener">See the page</a>
  </div>
</div>

<?php /* The buttons "Undo last change" and "Original" belong to this small form. */ ?>
<form method="post" id="part-form">
  <?= csrf_field() ?>
  <input type="hidden" name="p" value="<?= $page ?>">
</form>

<form method="post" enctype="multipart/form-data" class="parts" data-warn>
  <?= csrf_field() ?>
  <input type="hidden" name="p" value="<?= $page ?>">
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">

<?php foreach (page_parts($page) as $part): ?>
<?php require __DIR__ . '/page-part.php' ?>
<?php endforeach ?>

  <div class="save-bar">
    <button class="btn btn-main" name="do" value="page_save">Save this page</button>
    <span class="hint">Visitors see the change straight away.</span>
  </div>
</form>
