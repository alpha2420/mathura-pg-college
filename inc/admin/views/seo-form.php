<?php

/** Meta title and description of one page, with previews of Google and WhatsApp. */

$page = chosen_page();
$original = original_seo($page);
$seo = ($form ?? []) + seo($page);
$address = SITE_URL . ($page === 'index' ? '' : "$page.html");
?>
<div class="adm-head">
  <h1>Google title: <?= PAGES[$page] ?></h1>
  <a href="?view=pages&amp;p=<?= $page ?>">Back to <?= PAGES[$page] ?></a>
</div>

<div class="edit-grid">
  <form method="post" enctype="multipart/form-data" class="adm-box stack" data-warn data-seo>
    <?= csrf_field() ?>
    <input type="hidden" name="p" value="<?= $page ?>">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">

    <label>Title in Google
      <small>Say what the page is, then the college name. Best between 30 and 60 letters.</small>
      <input name="title" maxlength="200" value="<?= h($seo['title']) ?>" placeholder="<?= h($original['title']) ?>">
    </label>
    <p class="count-line" data-count="title" data-low="25" data-high="65"></p>

    <label>Text below the title
      <small>One or two sentences on what the visitor finds here. Best between 70 and 160 letters.</small>
      <textarea name="description" rows="4" maxlength="500" placeholder="<?= h($original['description']) ?>"><?= h($seo['description']) ?></textarea>
    </label>
    <p class="count-line" data-count="description" data-low="70" data-high="165"></p>

    <label>Picture for WhatsApp and Facebook
      <small>Shown when someone shares the link. JPG, PNG or WebP. Best size 1200 × 630.</small>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    </label>
<?php if ($seo['image'] !== $original['image']): ?>
    <label class="check"><input type="checkbox" name="image_original"> Go back to the original picture</label>
<?php endif ?>
    <label class="check">
      <input type="checkbox" name="show"<?= $seo['hide'] === '1' ? '' : ' checked' ?>>
      Allow Google to show this page
    </label>
    <p class="hint">Empty the title or description to go back to the original text.</p>

    <div class="actions">
      <button class="btn btn-main" name="do" value="seo_save">Save</button>
      <a class="btn btn-line" href="../<?= $page ?>.html" target="_blank" rel="noopener">See the page</a>
    </div>
  </form>

  <aside class="preview" aria-label="Preview">
    <h2>In Google</h2>
    <div class="g-card">
      <p class="g-site">
        <img src="../assets/logo.png" alt="" width="28" height="28">
        <span>Mathura P.G. College<small><?= h($address) ?></small></span>
      </p>
      <p class="g-title" data-show="title"><?= h($seo['title']) ?></p>
      <p class="g-desc" data-show="description"><?= h($seo['description']) ?></p>
    </div>

    <h2>On WhatsApp</h2>
    <div class="w-card">
      <img src="../<?= h($seo['image']) ?>" alt="" data-show="image">
      <div>
        <b data-show="title"><?= h($seo['title']) ?></b>
        <span data-show="description"><?= h($seo['description']) ?></span>
        <small>mathurapgcollege.com</small>
      </div>
    </div>
  </aside>
</div>
