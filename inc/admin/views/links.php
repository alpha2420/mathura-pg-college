<?php /** Contact details and links. */ ?>
<?php $settings = $form ?? settings() ?>
<div class="adm-head">
  <h1>Contact details and links</h1>
<?php if (chosen_place() !== ''): ?>
  <a href="?view=<?= h(back_to('')) ?>"><?= back_name('') ?></a>
<?php endif ?>
</div>

<form method="post" class="adm-box adm-form stack" data-warn>
  <?= csrf_field() ?>
  <?= from_field(chosen_place()) ?>

  <h2>College</h2>
  <label>Email
    <input name="email" type="email" value="<?= h($settings['email']) ?>">
  </label>
  <label>Address
    <input name="address" type="text" value="<?= h($settings['address']) ?>">
  </label>
  <p class="hint">Phone number and office hours are in <a href="?view=settings#office">Admission and office</a>.</p>

  <h2>Social media</h2>
  <p class="hint">Leave one empty to hide it.</p>
  <div class="row2">
<?php foreach (SOCIAL as $key => $name): ?>
    <label><?= $name ?>
      <input name="<?= $key ?>" type="url" value="<?= h($settings[$key]) ?>">
    </label>
<?php endforeach ?>
  </div>

  <h2>Buttons</h2>
  <label>Student login
    <small>Used by the button at the top of every page.</small>
    <input name="login_url" type="url" value="<?= h($settings['login_url']) ?>">
  </label>
  <label>Apply for B.A.
    <input name="ug_url" type="url" value="<?= h($settings['ug_url']) ?>">
  </label>
  <label>Apply for M.A.
    <input name="pg_url" type="url" value="<?= h($settings['pg_url']) ?>">
  </label>

  <div class="actions"><button class="btn btn-main" name="do" value="links_save">Save</button></div>
</form>
