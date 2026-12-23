<?php

/**
 * The notices of a board: the newest ones, and links for the rest.
 * Uses: $value (category, or '' for all), $place
 */

$query = db()->prepare("
    SELECT * FROM notices WHERE ? IN ('', category)
    ORDER BY pinned DESC, notice_date DESC, id DESC
");
$query->execute([$value]);
$notices = $query->fetchAll();
$what = $value === '' ? 'Notices' : CATEGORIES[$value] . ' notices';
?>
<section class="block">
  <h3><?= $what ?></h3>
<?php if ($notices): ?>
  <ul class="rows">
<?php foreach (array_slice($notices, 0, 5) as $notice): ?>
<?php require __DIR__ . '/../notice-row.php' ?>
<?php endforeach ?>
  </ul>
<?php elseif ($value !== ''): ?>
  <p class="hint">No notices yet. A notice with the category “<?= CATEGORIES[$value] ?>” appears here by itself.</p>
<?php else: ?>
  <p class="hint">No notices yet.</p>
<?php endif ?>
  <div class="actions">
    <a class="btn btn-main" href="?view=edit&amp;category=<?= $value ?: 'general' ?>&amp;from=<?= $place ?>">Write a notice</a>
    <a class="btn btn-line" href="?view=notices">All notices</a>
  </div>
</section>
