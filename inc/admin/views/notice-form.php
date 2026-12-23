<?php

/** Notices: write or change one, with a live preview. */

$notice = $form;
if (!$notice && isset($_GET['id'])) {
    $notice = one('SELECT * FROM notices WHERE id = ?', [(int) $_GET['id']]);
}
$notice = $notice ?: [
    'id' => 0,
    'title' => '',
    'body' => '',
    'category' => is_string($_GET['category'] ?? null) ? $_GET['category'] : 'general',
    'notice_date' => date('Y-m-d'),
    'last_date' => '',
    'hide_after' => '',
    'file' => '',
    'link' => '',
    'pinned' => 0,
    'published' => 0,
];
?>
<div class="adm-head">
  <h1><?= $notice['id'] ? 'Change notice' : 'Write a notice' ?></h1>
  <a href="./?view=<?= h(back_to('notices')) ?>"><?= back_name('notices') ?></a>
</div>

<div class="edit-grid">
  <form method="post" enctype="multipart/form-data" class="adm-box stack" id="noticeForm" data-warn>
    <?= csrf_field() ?>
    <?= from_field(chosen_place()) ?>
    <input type="hidden" name="do" value="notice_save">
    <input type="hidden" name="id" value="<?= (int) $notice['id'] ?>">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD ?>">

    <label>Title <span lang="hi">शीर्षक</span>
      <small>Hindi or English. Say what it is about, such as “B.A. 3rd semester exam form: last date 20 January”.</small>
      <input name="title" maxlength="200" required value="<?= h($notice['title']) ?>">
    </label>
    <label>Notice text <span lang="hi">सूचना</span>
      <small>Optional when you attach the signed notice.</small>
      <textarea name="body" rows="7" maxlength="8000"><?= h($notice['body']) ?></textarea>
    </label>

    <label>Attach the notice
      <small>PDF or photo, up to 15 MB</small>
      <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp">
    </label>
<?php if ($notice['file']): ?>
    <div class="attached">
      <a href="../<?= h($notice['file']) ?>" target="_blank" rel="noopener">See the attached file</a>
      <label class="check"><input type="checkbox" name="remove_file"> Remove this file</label>
    </div>
<?php endif ?>

    <div class="row2">
      <label>Category
        <select name="category">
<?php foreach (CATEGORIES as $key => $name): ?>
          <option value="<?= $key ?>"<?= $key === $notice['category'] ? ' selected' : '' ?>><?= $name ?></option>
<?php endforeach ?>
        </select>
      </label>
      <label>Date of notice
        <input type="date" name="notice_date" required value="<?= h($notice['notice_date']) ?>">
      </label>
    </div>

<?php $more_filled = $notice['last_date'] . $notice['hide_after'] . $notice['link'] !== '' || $notice['pinned'] ?>
    <details class="options"<?= $more_filled ? ' open' : '' ?>>
      <summary>More options: last date, link, keep at the top</summary>
      <div class="row2">
        <label>Last date for students
          <small>Shows a countdown.</small>
          <input type="date" name="last_date" value="<?= h($notice['last_date']) ?>">
        </label>
        <label>Remove from the website after
          <small>Leave empty to keep it.</small>
          <input type="date" name="hide_after" value="<?= h($notice['hide_after']) ?>">
        </label>
      </div>
      <label>Web link
        <small>For example an exam form page.</small>
        <input name="link" inputmode="url" placeholder="https://" value="<?= h($notice['link']) ?>">
      </label>
      <label class="check">
        <input type="checkbox" name="pinned"<?= $notice['pinned'] ? ' checked' : '' ?>>
        Keep this at the top of the board, in large size
      </label>
    </details>

    <div class="actions">
      <button class="btn btn-main" name="publish" value="1">Publish</button>
      <button class="btn btn-line" name="publish" value="0"><?= $notice['published'] ? 'Take off the website' : 'Save as draft' ?></button>
    </div>
  </form>

  <aside class="preview" aria-label="Preview">
    <h2>How it will look</h2>
    <div class="board-mini"><article class="paper paper-lead" id="preview"></article></div>
  </aside>
</div>
