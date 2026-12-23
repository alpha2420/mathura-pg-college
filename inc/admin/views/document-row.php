<?php

/**
 * One file in a list.
 * Uses: $document, $documents (all files of this list), $i, $place ("page:section" or '')
 */

$edit = '?view=document&id=' . $document['id'] . ($place === '' ? '' : "&from=$place");
$file = (preg_match('~^https?:~i', $document['url']) ? '' : '../') . $document['url'];
$name = '<span class="sr-only"> ' . h($document['title']) . '</span>';
?>
<li class="row<?= $document['published'] ? '' : ' off' ?>">
  <div class="row-main">
    <h4><a href="<?= h($edit) ?>"><?= h($document['title']) ?></a></h4>
    <p class="meta">
      <a href="<?= h($file) ?>" target="_blank" rel="noopener">Open file<?= $name ?></a>
<?php if (!$document['published']): ?>
      <span class="tag tag-off">Hidden from visitors</span>
<?php endif ?>
    </p>
  </div>
  <form method="post" class="mini">
    <?= csrf_field() ?>
    <?= from_field($place) ?>
    <input type="hidden" name="id" value="<?= $document['id'] ?>">
<?php if (count($documents) > 1): ?>
    <button name="do" value="doc_up" title="Move up"<?= $i === 0 ? ' disabled' : '' ?>><span aria-hidden="true">↑</span><span class="sr-only">Move up<?= $name ?></span></button>
    <button name="do" value="doc_down" title="Move down"<?= $i === count($documents) - 1 ? ' disabled' : '' ?>><span aria-hidden="true">↓</span><span class="sr-only">Move down<?= $name ?></span></button>
<?php endif ?>
    <a href="<?= h($edit) ?>">Edit<?= $name ?></a>
    <details class="more">
      <summary>More<?= $name ?></summary>
      <div>
        <button name="do" value="doc_show"><?= $document['published'] ? 'Hide from visitors' : 'Show to visitors' ?></button>
        <button class="danger" name="do" value="doc_delete" data-confirm="Delete this file from the website? This cannot be undone.">Delete</button>
      </div>
    </details>
  </form>
</li>
