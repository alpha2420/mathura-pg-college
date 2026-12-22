<?php

/** Backup, and who changed what. */

$entries = db()->query('SELECT * FROM activity ORDER BY id DESC LIMIT 200')->fetchAll();
?>
<div class="adm-head"><h1>History and backup</h1></div>

<form method="post" class="adm-box stack">
  <?= csrf_field() ?>
  <h2>Backup</h2>
  <p>Download one file with all notices, page changes, documents, photos and enquiries. Do this once a month and keep it private, because it contains personal details.</p>
  <div class="actions"><button class="btn btn-main" name="do" value="backup">Download backup</button></div>
</form>

<h2>Who changed what</h2>
<?php if (!$entries): ?>
<p class="empty">Nothing has been changed yet.</p>
<?php else: ?>
<ul class="rows">
<?php foreach ($entries as $entry): ?>
  <li class="row log">
    <p><?= h($entry['what']) ?></p>
    <p class="meta">
      <span><?= h($entry['who']) ?></span>
      <span><?= date('j M Y, g:i a', (int) $entry['at']) ?></span>
    </p>
  </li>
<?php endforeach ?>
</ul>
<?php endif ?>
