<?php

/** Page text: choose a page. With ?p=name, the parts of that page. */

require __DIR__ . '/live-warning.php';

if (chosen_page() !== '') {
    require __DIR__ . '/page-form.php';
    return;
}
?>
<div class="adm-head"><h1>Page text and photos</h1></div>
<p class="lead">Choose a page to change its headings, text, tables and photos.</p>

<ul class="page-cards">
<?php foreach (PAGES as $page => $name): ?>
<?php $parts = page_parts($page) ?>
<?php $changed = count(array_intersect_key(content(), $parts)) ?>
<?php if ($parts): ?>
  <li>
    <a href="?view=pages&amp;p=<?= $page ?>">
      <b><?= $name ?></b>
      <span><?= count($parts) ?> parts<?= $changed ? ", $changed changed" : '' ?></span>
    </a>
  </li>
<?php endif ?>
<?php endforeach ?>
</ul>
<p class="hint">Notices, gallery photos and files have their own screens in the menu.</p>
