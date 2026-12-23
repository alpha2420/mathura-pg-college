<?php

/** The photo gallery: the first photos, and a link for changing them. */

$photos = db()->query('SELECT * FROM photos ORDER BY sort, id')->fetchAll();
?>
<section class="block">
  <h3>Gallery photos</h3>
<?php if ($photos): ?>
  <ul class="thumbs">
<?php foreach (array_slice($photos, 0, 8) as $photo): ?>
    <li><img src="../<?= h($photo['file']) ?>" alt="<?= h($photo['caption']) ?>" loading="lazy"></li>
<?php endforeach ?>
  </ul>
<?php else: ?>
  <p class="hint">No photos yet.</p>
<?php endif ?>
  <div class="actions"><a class="btn btn-line" href="?view=photos">Add or change photos</a></div>
</section>
