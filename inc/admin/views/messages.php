<?php

/** Enquiries from the contact page. */

$messages = db()->query('SELECT * FROM messages ORDER BY seen, at DESC LIMIT 300')->fetchAll();
?>
<div class="adm-head"><h1>Enquiries</h1></div>

<?php if (!$messages): ?>
<p class="empty">No enquiries yet. Questions sent from the contact page will appear here.</p>
<?php endif ?>

<ul class="rows">
<?php foreach ($messages as $message): ?>
  <li class="row<?= $message['seen'] ? '' : ' unread' ?>">
    <div class="row-main">
      <h2><?= h($message['name']) ?><?php if (!$message['seen']): ?> <span class="tag tag-new">Unread</span><?php endif ?></h2>
      <p class="meta">
        <span><?= date('j M Y, g:i a', (int) $message['at']) ?></span>
        <span><?= h($message['subject']) ?></span>
      </p>
      <p class="pre"><?= h($message['message']) ?></p>
      <p class="meta">
<?php if ($message['phone']): ?>
        <a href="tel:<?= h(preg_replace('/[^\d+]/', '', $message['phone'])) ?>"><?= h($message['phone']) ?></a>
<?php endif ?>
<?php if ($message['email']): ?>
        <a href="mailto:<?= h($message['email']) ?>"><?= h($message['email']) ?></a>
<?php endif ?>
      </p>
    </div>
    <form method="post" class="mini">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $message['id'] ?>">
      <button name="do" value="message_seen">Mark as <?= $message['seen'] ? 'unread' : 'read' ?></button>
      <button class="danger" name="do" value="message_delete" data-confirm="Delete this enquiry? This cannot be undone.">Delete</button>
    </form>
  </li>
<?php endforeach ?>
</ul>
