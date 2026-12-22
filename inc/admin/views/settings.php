<?php

/** Settings: admissions, the urgent line and office hours. */

$settings = $form ?? settings();

// "office_today" is saved as date|reason. A reason from an earlier day no longer counts.
[$date, $reason] = array_pad(explode('|', $settings['office_today'], 2), 2, '');
$closed_today = $date === date('Y-m-d') ? $reason : '';
?>
<div class="adm-head"><h1>Settings</h1></div>

<form method="post" class="adm-box stack" data-warn>
  <?= csrf_field() ?>

  <h2>Admissions</h2>
  <label class="short">Session
    <input name="session" maxlength="20" value="<?= h($settings['session']) ?>">
  </label>
  <label class="check">
    <input type="checkbox" name="ug_open"<?= $settings['ug_open'] === '1' ? ' checked' : '' ?>>
    B.A. admission is open
  </label>
  <label class="check">
    <input type="checkbox" name="pg_open"<?= $settings['pg_open'] === '1' ? ' checked' : '' ?>>
    M.A. admission is open
  </label>
  <p class="hint">When you clear a box, the website shows that admission as closed and hides its Apply button.</p>

  <h2>Urgent line at the top of every page</h2>
  <label>Text
    <small>Leave empty to hide the line.</small>
    <textarea name="urgent_text" rows="2" maxlength="300"><?= h($settings['urgent_text']) ?></textarea>
  </label>
  <label>Link
    <small>Optional. Opens when someone presses the line.</small>
    <input name="urgent_link" value="<?= h($settings['urgent_link']) ?>">
  </label>

  <h2>College office</h2>
  <div class="row3">
    <label>Phone
      <input name="phone" value="<?= h($settings['phone']) ?>">
    </label>
    <label>Opens at
      <input type="time" name="office_open" value="<?= h($settings['office_open']) ?>">
    </label>
    <label>Closes at
      <input type="time" name="office_close" value="<?= h($settings['office_close']) ?>">
    </label>
  </div>
  <label>Office is closed today because
    <small>For a sudden holiday. It is removed by itself tomorrow.</small>
    <input name="office_today" maxlength="100" value="<?= h($closed_today) ?>" placeholder="Heavy rain">
  </label>

  <div class="actions"><button class="btn btn-main" name="do" value="settings_save">Save settings</button></div>
</form>
