<?php

/** Photos: the gallery on the homepage and on the page Others. */

$photos = db()->query('SELECT * FROM photos ORDER BY sort, id')->fetchAll();
?>
<div class="adm-head"><h1>Photos</h1></div>

<form method="post" enctype="multipart/form-data" class="adm-box stack">
  <?= csrf_field() ?>
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">
  <h2>Add a photo</h2>
  <div class="row2">
    <label>Photo
      <small>JPG, PNG or WebP, up to 15 MB</small>
      <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" required>
    </label>
    <label>What does it show?
      <small>For example “Annual sports day, February 2027”</small>
      <input name="caption" maxlength="160" required>
    </label>
  </div>
  <div class="actions"><button class="btn btn-main" name="do" value="photo_add">Add photo</button></div>
</form>

<?php if (!$photos): ?>
<p class="empty">The gallery is empty. Add a photo to show it on the homepage.</p>
<?php endif ?>

<ul class="photo-list">
<?php foreach ($photos as $i => $photo): ?>
  <li>
    <img src="../<?= h($photo['file']) ?>" alt="" loading="lazy">
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $photo['id'] ?>">
      <label><span class="sr-only">Caption</span>
        <input name="caption" maxlength="160" value="<?= h($photo['caption']) ?>" required>
      </label>
      <div class="mini">
        <button name="do" value="photo_save">Save caption</button>
<?php if ($i > 0): ?>
        <button name="do" value="photo_first">Move to first</button>
<?php endif ?>
        <button class="danger" name="do" value="photo_delete" data-confirm="Delete this photo from the website?">Delete</button>
      </div>
    </form>
  </li>
<?php endforeach ?>
</ul>
