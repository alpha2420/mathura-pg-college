<?php

/**
 * Frame of every office screen: top bar, side menu, messages, then the screen itself.
 * Uses: $user, $view, $errors, $form, $flash
 */

$unread = $user ? (int) one('SELECT COUNT(*) AS n FROM messages WHERE seen = 0')['n'] : 0;
$menu_item = ['edit' => 'notices', 'document' => 'documents'][$view] ?? $view;
$styles = ['base', 'layout', 'notices', 'content', 'forms', 'responsive', 'admin'];
?>
<!doctype html>
<html lang="en">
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

<!-- Top bar -->
<header class="adm-top">
  <a class="adm-brand" href="./">
    <img src="../assets/logo.png" alt="" width="44" height="44">
    <span><b>College office</b><small>Mathura P.G. College website</small></span>
  </a>
  <div class="adm-top-r">
    <a href="../index.html" target="_blank" rel="noopener">View website</a>
<?php if ($user): ?>
    <form method="post">
      <?= csrf_field() ?>
      <button class="link" name="do" value="logout">Sign out</button>
    </form>
<?php endif ?>
  </div>
</header>

<div class="adm-wrap<?= $user ? ' has-nav' : '' ?>">

<?php if ($user): ?>
<!-- Side menu -->
<nav class="adm-nav" aria-label="Office sections">
<?php foreach (MENU as $group => $items): ?>
<?php $items = array_filter($items, fn($item) => may_open($user, $item), ARRAY_FILTER_USE_KEY) ?>
<?php if ($items): ?>
  <div>
    <p><?= $group ?></p>
<?php foreach ($items as $item => [$english, $hindi]): ?>
    <a href="?view=<?= $item ?>"<?= $item === $menu_item ? ' aria-current="page"' : '' ?>><?= $english ?> <span lang="hi"><?= $hindi ?></span><?php
        if ($item === 'messages' && $unread): ?><i class="count"><?= $unread ?><span class="sr-only"> unread</span></i><?php endif ?></a>
<?php endforeach ?>
  </div>
<?php endif ?>
<?php endforeach ?>
</nav>
<?php endif ?>

<main class="adm-main">
<?php if ($flash): ?>
  <p class="msg msg-<?= $flash[0] ?>" role="status"><?= h($flash[1]) ?></p>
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
