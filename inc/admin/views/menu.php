<?php

/**
 * Side menu. On small screens the button "Menu" opens it.
 * Uses: $user, $view, $unread
 */

$settings_items = array_filter(SETTINGS_MENU, fn($item) => may_open($user, $item), ARRAY_FILTER_USE_KEY);
$group = ['edit' => 'notices', 'document' => 'documents'][$view] ?? $view;
if (isset(SETTINGS_MENU[$view])) {
    $group = 'settings';
}

// The second list: address => [name, is it open now].
$second = [];
if ($group === 'pages') {
    foreach (PAGES as $page => $name) {
        $second["?view=pages&p=$page"] = [$name, $page === chosen_page()];
    }
} elseif ($group === 'settings') {
    foreach ($settings_items as $item => $name) {
        $second["?view=$item"] = [$name, $item === $view];
    }
}
$is_second_open = in_array(true, array_column($second, 1), true);
?>
<nav class="adm-nav" id="adm-nav" popover aria-label="Office">
  <a class="adm-brand" href="./">
    <img src="../assets/logo.png" alt="" width="40" height="40">
    <span><b>College office</b><small>Mathura P.G. College</small></span>
  </a>

  <ul class="menu">
<?php foreach (MENU as $item => [$name, $icon]): ?>
<?php
    $target = $item === 'settings' ? array_key_first($settings_items) : $item;
    if (!may_open($user, $target)) {
        continue;
    }
?>
    <li>
      <a class="icon icon-<?= $icon ?><?= $item === $group ? ' on' : '' ?>" href="<?= $item === 'home' ? './' : "?view=$target" ?>"<?= $item === $group && !$is_second_open ? ' aria-current="page"' : '' ?>><?= $name ?><?php
          if ($item === 'messages' && $unread): ?> <i class="count"><?= $unread ?><span class="sr-only"> unread</span></i><?php endif ?></a>
<?php if ($item === $group && $second): ?>
      <ul>
<?php foreach ($second as $address => [$second_name, $is_open]): ?>
        <li><a href="<?= h($address) ?>"<?= $is_open ? ' aria-current="page"' : '' ?>><?= $second_name ?></a></li>
<?php endforeach ?>
      </ul>
<?php endif ?>
    </li>
<?php endforeach ?>
  </ul>

  <div class="adm-nav-foot">
    <a href="../index.html" target="_blank" rel="noopener">See website</a>
    <form method="post">
      <?= csrf_field() ?>
      <button name="do" value="logout">Sign out (<?= h($user['username']) ?>)</button>
    </form>
  </div>
</nav>
