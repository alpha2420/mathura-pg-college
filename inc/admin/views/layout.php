<?php

/**
 * Frame of every office screen: side menu, messages, then the screen itself.
 * Uses: $user, $view, $errors, $form, $flash
 */

$unread = $user ? (int) one('SELECT COUNT(*) AS n FROM messages WHERE seen = 0')['n'] : 0;
$styles = ['base', 'layout', 'notices', 'content', 'forms', 'responsive', 'admin'];
?>
<!doctype html>
<html lang="en" class="admin-page">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>College office | Mathura P.G. College</title>
  <link rel="icon" type="image/png" href="../assets/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&family=Yatra+One&display=swap">
<?php foreach ($styles as $name): ?>
  <link rel="stylesheet" href="../assets/css/<?= $name ?>.css">
<?php endforeach ?>
</head>
<body class="admin">

<!-- Top bar: for signing in, and on small screens -->
<header class="adm-top<?= $user ? ' only-small' : '' ?>">
  <a class="adm-brand" href="./">
    <img src="../assets/logo.png" alt="" width="40" height="40">
    <span><b>College office</b><small>Mathura P.G. College</small></span>
  </a>
<?php if ($user): ?>
  <button class="adm-menu-button" type="button" popovertarget="adm-nav">Menu</button>
<?php else: ?>
  <a href="../index.html">See website</a>
<?php endif ?>
</header>

<div class="adm-wrap<?= $user ? ' has-nav' : '' ?>">

<?php if ($user) require __DIR__ . '/menu.php' ?>

<main class="adm-main">
<?php if ($flash): ?>
  <div class="msg msg-<?= $flash[0] ?> toast" role="status" data-toast>
    <p><?= h($flash[1]) ?></p>
    <button class="link" type="button">Close</button>
  </div>
<?php endif ?>
<?php if ($errors): ?>
  <div class="msg msg-bad" role="alert">
<?php foreach ($errors as $error): ?>
    <p><?= h($error) ?></p>
<?php endforeach ?>
  </div>
<?php endif ?>

<?php require __DIR__ . '/' . (VIEWS[$view][0] ?? $view) . '.php' ?>
</main>
</div>

<script type="module" src="../assets/js/admin.js"></script>
</body>
</html>
