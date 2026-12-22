<?php

/** Notices: the list. */

$notices = db()->query('SELECT * FROM notices ORDER BY pinned DESC, notice_date DESC, id DESC')->fetchAll();
?>
<div class="adm-head">
  <h1>Notices</h1>
  <a class="btn btn-main" href="?view=edit">New notice</a>
</div>

<?php if (!$notices): ?>
<p class="empty">The board is empty. Press “New notice” to put up the first one.</p>
<?php endif ?>

<ul class="rows">
<?php foreach ($notices as $notice): ?>
<?php $removed = $notice['hide_after'] !== '' && $notice['hide_after'] < date('Y-m-d') ?>
  <li class="row<?= $notice['published'] && !$removed ? '' : ' off' ?>">
    <div class="row-main">
      <h2><a href="?view=edit&amp;id=<?= $notice['id'] ?>"><?= h($notice['title']) ?></a></h2>
      <p class="meta">
        <span class="tag"><?= CATEGORIES[$notice['category']] ?? 'General' ?></span>
        <span><?= nice_date($notice['notice_date']) ?></span>
<?php if (!$notice['published']): ?>
        <span class="tag tag-off">Draft</span>
<?php elseif ($removed): ?>
        <span class="tag tag-off">Removed on <?= nice_date($notice['hide_after']) ?></span>
<?php else: ?>
        <span class="tag tag-on">On the board</span>
<?php endif ?>
<?php if ($notice['pinned']): ?>
        <span class="tag tag-new">Top of board</span>
<?php endif ?>
<?php if ($notice['file']): ?>
        <span>File attached</span>
<?php endif ?>
      </p>
    </div>
    <form method="post" class="mini">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $notice['id'] ?>">
      <a href="?view=edit&amp;id=<?= $notice['id'] ?>">Edit</a>
      <button name="do" value="notice_pin"><?= $notice['pinned'] ? 'Remove from top' : 'Put at top' ?></button>
      <button name="do" value="notice_show"><?= $notice['published'] ? 'Take off the board' : 'Publish' ?></button>
      <button class="danger" name="do" value="notice_delete" data-confirm="Delete this notice? This cannot be undone.">Delete</button>
    </form>
  </li>
<?php endforeach ?>
</ul>
