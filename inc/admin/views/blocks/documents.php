<?php

/**
 * The files that a page lists in one place, with a short form for adding one.
 * Uses: $value (section in DOC_SECTIONS), $place
 */

$query = db()->prepare('SELECT * FROM documents WHERE section = ? ORDER BY sort, id');
$query->execute([$value]);
$documents = $query->fetchAll();
?>
<section class="block">
  <h3>Files: <?= DOC_SECTIONS[$value][0] ?></h3>
<?php if ($documents): ?>
  <ul class="rows">
<?php foreach ($documents as $i => $document): ?>
<?php require __DIR__ . '/../document-row.php' ?>
<?php endforeach ?>
  </ul>
<?php else: ?>
  <p class="hint">No files here yet.</p>
<?php endif ?>

  <details class="add"<?= $value === 'admit-cards' ? ' open' : '' ?>>
    <summary>Add a file</summary>
    <form method="post" enctype="multipart/form-data" class="add-form">
      <?= csrf_field() ?>
      <?= from_field($place) ?>
      <input type="hidden" name="section" value="<?= $value ?>">
      <input type="hidden" name="published" value="1">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">
      <label>Name
        <input name="title" maxlength="200" required placeholder="<?= $value === 'admit-cards' ? 'B.A. 1st semester' : '' ?>">
      </label>
      <label>File
        <small>PDF or photo, up to 15 MB</small>
        <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
      </label>
      <button class="btn btn-main" name="do" value="doc_save">Add</button>
    </form>
    <p class="hint">Is the file on another website? <a href="?view=document&amp;section=<?= $value ?>&amp;from=<?= $place ?>">Add a web link</a></p>
  </details>
</section>
