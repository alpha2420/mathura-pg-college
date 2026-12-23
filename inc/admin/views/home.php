<?php

/** First screen: the usual jobs, the pages of the website, and what visitors see now. */

$settings = settings();
$card = card_notice();
$closed = closed_today($settings);
$is_open = fn($key) => $settings[$key] === '1' ? 'open' : 'closed';

// An admit card goes back to its page, for accounts that may open it.
$from = may_open($user, 'pages') ? '&from=' . place_of('admit26', 'documents', 'admit-cards') : '';
$jobs = [
    ['form', '?view=edit', 'Write a notice'],
    ['card', '?view=document&section=admit-cards' . $from, 'Add an admit card'],
    ['photo', '?view=photos', 'Add a photo'],
    ['message', '?view=messages', 'Read enquiries'],
];
?>
<div class="adm-head">
  <h1>What do you want to change?</h1>
</div>

<!-- Usual jobs -->
<ul class="jobs">
<?php foreach ($jobs as [$icon, $link, $name]): ?>
  <li><a class="icon icon-<?= $icon ?>" href="<?= h($link) ?>"><?= $name ?><?php
      if ($icon === 'message' && $unread): ?> <i class="count"><?= $unread ?><span class="sr-only"> unread</span></i><?php endif ?></a></li>
<?php endforeach ?>
</ul>

<?php if (may_open($user, 'pages')): ?>
<div class="start">
  <!-- Pages -->
  <section>
    <h2>Pages of the website</h2>
<?php require __DIR__ . '/page-cards.php' ?>
  </section>

  <!-- What visitors see now -->
  <section>
    <h2>On the website now</h2>
    <ul class="now">
      <li>
        <a href="?view=settings#admission">
          <small>Admission <?= h($settings['session']) ?></small>
          <span class="states">
            <span class="state<?= $settings['ug_open'] === '1' ? ' on' : '' ?>">B.A. <?= $is_open('ug_open') ?></span>
            <span class="state<?= $settings['pg_open'] === '1' ? ' on' : '' ?>">M.A. <?= $is_open('pg_open') ?></span>
          </span>
        </a>
      </li>
      <li>
        <a href="?view=settings#office">
          <small>College office</small>
          <span><?= $closed === '' ? office_hours($settings) : 'Closed today: ' . h($closed) ?></span>
        </a>
      </li>
      <li>
        <a href="?view=<?= h(back_to('', place_of('index', 'card'))) ?>">
          <small>Notice card on the homepage</small>
          <span><?= $card ? h($card['title']) : 'Hidden' ?></span>
        </a>
      </li>
      <li>
        <a href="?view=settings#urgent">
          <small>Line at the top of every page</small>
          <span><?= $settings['urgent_text'] === '' ? 'Hidden' : h($settings['urgent_text']) ?></span>
        </a>
      </li>
    </ul>
    <p class="hint">Press a line to change it.</p>
  </section>
</div>
<?php endif ?>
