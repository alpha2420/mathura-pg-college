<?php

/** Accounts: who can sign in, and what they can change. */

$accounts = db()->query('SELECT * FROM users ORDER BY id')->fetchAll();
$roles = ['admin' => 'Can change everything', 'editor' => 'Notices, documents, photos and enquiries'];
?>
<div class="adm-head"><h1>Accounts</h1></div>

<ul class="rows">
<?php foreach ($accounts as $account): ?>
<?php $is_me = $account['id'] === $user['id'] ?>
  <li class="row">
    <div class="row-main">
      <h2><?= h($account['username']) ?><?= $is_me ? ' (you)' : '' ?></h2>
      <p class="meta"><span class="tag"><?= $roles[$account['role']] ?? $roles['editor'] ?></span></p>
    </div>
<?php if (!$is_me): ?>
    <form method="post" class="mini">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $account['id'] ?>">
      <button class="danger" name="do" value="user_delete" data-confirm="Delete this account? The person will be signed out.">Delete</button>
    </form>
<?php endif ?>
  </li>
<?php endforeach ?>
</ul>

<form method="post" class="adm-box adm-narrow stack">
  <?= csrf_field() ?>
  <h2>Add an account</h2>
  <label>Username
    <input name="username" required maxlength="40" autocomplete="off" value="<?= h(post('username', 40)) ?>">
  </label>
  <label>Password
    <small>At least 10 characters</small>
    <input type="password" name="password" required minlength="10" autocomplete="new-password">
  </label>
  <label>What this person can change
    <select name="role">
      <option value="editor">Notices, documents, photos and enquiries</option>
      <option value="admin">Everything</option>
    </select>
  </label>
  <button class="btn btn-main" name="do" value="user_add">Add account</button>
</form>
