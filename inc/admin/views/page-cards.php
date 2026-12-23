<?php /** The pages of the website, for choosing one. */ ?>
<ul class="page-cards">
<?php foreach (PAGES as $page => $name): ?>
  <li><a href="?view=pages&amp;p=<?= $page ?>"><b><?= $name ?></b><span lang="hi"><?= PAGES_HINDI[$page] ?></span></a></li>
<?php endforeach ?>
</ul>
