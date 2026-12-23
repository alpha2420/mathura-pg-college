<?php

/** Files: the list, grouped by the place where they appear. */

$by_section = [];
foreach (db()->query('SELECT * FROM documents ORDER BY sort, id') as $document) {
    $by_section[$document['section']][] = $document;
}
$filled = array_intersect_key(DOC_SECTIONS, $by_section);
$empty = array_diff_key(DOC_SECTIONS, $by_section);
$place = '';
?>
<div class="adm-head">
  <h1>Files</h1>
  <a class="btn btn-main" href="?view=document">Add a file</a>
</div>
<p class="lead">Admit cards, time tables, old papers, certificates and other files, under the place where they appear.</p>

<?php foreach ($filled as $section => [$name, $page]): ?>
<section>
  <h2><?= $name ?> <small>on the page <?= PAGES[$page] ?></small></h2>
  <ul class="rows">
<?php $documents = $by_section[$section] ?>
<?php foreach ($documents as $i => $document): ?>
<?php require __DIR__ . '/document-row.php' ?>
<?php endforeach ?>
  </ul>
</section>
<?php endforeach ?>

<?php if ($empty): ?>
<section>
  <h2>No files yet</h2>
  <ul class="page-cards">
<?php foreach ($empty as $section => [$name, $page]): ?>
    <li><a href="?view=document&amp;section=<?= $section ?>"><b><?= $name ?></b><span><?= PAGES[$page] ?></span></a></li>
<?php endforeach ?>
  </ul>
</section>
<?php endif ?>
