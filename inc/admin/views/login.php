<?php /** Sign in. */ ?>
<section class="adm-box adm-narrow">
  <h1>Sign in</h1>
  <p>For college office staff. Students should use the <a href="<?= h(settings()['login_url']) ?>">student login</a>.</p>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label>Username
      <input name="username" required autocomplete="username" value="<?= h(post('username', 40)) ?>">
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn btn-main" name="do" value="login">Sign in</button>
  </form>
</section>
