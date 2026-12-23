<?php

/**
 * One notice in a list.
 * Uses: $notice, $place ("page:section" or '')
 */

$removed = $notice['hide_after'] !== '' && $notice['hide_after'] < date('Y-m-d');
$edit = '?view=edit&id=' . $notice['id'] . ($place === '' ? '' : "&from=$place");
$name = '<span class="sr-only"> ' . h($notice['title']) . '</span>';
?>
<li class="row<?= $notice['published'] && !$removed ? '' : ' off' ?>">
  <div class="row-main">
    <h4><a href="<?= h($edit) ?>"><?= h($notice['title']) ?></a></h4>
    <p class="meta">
      <span><?= nice_date($notice['notice_date']) ?></span>
      <span><?= CATEGORIES[$notice['category']] ?? 'General' ?></span>
<?php if ($notice['file']): ?>
      <span>File attached</span>
<?php endif ?>
<?php if (!$notice['published']): ?>
      <span class="tag tag-off">Draft, not on the website</span>
<?php elseif ($removed): ?>
      <span class="tag tag-off">Removed on <?= nice_date($notice['hide_after']) ?></span>
<?php else: ?>
      <span class="tag tag-on">On the website</span>
<?php endif ?>
<?php if ($notice['pinned']): ?>
      <span class="tag">Kept at the top</span>
<?php endif ?>
    </p>
  </div>
  <form method="post" class="mini">
    <?= csrf_field() ?>
    <?= from_field($place) ?>
    <input type="hidden" name="id" value="<?= $notice['id'] ?>">
    <a href="<?= h($edit) ?>">Edit<?= $name ?></a>
    <details class="more">
      <summary>More<?= $name ?></summary>
      <div>
        <button name="do" value="notice_pin"><?= $notice['pinned'] ? 'Do not keep at the top' : 'Keep at the top' ?></button>
        <button name="do" value="notice_show"><?= $notice['published'] ? 'Take off the website' : 'Publish' ?></button>
        <button class="danger" name="do" value="notice_delete" data-confirm="Delete this notice? This cannot be undone.">Delete</button>
      </div>
    </details>
  </form>
</li>
