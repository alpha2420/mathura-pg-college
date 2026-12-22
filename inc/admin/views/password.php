<?php /** Change your own password. */ ?>
<div class="adm-head"><h1>Change password</h1></div>

<form method="post" class="adm-box adm-narrow stack">
  <?= csrf_field() ?>
  <input type="hidden" autocomplete="username" value="<?= h($user['username']) ?>">
  <label>Current password
    <input type="password" name="current" required autocomplete="current-password">
  </label>
  <label>New password
    <small>At least 10 characters</small>
    <input type="password" name="password" required minlength="10" autocomplete="new-password">
  </label>
  <label>New password again
    <input type="password" name="password2" required minlength="10" autocomplete="new-password">
  </label>
  <button class="btn btn-main" name="do" value="password">Change password</button>
</form>
