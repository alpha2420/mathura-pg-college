<?php

/** Meta titles and descriptions: all pages. With ?p=name, the form for that page. */

require __DIR__ . '/live-warning.php';

if (chosen_page() !== '') {
    require __DIR__ . '/seo-form.php';
    return;
}
?>
<div class="adm-head"><h1>Meta titles and descriptions</h1></div>
<p class="lead">This is the text people see when a page appears in Google, or when its link is shared on WhatsApp.</p>

<ul class="rows">
<?php foreach (PAGES as $page => $name): ?>
<?php $seo = seo($page) ?>
<?php $problems = seo_problems($page) ?>
  <li class="row">
    <div class="row-main">
      <h2><a href="?view=seo&amp;p=<?= $page ?>"><?= $name ?></a></h2>
      <p class="g-title"><?= h($seo['title']) ?></p>
      <p class="hint"><?= h($seo['description']) ?></p>
      <p class="meta">
<?php if (!$problems): ?>
        <span class="tag tag-on">Good</span>
<?php endif ?>
<?php foreach ($problems as $problem): ?>
        <span class="tag tag-new"><?= h($problem) ?></span>
<?php endforeach ?>
      </p>
    </div>
    <div class="mini">
      <a href="?view=seo&amp;p=<?= $page ?>">Edit<span class="sr-only"> <?= $name ?></span></a>
    </div>
  </li>
<?php endforeach ?>
</ul>
