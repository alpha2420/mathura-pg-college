<?php

/** Documents: the list, grouped by the place where they appear. */

$by_section = [];
foreach (db()->query('SELECT * FROM documents ORDER BY sort, id') as $document) {
    $by_section[$document['section']][] = $document;
}
$filled = array_intersect_key(DOC_SECTIONS, $by_section);
$empty = array_diff_key(DOC_SECTIONS, $by_section);
?>
<div class="adm-head">
  <h1>Documents</h1>
  <a class="btn btn-main" href="?view=document">Add a document</a>
</div>
<p class="lead">Time tables, old papers, certificates, admit cards and other files. Each one appears under the menu item that you choose.</p>

<?php foreach ($filled as $section => [$name, $page]): ?>
<section>
  <div class="adm-head sub">
    <h2><?= $name ?></h2>
    <a href="../<?= $page ?>.html#<?= $section === 'admit-cards' ? 'main' : $section ?>" target="_blank" rel="noopener">See on website</a>
  </div>
  <ul class="rows">
<?php foreach ($by_section[$section] as $i => $document): ?>
    <li class="row<?= $document['published'] ? '' : ' off' ?>">
      <div class="row-main">
        <h2><a href="?view=document&amp;id=<?= $document['id'] ?>"><?= h($document['title']) ?></a></h2>
        <p class="meta">
          <a href="<?= preg_match('~^https?:~i', $document['url']) ? '' : '../' ?><?= h($document['url']) ?>" target="_blank" rel="noopener">Open</a>
<?php if (!$document['published']): ?>
          <span class="tag tag-off">Hidden</span>
<?php endif ?>
        </p>
      </div>
      <form method="post" class="mini">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $document['id'] ?>">
        <a href="?view=document&amp;id=<?= $document['id'] ?>">Edit</a>
<?php if ($i > 0): ?>
        <button name="do" value="doc_first">Move to first</button>
<?php endif ?>
        <button name="do" value="doc_show"><?= $document['published'] ? 'Hide' : 'Show' ?></button>
        <button class="danger" name="do" value="doc_delete" data-confirm="Delete this document from the website?">Delete</button>
      </form>
    </li>
<?php endforeach ?>
  </ul>
</section>
<?php endforeach ?>

<?php if ($empty): ?>
<section class="adm-box">
  <h2>Nothing added yet</h2>
  <ul class="page-cards small">
<?php foreach ($empty as $section => [$name]): ?>
    <li><a href="?view=document&amp;section=<?= $section ?>"><b><?= $name ?></b><span>Add a file</span></a></li>
<?php endforeach ?>
  </ul>
</section>
<?php endif ?>
