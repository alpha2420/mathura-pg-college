<?php /** First use: create the first account. */ ?>
<section class="adm-box adm-narrow">
  <h1>Create the office account</h1>
  <p>This is done once. To prove that you manage this website, open the file <code>data/setup-code.php</code> on the server and copy the code from it.</p>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label>Setup code
      <input name="code" required autocomplete="off" value="<?= h(post('code', 20)) ?>">
    </label>
    <label>Username
      <input name="username" required autocomplete="username" value="<?= h(post('username', 40)) ?>">
    </label>
    <label>Password
      <small>At least 10 characters</small>
      <input type="password" name="password" required minlength="10" autocomplete="new-password">
    </label>
    <label>Password again
      <input type="password" name="password2" required minlength="10" autocomplete="new-password">
    </label>
    <button class="btn btn-main" name="do" value="setup">Create account</button>
  </form>
</section>
