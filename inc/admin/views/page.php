<?php

/**
 * One page of the website: its sections, in the same order as on the website.
 * Each section opens on its own, and everything inside it can be changed there.
 * Beside them is the page as it looks on a phone. page-preview.js moves it to the open section.
 */

$page = chosen_page();
if ($page === '') {
    echo '<div class="adm-head"><h1>Pages of the website</h1></div>';
    require __DIR__ . '/page-cards.php';
    return;
}
require __DIR__ . '/live-warning.php';

$typed = is_array($_POST['r'] ?? null) ? $_POST['r'] : [];
$sections = page_sections($page);
$open = (int) ($typed ? explode(':', chosen_place() . ':0')[1] : $_GET['s'] ?? 0);
?>
<div class="adm-head">
  <div>
    <h1><?= PAGES[$page] ?></h1>
    <p class="hint">Press a section to change it.</p>
  </div>
  <a class="btn btn-line" href="../<?= $page ?>.html" target="_blank" rel="noopener">See this page</a>
</div>

<?php /* The buttons "Undo last change" and "Original" belong to this small form. */ ?>
<form method="post" id="part-form">
  <?= csrf_field() ?>
  <input type="hidden" name="p" value="<?= $page ?>">
</form>

<div class="page-edit">
<div class="sections">
<?php foreach ($sections as $number => [$name, $items]): ?>
<?php
    $place = "$page:$number";
    $form_id = "section-$number";
    $has_parts = in_array('part', array_column($items, 0), true);
?>
<details class="section" id="s-<?= $number ?>" data-section="<?= h($name) ?>"<?= $number === $open ? ' open' : '' ?>>
  <summary>
    <span>
      <b><?= h($name) ?></b>
      <small><?= h(section_summary($page, $items)) ?></small>
    </span>
<?php if (section_changed($items)): ?>
    <span class="tag tag-on">Changed</span>
<?php endif ?>
  </summary>

  <div class="section-in">
<?php if ($has_parts): ?>
    <?php /* The fields of this section name this form, so that files and notices between them keep their own forms. */ ?>
    <form method="post" enctype="multipart/form-data" id="<?= $form_id ?>" data-warn>
      <?= csrf_field() ?>
      <?= from_field($place) ?>
      <input type="hidden" name="p" value="<?= $page ?>">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">
    </form>
<?php endif ?>

<?php foreach ($items as [$block, $value]): ?>
<?php require __DIR__ . "/blocks/$block.php" ?>
<?php endforeach ?>

<?php if ($has_parts): ?>
    <div class="save-bar" data-unsaved="<?= $form_id ?>">
      <button class="btn btn-main" form="<?= $form_id ?>" name="do" value="page_save">Save changes</button>
      <span class="hint">Visitors see the change straight away.</span>
    </div>
<?php endif ?>
  </div>
</details>
<?php endforeach ?>

<a class="section section-link" href="?view=seo&amp;p=<?= $page ?>">
  <span>
    <b>Google title and WhatsApp picture</b>
    <small>What people see when this page appears in Google, or when its link is shared</small>
  </span>
</a>
</div>

<aside class="phone">
  <iframe src="../<?= $page ?>.html" title="<?= PAGES[$page] ?> on a phone" loading="lazy" data-page-preview></iframe>
  <p class="hint">The page as visitors see it now, on a phone</p>
</aside>
</div>
