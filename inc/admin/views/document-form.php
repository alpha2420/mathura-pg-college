<?php

/** Files: add or change one. */

$document = $form;
if (!$document && isset($_GET['id'])) {
    $document = one('SELECT * FROM documents WHERE id = ?', [(int) $_GET['id']]);
}
$document = $document ?: [
    'id' => 0,
    'title' => '',
    'section' => is_string($_GET['section'] ?? null) ? $_GET['section'] : 'timetable',
    'url' => '',
    'published' => 1,
];
$is_link = preg_match('~^https?:~i', $document['url']);
$link = $document['link'] ?? ($is_link ? $document['url'] : '');
?>
<div class="adm-head">
  <h1><?= $document['id'] ? 'Change file' : 'Add a file' ?></h1>
  <a href="?view=<?= h(back_to('documents')) ?>"><?= back_name('files') ?></a>
</div>

<form method="post" enctype="multipart/form-data" class="adm-box adm-form stack" data-warn>
  <?= csrf_field() ?>
  <?= from_field(chosen_place()) ?>
  <input type="hidden" name="id" value="<?= (int) $document['id'] ?>">
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">

  <label>Name
    <small>For example “B.A. 1st semester time table 2026–27”</small>
    <input name="title" maxlength="200" required value="<?= h($document['title']) ?>">
  </label>
  <label>Show it under
    <select name="section">
<?php foreach (DOC_SECTIONS as $section => [$name, $page]): ?>
      <option value="<?= $section ?>"<?= $section === $document['section'] ? ' selected' : '' ?>><?= $name ?> (<?= PAGES[$page] ?>)</option>
<?php endforeach ?>
    </select>
  </label>
  <label>File
    <small>PDF or photo, up to 15 MB</small>
    <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp">
  </label>
<?php if ($document['url'] !== '' && !$is_link): ?>
  <p class="attached"><a href="../<?= h($document['url']) ?>" target="_blank" rel="noopener">See the present file</a></p>
<?php endif ?>
  <label>Or a web link
    <small>Use this when the file is on another website.</small>
    <input name="link" inputmode="url" placeholder="https://" value="<?= h($link) ?>">
  </label>
  <label class="check">
    <input type="checkbox" name="published"<?= $document['published'] ? ' checked' : '' ?>>
    Show it on the website
  </label>
  <div class="actions"><button class="btn btn-main" name="do" value="doc_save">Save</button></div>
</form>
