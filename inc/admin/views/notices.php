<?php

/** Notices: the list. */

$notices = db()->query('SELECT * FROM notices ORDER BY pinned DESC, notice_date DESC, id DESC')->fetchAll();
$place = '';
?>
<div class="adm-head">
  <h1>Notices</h1>
  <a class="btn btn-main" href="?view=edit">Write a notice</a>
</div>

<?php if (!$notices): ?>
<p class="empty">There are no notices yet. Press “Write a notice” to put up the first one.</p>
<?php else: ?>
<ul class="rows">
<?php foreach ($notices as $notice): ?>
<?php require __DIR__ . '/notice-row.php' ?>
<?php endforeach ?>
</ul>
<?php endif ?>
